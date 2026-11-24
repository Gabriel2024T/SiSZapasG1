<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\ProductSize;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class OrderMain extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filtroEstado = '';

    public ?int $verId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado(): void
    {
        $this->resetPage();
    }

    public function ver(int $id): void
    {
        $this->verId = $id;
    }

    public function cerrar(): void
    {
        $this->verId = null;
    }

    public function cambiarEstado(int $id, string $estado): void
    {
        if (! in_array($estado, ['pendiente', 'pagado', 'entregado', 'cancelado'], true)) {
            return;
        }

        DB::transaction(function () use ($id, $estado) {
            $order = Order::with('items')->lockForUpdate()->findOrFail($id);

            if (in_array($order->estado, ['entregado', 'cancelado'], true) || $order->estado === $estado) {
                return;
            }

            if ($estado === 'cancelado') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        ProductSize::where('product_id', $item->product_id)
                            ->where('talla', $item->talla)
                            ->increment('stock', $item->cantidad);
                    }
                }
            }

            $order->update(['estado' => $estado]);
        });

        session()->flash('mensaje', 'Estado del pedido actualizado.');
    }

    public function render(): View
    {
        $orders = Order::withSum('items as total_cantidad', 'cantidad')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('codigo', 'like', '%'.$this->search.'%')
                        ->orWhere('cliente', 'like', '%'.$this->search.'%')
                        ->orWhere('numero_comprobante', 'like', '%'.$this->search.'%')
                        ->orWhere('documento_numero', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filtroEstado !== '', fn ($query) => $query->where('estado', $this->filtroEstado))
            ->latest()
            ->paginate(8);

        $detalle = $this->verId ? Order::with('items')->find($this->verId) : null;

        return view('livewire.order-main', compact('orders', 'detalle'));
    }
}
