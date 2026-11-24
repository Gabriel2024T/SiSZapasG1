<div class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl">Zapatillas</flux:heading>
            <flux:subheading>Catálogo de productos con stock por talla</flux:subheading>
        </div>
        <flux:button variant="primary" wire:click="create">Nueva zapatilla</flux:button>
    </div>

    @if (session('mensaje'))
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    @endif

    <div class="grid gap-3 md:grid-cols-3">
        <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar por nombre o SKU..." />

        <flux:select wire:model.live="filtroMarca">
            <flux:select.option value="">Todas las marcas</flux:select.option>
            @foreach ($brands as $brand)
                <flux:select.option value="{{ $brand->id }}">{{ $brand->nombre }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="filtroCategoria">
            <flux:select.option value="">Todas las categorías</flux:select.option>
            @foreach ($categories as $category)
                <flux:select.option value="{{ $category->id }}">{{ $category->nombre }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-100 text-xs uppercase dark:bg-neutral-800">
                <tr>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">Zapatilla</th>
                    <th class="px-4 py-3">Marca</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3 text-right">Precio</th>
                    <th class="px-4 py-3 text-center">Stock</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($products as $product)
                    <tr wire:key="product-{{ $product->id }}">
                        <td class="px-4 py-3">
                            @if ($product->imagen)
                                <img src="{{ asset('storage/' . $product->imagen) }}" alt="{{ $product->nombre }}" class="h-12 w-12 rounded-lg object-cover">
                            @else
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-neutral-200 text-xs text-neutral-500 dark:bg-neutral-800">
                                    Sin foto
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $product->nombre }}</div>
                            <div class="text-xs text-neutral-500">{{ $product->sku }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $product->brand->nombre }}</td>
                        <td class="px-4 py-3">{{ $product->category->nombre }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="font-medium">S/ {{ number_format((float) $product->precio, 2) }}</div>
                            <?php if ($product->tieneDescuento()): ?>
                                <div class="text-xs text-neutral-500">
                                    <del>S/ {{ number_format((float) $product->precio_anterior, 2) }}</del>
                                    <span class="ml-1 rounded bg-red-500/15 px-1.5 py-0.5 font-semibold text-red-500">
                                        -{{ $product->porcentajeDescuento() }}%
                                    </span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if (($product->stock_total ?? 0) > 0)
                                {{ $product->stock_total }}
                            @else
                                <span class="text-red-500">Agotado</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex flex-col items-center gap-1">
                                <button
                                    type="button"
                                    wire:click="toggleActivo({{ $product->id }})"
                                    class="rounded-full px-3 py-1 text-xs font-medium {{ $product->activo ? 'bg-green-600/20 text-green-500' : 'bg-neutral-500/20 text-neutral-400' }}"
                                >
                                    {{ $product->activo ? 'Activa' : 'Inactiva' }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="toggleDestacado({{ $product->id }})"
                                    class="rounded-full px-3 py-1 text-xs font-medium {{ $product->destacado ? 'bg-yellow-500/20 text-yellow-500' : 'bg-neutral-500/20 text-neutral-400' }}"
                                >
                                    {{ $product->destacado ? '★ Destacada' : 'Normal' }}
                                </button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" wire:click="edit({{ $product->id }})">Editar</flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="delete({{ $product->id }})"
                                    wire:confirm="¿Eliminar esta zapatilla y todo su stock?"
                                >
                                    Eliminar
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-neutral-500">
                            No hay zapatillas para mostrar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $products->links() }}

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="max-h-[90vh] w-full max-w-2xl space-y-4 overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900">
                <flux:heading size="lg">
                    {{ $productId ? 'Editar zapatilla' : 'Nueva zapatilla' }}
                </flux:heading>

                <form wire:submit="save" class="space-y-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:select wire:model="brand_id" label="Marca">
                            <flux:select.option value="">Elige una marca</flux:select.option>
                            @foreach ($brands as $brand)
                                <flux:select.option value="{{ $brand->id }}">{{ $brand->nombre }}</flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:select wire:model="category_id" label="Categoría">
                            <flux:select.option value="">Elige una categoría</flux:select.option>
                            @foreach ($categories as $category)
                                <flux:select.option value="{{ $category->id }}">{{ $category->nombre }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input wire:model="nombre" label="Nombre" />
                        <flux:input wire:model="sku" label="SKU (código)" />
                    </div>

                    <flux:input wire:model.live="precio" type="number" step="0.01" min="0.01" label="Precio original (S/)" />

                    <div class="space-y-3 rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <flux:heading size="sm">Oferta y descuentos</flux:heading>
                                <p class="text-xs text-neutral-500">Activa un porcentaje de descuento para calcular automáticamente el precio rebajado.</p>
                            </div>
                            <?php if ($en_oferta): ?>
                                <button
                                    type="button"
                                    wire:click="quitarDescuento"
                                    class="text-xs font-medium text-red-500 underline hover:text-red-400"
                                >
                                    Quitar descuento
                                </button>
                            <?php endif; ?>
                        </div>

                        <flux:checkbox wire:model.live="en_oferta" label="Activar oferta en este producto" />

                        <?php if ($en_oferta): ?>
                            <div class="grid gap-3 md:grid-cols-2">
                                <flux:input
                                    wire:model.live="descuento_porcentaje"
                                    type="number"
                                    min="1"
                                    max="99"
                                    step="1"
                                    placeholder="Ej. 17"
                                    label="Porcentaje de descuento (%)"
                                />

                                <div class="flex flex-col justify-center rounded-lg border border-neutral-200 bg-neutral-50 px-3 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-800">
                                    <span class="text-xs text-neutral-500">Precio final rebajado</span>
                                    <?php if ($precioFinalPreview !== null): ?>
                                        <span class="text-base font-bold text-green-600 dark:text-green-400">
                                            S/ {{ number_format($precioFinalPreview, 2) }}
                                        </span>
                                        <span class="text-xs text-neutral-500">
                                            Original: S/ {{ number_format((float) $precio, 2) }} · Ahorro: S/ {{ number_format($ahorroPreview, 2) }}
                                        </span>
                                    <?php else: ?>
                                        <span class="text-xs text-neutral-400">Ingresa el precio y un descuento de 1% a 99%.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <flux:textarea wire:model="descripcion" label="Descripción" rows="3" />

                    <div class="space-y-2" id="seccionFotoProducto">
                        <flux:input wire:model="imagen" type="file" accept="image/*" label="Foto" />
                        <div wire:loading wire:target="imagen" class="text-xs text-neutral-500">Subiendo foto...</div>

                        <input type="hidden" id="inputEliminarImagen" wire:model="eliminarImagen">

                        <div id="bloqueFotoProducto" class="product-image-preview" {{ $vistaPreviaUrl ? '' : 'hidden' }}>
                            <img id="previewFotoProducto" src="{{ $vistaPreviaUrl }}" alt="Foto del producto" class="h-24 w-24 rounded-lg object-cover">
                            <button type="button" id="btnEliminarFotoProducto" class="btn-eliminar-imagen">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="btn-eliminar-icono" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                </svg>
                                <span>Eliminar imagen</span>
                            </button>
                        </div>

                        <p id="avisoImagenEliminada" class="product-image-removed-note" {{ $eliminarImagen === '1' ? '' : 'hidden' }}>
                            La imagen se eliminará al guardar los cambios.
                        </p>
                    </div>

                    <div>
                        <flux:heading size="sm">Stock por talla</flux:heading>
                        <div class="mt-2 grid grid-cols-3 gap-2 md:grid-cols-5">
                            @foreach ($tallas as $talla)
                                <div wire:key="talla-{{ $talla }}">
                                    <flux:input wire:model="stocks.{{ $talla }}" type="number" min="0" label="Talla {{ $talla }}" />
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-6">
                        <flux:checkbox wire:model="destacado" label="Destacada en portada" />
                        <flux:checkbox wire:model="activo" label="Zapatilla activa" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <flux:button type="button" wire:click="closeForm">Cancelar</flux:button>
                        <flux:button type="submit" variant="primary">Guardar</flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
