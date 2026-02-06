<?php

namespace App\Livewire\Admin\Orders;

use App\Models\Order;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = 'all';
    public string $payment = 'all';
    public int $perPage = 10;

    public bool $drawerOpen = false;
    public ?int $viewingId = null;
    public array $order = [];
    public array $items = [];
    public string $edit_status = '';
    public string $edit_payment_status = '';
    public string $edit_shipping_carrier = '';
    public string $edit_shipping_carrier_custom = '';
    public string $edit_tracking_code = '';
    public string $edit_tracking_url = '';
    public string $edit_shipped_at = '';
    public array $statusOptions = [
        'new' => 'Yeni',
        'processing' => 'Hazırlanıyor',
        'shipped' => 'Kargoda',
        'completed' => 'Tamamlandı',
        'canceled' => 'İptal',
    ];
    public array $paymentStatusOptions = [
        'pending' => 'Bekliyor',
        'paid' => 'Ödendi',
        'failed' => 'Başarısız',
    ];
    public array $shippingCarrierOptions = [
        'Yurtiçi Kargo',
        'Aras Kargo',
        'MNG Kargo',
        'PTT Kargo',
        'Sürat Kargo',
        'UPS',
        'DHL',
        'FedEx',
        'Diğer',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingPayment(): void
    {
        $this->resetPage();
    }

    public function openView(int $id): void
    {
        $order = Order::query()->with('items')->findOrFail($id);
        $this->viewingId = $order->id;
        $this->order = [
            'id' => $order->id,
            'customer_name' => $order->customer_name,
            'email' => $order->email,
            'phone' => $order->phone,
            'address' => $order->address,
            'city' => $order->city,
            'district' => $order->district,
            'note' => $order->note,
            'billing_type' => $order->billing_type,
            'billing_name' => $order->billing_name,
            'billing_tax_id' => $order->billing_tax_id,
            'billing_tax_office' => $order->billing_tax_office,
            'billing_address' => $order->billing_address,
            'billing_city' => $order->billing_city,
            'billing_district' => $order->billing_district,
            'subtotal_amount' => $order->subtotal_amount,
            'shipping_amount' => $order->shipping_amount,
            'total_amount' => $order->total_amount,
            'created_at' => $order->created_at?->format('d.m.Y H:i'),
        ];
        $this->items = $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'quantity' => $item->quantity,
            'line_total' => $item->line_total,
        ])->toArray();
        $this->edit_status = $order->status;
        $this->edit_payment_status = $order->payment_status;
        $carrier = $order->shipping_carrier ?? '';
        if ($carrier !== '' && !in_array($carrier, $this->shippingCarrierOptions, true)) {
            $this->edit_shipping_carrier = 'Diğer';
            $this->edit_shipping_carrier_custom = $carrier;
        } else {
            $this->edit_shipping_carrier = $carrier;
            $this->edit_shipping_carrier_custom = '';
        }
        $this->edit_tracking_code = $order->tracking_code ?? '';
        $this->edit_tracking_url = $order->tracking_url ?? '';
        $this->edit_shipped_at = $order->shipped_at ? $order->shipped_at->format('Y-m-d') : '';
        $this->drawerOpen = true;
    }

    public function closeDrawer(): void
    {
        $this->drawerOpen = false;
    }

    public function updateStatus(): void
    {
        $this->validate([
            'edit_status' => ['required', Rule::in(array_keys($this->statusOptions))],
            'edit_payment_status' => ['required', Rule::in(array_keys($this->paymentStatusOptions))],
            'edit_shipping_carrier' => ['nullable', 'string'],
            'edit_shipping_carrier_custom' => ['nullable', 'string', 'required_if:edit_shipping_carrier,Diğer'],
            'edit_tracking_code' => ['nullable', 'string'],
            'edit_tracking_url' => ['nullable', 'string', 'max:500'],
            'edit_shipped_at' => ['nullable', 'date'],
        ]);

        $carrier = $this->edit_shipping_carrier === 'Diğer'
            ? trim($this->edit_shipping_carrier_custom)
            : $this->edit_shipping_carrier;
        $carrier = $carrier !== '' ? $carrier : null;

        Order::query()->whereKey($this->viewingId)->update([
            'status' => $this->edit_status,
            'payment_status' => $this->edit_payment_status,
            'shipping_carrier' => $carrier,
            'tracking_code' => $this->edit_tracking_code !== '' ? $this->edit_tracking_code : null,
            'tracking_url' => $this->edit_tracking_url !== '' ? $this->edit_tracking_url : null,
            'shipped_at' => $this->edit_shipped_at !== '' ? $this->edit_shipped_at : null,
        ]);

        $this->dispatch('toast', message: 'Sipariş güncellendi.');
    }

    #[Computed]
    public function orders()
    {
        $query = Order::query()->latest();

        if ($this->search !== '') {
            $query->where(function ($builder) {
                $builder->where('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->payment !== 'all') {
            $query->where('payment_status', $this->payment);
        }

        return $query->paginate($this->perPage);
    }

    public function render()
    {
        return view('livewire.admin.orders.index')->layout('admin.layouts.app');
    }
}
