<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function profile()
    {
        return view('shop.account.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'district' => ['nullable', 'string'],
            'billing_type' => ['nullable', 'string', 'in:personal,company'],
            'billing_name' => ['nullable', 'string'],
            'billing_tax_id' => ['nullable', 'string'],
            'billing_tax_office' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'string'],
            'billing_city' => ['nullable', 'string'],
            'billing_district' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('message', 'Profil güncellendi.');
    }

    public function reviews()
    {
        $user = auth()->user();
        $reviews = ProductReview::query()
            ->with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('shop.account.reviews', [
            'reviews' => $reviews,
        ]);
    }

    public function password()
    {
        return view('shop.account.password');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifre hatalı.']);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('message', 'Şifreniz güncellendi.');
    }

    public function orders()
    {
        $user = auth()->user();
        $orders = Order::query()
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->latest()
            ->get();

        return view('shop.account.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function showOrder(Order $order)
    {
        $user = auth()->user();
        abort_unless($order->user_id === $user->id || $order->email === $user->email, 403);

        $order->load('items');

        return view('shop.account.orders.show', [
            'order' => $order,
        ]);
    }
}
