@php
    $colores = [
        'pendiente' => 'bg-yellow-500/20 text-yellow-500',
        'pagado' => 'bg-blue-500/20 text-blue-400',
        'entregado' => 'bg-green-600/20 text-green-500',
        'cancelado' => 'bg-red-500/20 text-red-500',
    ];
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6">
    <div>
        <flux:heading size="xl">Ventas</flux:heading>
        <flux:subheading>Pedidos hechos desde la tienda</flux:subheading>
    </div>

    @if (session('mensaje'))
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="grid gap-3 md:grid-cols-3">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar por código o cliente..." class="md:col-span-2" />

        <flux:select wire:model.live="filtroEstado">
            <flux:select.option value="">Todos los estados</flux:select.option>
            <flux:select.option value="pendiente">Pendiente</flux:select.option>
            <flux:select.option value="pagado">Pagado</flux:select.option>
            <flux:select.option value="entregado">Entregado</flux:select.option>
            <flux:select.option value="cancelado">Cancelado</flux:select.option>
        </flux:select>
    </div>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-100 text-xs uppercase dark:bg-neutral-800">
                <tr>
                    <th class="px-4 py-3">Código</th>
                    <th class="px-4 py-3">Comprobante</th>
                    <th class="px-4 py-3">Cliente</th>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3 text-center">Cantidad</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($orders as $order)
                    <tr wire:key="order-{{ $order->id }}">
                        <td class="px-4 py-3 font-mono">{{ $order->codigo }}</td>
                        <td class="px-4 py-3">
                            <div class="text-xs font-semibold uppercase">{{ $order->etiquetaComprobante() }}</div>
                            <div class="font-mono text-xs text-neutral-500">{{ $order->numeroComprobanteVisible() }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $order->cliente }}</td>
                        <td class="px-4 py-3 text-neutral-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-center">{{ (int) ($order->total_cantidad ?? 0) }}</td>
                        <td class="px-4 py-3 text-right">S/ {{ number_format((float) $order->total, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="rounded-full px-3 py-1 text-xs font-medium {{ $colores[$order->estado] ?? '' }}">
                                {{ ucfirst($order->estado) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" wire:click="ver({{ $order->id }})">Ver detalle</flux:button>
                                <a
                                    href="{{ route('comprobante.pdf', $order) }}"
                                    class="inline-flex items-center rounded-lg border border-neutral-300 px-2.5 py-1.5 text-xs font-medium hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                                >
                                    PDF
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-neutral-500">
                            Todavía no hay pedidos.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $orders->links() }}

    @if ($detalle)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="max-h-[90vh] w-full max-w-2xl space-y-4 overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <flux:heading size="lg">Pedido {{ $detalle->codigo }}</flux:heading>
                        <div class="text-sm text-neutral-500">{{ $detalle->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $colores[$detalle->estado] ?? '' }}">
                        {{ ucfirst($detalle->estado) }}
                    </span>
                </div>

                <div class="grid gap-2 text-sm md:grid-cols-2">
                    <div><span class="text-neutral-500">Cliente:</span> {{ $detalle->cliente }}</div>
                    <div><span class="text-neutral-500">Celular:</span> {{ $detalle->telefono }}</div>
                    <div><span class="text-neutral-500">Correo:</span> {{ $detalle->email }}</div>
                    <div><span class="text-neutral-500">Pago:</span> {{ $detalle->etiquetaMetodoPago() }}</div>
                    <div><span class="text-neutral-500">Comprobante:</span> {{ $detalle->etiquetaComprobante() }} ({{ $detalle->numeroComprobanteVisible() }})</div>
                    <div><span class="text-neutral-500">{{ $detalle->esFactura() ? 'RUC' : 'DNI' }}:</span> {{ $detalle->documento_numero ?: 'No registrado' }}</div>
                    <div class="md:col-span-2"><span class="text-neutral-500">{{ $detalle->esFactura() ? 'Razón social' : 'Titular' }}:</span> {{ $detalle->documento_nombre ?: $detalle->cliente }}</div>
                    <?php if ($detalle->esFactura() && $detalle->direccion_fiscal): ?>
                        <div class="md:col-span-2"><span class="text-neutral-500">Dirección fiscal:</span> {{ $detalle->direccion_fiscal }}</div>
                    <?php endif; ?>
                    <div class="md:col-span-2"><span class="text-neutral-500">Dirección de entrega:</span> {{ $detalle->direccion }}</div>
                </div>

                <div class="divide-y divide-neutral-200 rounded-lg border border-neutral-200 text-sm dark:divide-neutral-700 dark:border-neutral-700">
                    @foreach ($detalle->items as $item)
                        <div class="flex items-center justify-between gap-3 px-3 py-2">
                            <div>
                                <div class="font-medium">{{ $item->nombre }}</div>
                                <div class="text-xs text-neutral-500">Talla {{ $item->talla }} · {{ $item->cantidad }} × S/ {{ number_format((float) $item->precio, 2) }}</div>
                            </div>
                            <div>S/ {{ number_format($item->cantidad * (float) $item->precio, 2) }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="ml-auto w-full max-w-xs space-y-1 text-sm">
                    <div class="flex justify-between text-neutral-500">
                        <span>Valor de venta (sin IGV):</span>
                        <span>S/ {{ number_format($detalle->valorVentaSinIgv(), 2) }}</span>
                    </div>
                    <div class="flex justify-between text-neutral-500">
                        <span>IGV (18%):</span>
                        <span>S/ {{ number_format($detalle->montoIgv(), 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-neutral-200 pt-1.5 text-base font-bold dark:border-neutral-700">
                        <span>Total a pagar:</span>
                        <span>S/ {{ number_format((float) $detalle->total, 2) }}</span>
                    </div>
                </div>

                @if (in_array($detalle->estado, ['entregado', 'cancelado']))
                    <div class="text-sm text-neutral-500">
                        Este pedido está cerrado y ya no puede cambiar de estado.
                    </div>
                @else
                    <div class="flex flex-wrap gap-2">
                        @foreach (['pendiente', 'pagado', 'entregado', 'cancelado'] as $estado)
                            @if ($estado !== $detalle->estado)
                                <flux:button
                                    size="sm"
                                    :variant="$estado === 'cancelado' ? 'danger' : 'filled'"
                                    wire:click="cambiarEstado({{ $detalle->id }}, '{{ $estado }}')"
                                    wire:confirm="¿Cambiar el pedido a {{ $estado }}?"
                                >
                                    Marcar {{ $estado }}
                                </flux:button>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <form
                            action="{{ route('comprobante.ticket', $detalle) }}"
                            method="GET"
                            target="_blank"
                            class="inline-flex items-center gap-1.5"
                        >
                            <input type="hidden" name="auto" value="1">
                            <select
                                name="formato"
                                aria-label="Formato de ticket térmico"
                                class="rounded-lg border border-neutral-300 bg-white px-2 py-1.5 text-xs font-medium text-neutral-800 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                                <option value="80">80 mm</option>
                                <option value="58">58 mm</option>
                            </select>
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-emerald-500"
                            >
                                Imprimir ticket
                            </button>
                        </form>
                        <a
                            href="{{ route('comprobante.a4', ['order' => $detalle, 'auto' => 1]) }}"
                            target="_blank"
                            class="inline-flex items-center rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                        >
                            Imprimir A4
                        </a>
                        <a
                            href="{{ route('comprobante.mostrar', $detalle) }}"
                            target="_blank"
                            class="inline-flex items-center rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                        >
                            Ver comprobante
                        </a>
                        <a
                            href="{{ route('comprobante.pdf', $detalle) }}"
                            class="inline-flex items-center rounded-lg bg-neutral-900 px-3 py-1.5 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-white dark:text-neutral-900"
                        >
                            Descargar PDF
                        </a>
                    </div>
                    <flux:button wire:click="cerrar">Cerrar</flux:button>
                </div>
            </div>
        </div>
    @endif
</div>
