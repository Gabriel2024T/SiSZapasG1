<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DashboardStats extends Component
{
    public function render(): View
    {
        $cobradas = ['pagado', 'entregado'];

        $ventasTotal = (float) Order::whereIn('estado', $cobradas)->sum('total');
        $ventasHoy = (float) Order::whereIn('estado', $cobradas)
            ->whereDate('created_at', today())
            ->sum('total');
        $pendientes = Order::where('estado', 'pendiente')->count();
        $paresStock = (int) ProductSize::sum('stock');

        $porDia = Order::whereIn('estado', $cobradas)
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get()
            ->groupBy(fn ($order) => $order->created_at->format('Y-m-d'))
            ->map(fn ($grupo) => (float) $grupo->sum('total'));

        $dias = [];
        for ($i = 6; $i >= 0; $i--) {
            $fecha = now()->subDays($i);
            $dias[] = [
                'etiqueta' => $fecha->format('d/m'),
                'total' => $porDia->get($fecha->format('Y-m-d'), 0),
            ];
        }
        $maximo = max(collect($dias)->max('total'), 1);

        $menosStock = Product::with('brand')
            ->withSum('sizes as stock_total', 'stock')
            ->where('activo', true)
            ->get()
            ->sortBy('stock_total')
            ->take(5);

        return view('livewire.dashboard-stats', [
            'ventasTotal' => $ventasTotal,
            'ventasHoy' => $ventasHoy,
            'pendientes' => $pendientes,
            'paresStock' => $paresStock,
            'dias' => $dias,
            'maximo' => $maximo,
            'menosStock' => $menosStock,
            'ultimos' => Order::latest()->take(5)->get(),
        ]);
    }
}
