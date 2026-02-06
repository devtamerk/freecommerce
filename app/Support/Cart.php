<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Arr;

class Cart
{
    public const SESSION_KEY = 'cart.items';

    public static function all(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public static function count(): int
    {
        return array_sum(array_column(self::all(), 'quantity'));
    }

    public static function subtotal(): float
    {
        return array_sum(array_column(self::all(), 'line_total'));
    }

    public static function shipping(): float
    {
        $subtotal = self::subtotal();
        $threshold = (float) (Setting::getValue('shipping_free_threshold', '1000'));
        $flatFee = (float) (Setting::getValue('shipping_flat_fee', '79'));

        if ($subtotal <= 0) {
            return 0;
        }

        if ($threshold > 0 && $subtotal >= $threshold) {
            return 0;
        }

        return $flatFee;
    }

    public static function total(): float
    {
        return self::subtotal() + self::shipping();
    }

    public static function add(Product $product, int $quantity = 1): void
    {
        $items = self::all();
        $current = Arr::get($items, $product->id);
        $newQuantity = max(1, (int) ($current['quantity'] ?? 0) + $quantity);
        $items[$product->id] = self::buildItem($product, $newQuantity);

        session()->put(self::SESSION_KEY, $items);
    }

    public static function setQuantity(int $productId, int $quantity): void
    {
        $items = self::all();
        if (! isset($items[$productId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($items[$productId]);
            session()->put(self::SESSION_KEY, $items);
            return;
        }

        $item = $items[$productId];
        $item['quantity'] = $quantity;
        $item['line_total'] = $quantity * $item['price'];
        $items[$productId] = $item;

        session()->put(self::SESSION_KEY, $items);
    }

    public static function remove(int $productId): void
    {
        $items = self::all();
        unset($items[$productId]);
        session()->put(self::SESSION_KEY, $items);
    }

    public static function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    private static function buildItem(Product $product, int $quantity): array
    {
        $price = $product->final_price;
        $lineTotal = $quantity * $price;

        return [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $price,
            'quantity' => $quantity,
            'line_total' => $lineTotal,
            'image_url' => $product->display_image_url,
        ];
    }
}
