<div class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl">Banners</flux:heading>
            <flux:subheading>Carrusel publicitario principal de la página de inicio</flux:subheading>
        </div>
        <flux:button variant="primary" wire:click="create">Nuevo banner</flux:button>
    </div>

    <?php if (session('mensaje')): ?>
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    <?php endif; ?>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar banner por título o subtítulo..." />

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-100 text-xs uppercase dark:bg-neutral-800">
                <tr>
                    <th class="px-4 py-3">Imagen</th>
                    <th class="px-4 py-3">Banner</th>
                    <th class="px-4 py-3">Destino</th>
                    <th class="px-4 py-3 text-center">Orden</th>
                    <th class="px-4 py-3 text-center">Duración</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($banners as $banner)
                    <?php
                    $estado = $banner->estadoVigencia();
                    $claseEstado = match ($estado) {
                        'Vigente' => 'bg-green-600/20 text-green-500',
                        'Programado' => 'bg-blue-500/20 text-blue-400',
                        'Finalizado' => 'bg-yellow-500/20 text-yellow-500',
                        default => 'bg-neutral-500/20 text-neutral-400',
                    };
                    ?>
                    <tr wire:key="banner-{{ $banner->id }}">
                        <td class="px-4 py-3">
                            <?php if ($banner->imagen): ?>
                                <img
                                    src="{{ asset('storage/' . $banner->imagen) }}"
                                    alt="{{ $banner->titulo }}"
                                    class="h-14 w-24 rounded-lg object-cover border border-neutral-200 dark:border-neutral-700"
                                >
                            <?php else: ?>
                                <div class="flex h-14 w-24 items-center justify-center rounded-lg bg-neutral-200 text-xs text-neutral-500 dark:bg-neutral-800">
                                    Sin imagen
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $banner->titulo }}</div>
                            <?php if ($banner->subtitulo): ?>
                                <div class="max-w-xs truncate text-xs text-neutral-500">{{ $banner->subtitulo }}</div>
                            <?php endif; ?>
                            <?php if ($banner->fecha_inicio || $banner->fecha_fin): ?>
                                <div class="mt-0.5 text-xs text-neutral-400">
                                    {{ $banner->fecha_inicio ? $banner->fecha_inicio->format('d/m/Y H:i') : 'Sin inicio' }}
                                    —
                                    {{ $banner->fecha_fin ? $banner->fecha_fin->format('d/m/Y H:i') : 'Sin fin' }}
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <div class="font-medium">{{ $banner->etiquetaDestino() }}</div>
                            <?php if ($banner->texto_boton): ?>
                                <div class="text-neutral-500">Botón: {{ $banner->texto_boton }}</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center gap-1">
                                <button
                                    type="button"
                                    wire:click="cambiarOrden({{ $banner->id }}, -1)"
                                    class="rounded border border-neutral-300 px-1.5 py-0.5 text-xs hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                                    title="Subir prioridad"
                                >↑</button>
                                <span class="min-w-6 font-mono font-semibold">{{ $banner->orden }}</span>
                                <button
                                    type="button"
                                    wire:click="cambiarOrden({{ $banner->id }}, 1)"
                                    class="rounded border border-neutral-300 px-1.5 py-0.5 text-xs hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                                    title="Bajar prioridad"
                                >↓</button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $banner->duracion_segundos }} s</td>
                        <td class="px-4 py-3 text-center">
                            <button
                                type="button"
                                wire:click="toggleActivo({{ $banner->id }})"
                                class="rounded-full px-3 py-1 text-xs font-medium {{ $claseEstado }}"
                            >
                                {{ $estado }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" wire:click="edit({{ $banner->id }})">Editar</flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="delete({{ $banner->id }})"
                                    wire:confirm="¿Eliminar este banner?"
                                >
                                    Eliminar
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-neutral-500">
                            No hay banners registrados. Crea el primero para el carrusel de inicio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $banners->links() }}

    <?php if ($showForm): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="max-h-[90vh] w-full max-w-2xl space-y-4 overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900">
                <flux:heading size="lg">
                    {{ $bannerId ? 'Editar banner' : 'Nuevo banner' }}
                </flux:heading>

                <form wire:submit="save" class="space-y-4">
                    <flux:input wire:model="titulo" label="Título" placeholder="Ej. Nueva colección Nike 2026" />

                    <flux:textarea wire:model="subtitulo" label="Subtítulo o descripción" rows="2" placeholder="Texto breve que acompaña al título" />

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input wire:model="texto_boton" label="Texto del botón (opcional)" placeholder="Ej. Ver colección" />

                        <flux:select wire:model.live="destino_tipo" label="Destino al hacer clic">
                            <flux:select.option value="catalogo">Catálogo completo</flux:select.option>
                            <flux:select.option value="ofertas">Página de ofertas</flux:select.option>
                            <flux:select.option value="categoria">Categoría específica</flux:select.option>
                            <flux:select.option value="marca">Marca específica</flux:select.option>
                            <flux:select.option value="producto">Producto específico</flux:select.option>
                            <flux:select.option value="personalizado">Enlace personalizado</flux:select.option>
                        </flux:select>
                    </div>

                    <?php if ($destino_tipo === 'categoria'): ?>
                        <flux:select wire:model="destino_valor" label="Selecciona la categoría">
                            <flux:select.option value="">Elige una categoría</flux:select.option>
                            @foreach ($categories as $category)
                                <flux:select.option value="{{ $category->nombre }}">{{ $category->nombre }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    <?php elseif ($destino_tipo === 'marca'): ?>
                        <flux:select wire:model="destino_valor" label="Selecciona la marca">
                            <flux:select.option value="">Elige una marca</flux:select.option>
                            @foreach ($brands as $brand)
                                <flux:select.option value="{{ $brand->nombre }}">{{ $brand->nombre }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    <?php elseif ($destino_tipo === 'producto'): ?>
                        <flux:select wire:model="destino_valor" label="Selecciona el producto">
                            <flux:select.option value="">Elige una zapatilla</flux:select.option>
                            @foreach ($products as $product)
                                <flux:select.option value="{{ $product->id }}">{{ $product->nombre }} ({{ $product->sku }})</flux:select.option>
                            @endforeach
                        </flux:select>
                    <?php elseif ($destino_tipo === 'personalizado'): ?>
                        <flux:input wire:model="destino_valor" label="Enlace personalizado" placeholder="Ej. /contacto o https://..." />
                    <?php endif; ?>

                    <div class="space-y-2">
                        <flux:input wire:model="imagen" type="file" accept="image/*" label="Imagen del banner" />
                        <div wire:loading wire:target="imagen" class="text-xs text-neutral-500">Subiendo imagen...</div>

                        <?php if ($vistaPreviaUrl !== ''): ?>
                            <div class="overflow-hidden rounded-lg border border-neutral-200 dark:border-neutral-700">
                                <img src="{{ $vistaPreviaUrl }}" alt="Vista previa del banner" class="h-40 w-full object-cover">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input wire:model="orden" type="number" min="1" max="999" label="Orden de aparición" />
                        <flux:input wire:model="duracion_segundos" type="number" min="2" max="60" label="Duración (segundos)" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input wire:model="fecha_inicio" type="datetime-local" label="Fecha de inicio (opcional)" />
                        <flux:input wire:model="fecha_fin" type="datetime-local" label="Fecha de fin (opcional)" />
                    </div>

                    <flux:checkbox wire:model="activo" label="Banner activo" />

                    <div class="flex justify-end gap-2">
                        <flux:button type="button" wire:click="closeForm">Cancelar</flux:button>
                        <flux:button type="submit" variant="primary">Guardar</flux:button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
