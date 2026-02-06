<?php

namespace App\Livewire\Shop;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Support\Cart as CartStore;
use Livewire\Component;

class Checkout extends Component
{
    public string $customer_name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $city = '';
    public string $district = '';
    public string $note = '';
    public string $payment_method = 'bank_transfer';
    public bool $billing_same_as_shipping = true;
    public string $billing_type = 'personal';
    public string $billing_name = '';
    public string $billing_tax_id = '';
    public string $billing_tax_office = '';
    public string $billing_address = '';
    public string $billing_city = '';
    public string $billing_district = '';
    public ?int $orderId = null;

    public function mount(): void
    {
        $user = auth()->user();
        if (! $user) {
            return;
        }

        $this->customer_name = $user->name ?? '';
        $this->email = $user->email ?? '';
        $this->phone = $user->phone ?? '';
        $this->address = $user->address ?? '';
        $this->city = $user->city ?? '';
        $this->district = $user->district ?? '';
        $this->billing_type = $user->billing_type ?? 'personal';
        $this->billing_name = $user->billing_name ?? $user->name ?? '';
        $this->billing_tax_id = $user->billing_tax_id ?? '';
        $this->billing_tax_office = $user->billing_tax_office ?? '';
        $this->billing_address = $user->billing_address ?? $user->address ?? '';
        $this->billing_city = $user->billing_city ?? $user->city ?? '';
        $this->billing_district = $user->billing_district ?? $user->district ?? '';
        if ($user->billing_address || $user->billing_city || $user->billing_district) {
            $this->billing_same_as_shipping = ($this->billing_address === $this->address)
                && ($this->billing_city === $this->city)
                && ($this->billing_district === $this->district);
        }

        if (Setting::getValue('payment_provider', 'manual') === 'paytr') {
            $this->payment_method = 'paytr';
        }
    }

    public function submit()
    {
        if (count(CartStore::all()) === 0) {
            $this->addError('cart', 'Sepetiniz boş. Lütfen ürün ekleyin.');
            return;
        }

        $validated = $this->validate([
            'customer_name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'min:7'],
            'address' => ['required', 'string', 'min:6'],
            'city' => ['required', 'string'],
            'district' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'string'],
            'billing_same_as_shipping' => ['boolean'],
            'billing_type' => ['required', 'string', 'in:personal,company'],
            'billing_name' => ['nullable', 'string'],
            'billing_tax_id' => ['nullable', 'string'],
            'billing_tax_office' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'string'],
            'billing_city' => ['nullable', 'string'],
            'billing_district' => ['nullable', 'string'],
        ]);

        if ($this->billing_same_as_shipping) {
            $validated['billing_address'] = $validated['address'];
            $validated['billing_city'] = $validated['city'];
            $validated['billing_district'] = $validated['district'];
        } else {
            $this->validate([
                'billing_address' => ['required', 'string', 'min:6'],
                'billing_city' => ['required', 'string'],
                'billing_district' => ['required', 'string'],
            ]);
        }

        if ($this->payment_method === 'paytr') {
            $this->validate([
                'phone' => ['required', 'string', 'min:7'],
            ]);
        }

        if ($this->billing_type === 'company') {
            $this->validate([
                'billing_name' => ['required', 'string'],
                'billing_tax_id' => ['required', 'string'],
                'billing_tax_office' => ['required', 'string'],
            ]);
        } else {
            if (empty($validated['billing_name'])) {
                $validated['billing_name'] = $validated['customer_name'];
            }
        }

        if ($this->payment_method === 'paytr' && ! $this->paytrConfigured()) {
            $this->addError('payment_method', 'PayTR ayarları eksik. Lütfen yönetim panelinden PayTR bilgilerini girin.');
            return;
        }

        $items = CartStore::all();
        $subtotal = CartStore::subtotal();
        $shipping = CartStore::shipping();
        $total = CartStore::total();

        $order = Order::create([
            ...$validated,
            'user_id' => auth()->id(),
            'status' => 'new',
            'subtotal_amount' => $subtotal,
            'shipping_amount' => $shipping,
            'total_amount' => $total,
            'currency' => 'TRY',
            'payment_method' => $this->payment_method,
            'payment_status' => 'pending',
            'placed_at' => now(),
        ]);

        if (auth()->check()) {
            auth()->user()->update([
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'district' => $validated['district'] ?? null,
                'billing_type' => $validated['billing_type'] ?? null,
                'billing_name' => $validated['billing_name'] ?? null,
                'billing_tax_id' => $validated['billing_tax_id'] ?? null,
                'billing_tax_office' => $validated['billing_tax_office'] ?? null,
                'billing_address' => $validated['billing_address'] ?? null,
                'billing_city' => $validated['billing_city'] ?? null,
                'billing_district' => $validated['billing_district'] ?? null,
            ]);
        }

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'line_total' => $item['line_total'],
            ]);
        }

        CartStore::clear();

        if ($this->payment_method === 'paytr') {
            return redirect()->route('paytr.checkout', $order);
        }

        $this->orderId = $order->id;
        $this->reset([
            'customer_name',
            'email',
            'phone',
            'address',
            'city',
            'district',
            'note',
            'payment_method',
            'billing_same_as_shipping',
            'billing_type',
            'billing_name',
            'billing_tax_id',
            'billing_tax_office',
            'billing_address',
            'billing_city',
            'billing_district',
        ]);
    }

    public function render()
    {
        return view('livewire.shop.checkout', [
            'subtotal' => CartStore::subtotal(),
            'shipping' => CartStore::shipping(),
            'total' => CartStore::total(),
            'freeThreshold' => (float) Setting::getValue('shipping_free_threshold', '1000'),
            'paymentProvider' => Setting::getValue('payment_provider', 'manual'),
            'paytrConfigured' => $this->paytrConfigured(),
            'bank' => [
                'name' => Setting::getValue('bank_name', ''),
                'iban' => Setting::getValue('bank_iban', ''),
                'account_name' => Setting::getValue('bank_account_name', ''),
                'branch' => Setting::getValue('bank_branch', ''),
            ],
        ])->layout('layouts.shop');
    }

    private function paytrConfigured(): bool
    {
        return (string) Setting::getValue('paytr_merchant_id', '') !== ''
            && (string) Setting::getValue('paytr_merchant_key', '') !== ''
            && (string) Setting::getValue('paytr_merchant_salt', '') !== '';
    }
}
