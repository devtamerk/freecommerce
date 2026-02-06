<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayTRController extends Controller
{
    public function checkout(Order $order, Request $request)
    {
        if ($order->payment_method !== 'paytr') {
            abort(404);
        }

        $merchantId = Setting::getValue('paytr_merchant_id');
        $merchantKey = Setting::getValue('paytr_merchant_key');
        $merchantSalt = Setting::getValue('paytr_merchant_salt');

        if (! $merchantId || ! $merchantKey || ! $merchantSalt) {
            return view('shop.paytr-fail', [
                'message' => 'PayTR ayarları eksik olduğu için ödeme başlatılamadı.',
                'merchantOid' => (string) $order->id,
            ]);
        }

        if ($order->payment_status === 'paid') {
            return view('shop.paytr-success', [
                'merchantOid' => (string) $order->id,
            ]);
        }

        $order->loadMissing('items');

        $merchantOid = (string) $order->id;
        $userIp = $this->resolveClientIp($request);
        $email = $order->email;
        $paymentAmount = (int) round(((float) $order->total_amount) * 100);
        $currency = 'TL';
        $noInstallment = 0;
        $maxInstallment = 0;
        $testMode = Setting::getValue('payment_mode', 'sandbox') === 'sandbox' ? 1 : 0;
        $debugOn = $testMode;

        $basket = [];
        foreach ($order->items as $item) {
            $basket[] = [
                $item->product_name,
                number_format((float) $item->price, 2, '.', ''),
                (int) $item->quantity,
            ];
        }
        $userBasket = base64_encode(json_encode($basket, JSON_UNESCAPED_UNICODE));

        $hashStr = $merchantId
            . $userIp
            . $merchantOid
            . $email
            . $paymentAmount
            . $userBasket
            . $noInstallment
            . $maxInstallment
            . $currency
            . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        $postData = [
            'merchant_id' => $merchantId,
            'user_ip' => $userIp,
            'merchant_oid' => $merchantOid,
            'email' => $email,
            'payment_amount' => $paymentAmount,
            'paytr_token' => $paytrToken,
            'user_basket' => $userBasket,
            'debug_on' => $debugOn,
            'no_installment' => $noInstallment,
            'max_installment' => $maxInstallment,
            'user_name' => $order->customer_name,
            'user_address' => trim($order->address . ' ' . $order->district . ' ' . $order->city),
            'user_phone' => $order->phone,
            'merchant_ok_url' => route('paytr.success'),
            'merchant_fail_url' => route('paytr.fail'),
            'merchant_notify_url' => route('paytr.notify'),
            'timeout_limit' => 30,
            'currency' => $currency,
            'test_mode' => $testMode,
        ];

        $response = Http::asForm()->post('https://www.paytr.com/odeme/api/get-token', $postData);

        if (! $response->ok()) {
            return view('shop.paytr-fail', [
                'message' => 'PayTR bağlantısı kurulamadı. Lütfen tekrar deneyin.',
                'merchantOid' => $merchantOid,
            ]);
        }

        $data = $response->json();

        if (($data['status'] ?? null) !== 'success') {
            return view('shop.paytr-fail', [
                'message' => $data['reason'] ?? 'PayTR ödeme başlatılamadı.',
                'merchantOid' => $merchantOid,
            ]);
        }

        return view('shop.paytr', [
            'token' => $data['token'],
            'order' => $order,
        ]);
    }

    public function success(Request $request)
    {
        return view('shop.paytr-success', [
            'merchantOid' => (string) $request->input('merchant_oid', ''),
        ]);
    }

    public function fail(Request $request)
    {
        return view('shop.paytr-fail', [
            'message' => 'Ödeme işlemi tamamlanamadı. Lütfen tekrar deneyin.',
            'merchantOid' => (string) $request->input('merchant_oid', ''),
        ]);
    }

    public function notify(Request $request)
    {
        $merchantKey = Setting::getValue('paytr_merchant_key');
        $merchantSalt = Setting::getValue('paytr_merchant_salt');

        $merchantOid = (string) $request->input('merchant_oid', '');
        $status = (string) $request->input('status', '');
        $totalAmount = (string) $request->input('total_amount', '');
        $hash = (string) $request->input('hash', '');

        $hashStr = $merchantOid . $merchantSalt . $status . $totalAmount;
        $computed = base64_encode(hash_hmac('sha256', $hashStr, (string) $merchantKey, true));

        if ($computed !== $hash) {
            return response('PAYTR notification failed: bad hash', 400);
        }

        $order = Order::query()->find($merchantOid);

        if ($order) {
            if ($status === 'success') {
                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => $order->status === 'new' ? 'processing' : $order->status,
                    ]);
                }
            } else {
                $order->update([
                    'payment_status' => 'failed',
                ]);
            }
        }

        return response('OK', 200);
    }

    private function resolveClientIp(Request $request): string
    {
        $forwarded = $request->server('HTTP_X_FORWARDED_FOR');
        if ($forwarded) {
            $parts = explode(',', $forwarded);
            $candidate = trim($parts[0]);
            if ($candidate !== '') {
                return $candidate;
            }
        }

        return $request->ip() ?? '127.0.0.1';
    }
}
