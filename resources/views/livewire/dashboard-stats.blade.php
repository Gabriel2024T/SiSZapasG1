<div class="mx-auto w-full max-w-6xl space-y-6">
    <div>
        <flux:heading size="xl">Panel</flux:heading>
        <flux:subheading>Resumen de la tienda</flux:subheading>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="text-sm text-neutral-500">Ventas cobradas</div>
            <div class="mt-1 text-2xl font-bold">S/ {{ number_format($ventasTotal, 2) }}</div>
        </div>

        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="text-sm text-neutral-500">Ventas de hoy</div>
            <div class="mt-1 text-2xl font-bold">S/ {{ number_format($ventasHoy, 2) }}</div>
        </div>

        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="text-sm text-neutral-500">Pedidos pendientes</div>
            <div class="mt-1 text-2xl font-bold">{{ $pendientes }}</div>
        </div>

        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="text-sm text-neutral-500">Pares en stock</div>
            <div class="mt-1 text-2xl font-bold">{{ number_format($paresStock) }}</div>
        </div>
    </div>

    <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
        <div class="mb-4 font-semibold">Ventas de los últimos 7 días</div>

        <div class="flex h-48 items-end gap-3">
            @foreach ($dias as $dia)
                @php
                    $alto = $dia['total'] > 0 ? max(round($dia['total'] / $maximo * 100), 4) : 2;
                @endphp
                <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                    <div class="text-xs text-neutral-500">
                        {{ $dia['total'] > 0 ? 'S/ ' . number_format($dia['total'], 0) : '' }}
                    </div>
                    <div class="w-full rounded-t bg-blue-500" style="height: {{ $alto }}%"></div>
                    <div class="text-xs text-neutral-500">{{ $dia['etiqueta'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="mb-3 font-semibold">Zapatillas con menos stock</div>
            <div class="divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                @forelse ($menosStock as $producto)
                    <div class="flex items-center justify-between py-2">
                        <div>
                            <div class="font-medium">{{ $producto->nombre }}</div>
                            <div class="text-xs text-neutral-500">{{ $producto->brand->nombre }}</div>
                        </div>
                        <div class="{{ (int) $producto->stock_total <= 10 ? 'text-red-500' : '' }}">
                            {{ (int) $producto->stock_total }} pares
                        </div>
                    </div>
                @empty
                    <div class="py-4 text-neutral-500">Todavía no hay zapatillas.</div>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <div class="mb-3 flex items-center justify-between">
                <div class="font-semibold">Últimos pedidos</div>
                <a href="{{ route('ventas') }}" wire:navigate class="text-sm text-neutral-500 underline">Ver todos</a>
            </div>
            <div class="divide-y divide-neutral-200 text-sm dark:divide-neutral-700">
                @forelse ($ultimos as $pedido)
                    <div class="flex items-center justify-between py-2">
                        <div>
                            <div class="font-mono">{{ $pedido->codigo }}</div>
                            <div class="text-xs text-neutral-500">
                                {{ $pedido->cliente }} · {{ $pedido->created_at->format('d/m H:i') }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div>S/ {{ number_format((float) $pedido->total, 2) }}</div>
                            <div class="text-xs text-neutral-500">{{ ucfirst($pedido->estado) }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-4 text-neutral-500">Todavía no hay pedidos.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
