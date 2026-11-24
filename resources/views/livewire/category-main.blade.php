<div class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl">Categorías</flux:heading>
            <flux:subheading>Tipos de zapatillas y tarjetas de la sección "Hechas para moverse"</flux:subheading>
        </div>
        <flux:button variant="primary" wire:click="create">Nueva categoría</flux:button>
    </div>

    <?php if (session('mensaje')): ?>
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <div class="rounded-lg border border-red-600/40 bg-red-600/10 px-4 py-2 text-sm text-red-500">
            {{ session('error') }}
        </div>
    <?php endif; ?>

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar categoría..." />

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-100 text-xs uppercase dark:bg-neutral-800">
                <tr>
                    <th class="px-4 py-3">Imagen</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3 text-center">Orden</th>
                    <th class="px-4 py-3 text-center">Zapatillas</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($categories as $category)
                    <tr wire:key="category-{{ $category->id }}">
                        <td class="px-4 py-3">
                            <?php if ($category->imagen): ?>
                                <img
                                    src="{{ asset('storage/' . $category->imagen) }}"
                                    alt="Imagen {{ $category->nombre }}"
                                    class="h-14 w-24 rounded-lg border border-neutral-200 object-cover dark:border-neutral-700"
                                >
                            <?php else: ?>
                                <div class="flex h-14 w-24 items-center justify-center rounded-lg bg-neutral-200 text-xs text-neutral-500 dark:bg-neutral-800">
                                    Sin imagen
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $category->nombre }}</div>
                            <?php if ($category->descripcion): ?>
                                <div class="max-w-xs truncate text-xs text-neutral-500">{{ $category->descripcion }}</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center gap-1">
                                <button
                                    type="button"
                                    wire:click="cambiarOrden({{ $category->id }}, -1)"
                                    class="rounded border border-neutral-300 px-1.5 py-0.5 text-xs hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                                    title="Subir prioridad"
                                >↑</button>
                                <span class="min-w-6 font-mono font-semibold">{{ $category->orden }}</span>
                                <button
                                    type="button"
                                    wire:click="cambiarOrden({{ $category->id }}, 1)"
                                    class="rounded border border-neutral-300 px-1.5 py-0.5 text-xs hover:bg-neutral-100 dark:border-neutral-600 dark:hover:bg-neutral-800"
                                    title="Bajar prioridad"
                                >↓</button>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <button
                                type="button"
                                wire:click="toggleActivo({{ $category->id }})"
                                class="rounded-full px-3 py-1 text-xs font-medium {{ $category->activo ? 'bg-green-600/20 text-green-500' : 'bg-neutral-500/20 text-neutral-400' }}"
                            >
                                {{ $category->activo ? 'Activa' : 'Inactiva' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" wire:click="edit({{ $category->id }})">Editar</flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="delete({{ $category->id }})"
                                    wire:confirm="¿Eliminar esta categoría?"
                                >
                                    Eliminar
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-neutral-500">
                            No hay categorías para mostrar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $categories->links() }}

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="max-h-[90vh] w-full max-w-lg space-y-4 overflow-y-auto rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900">
                <flux:heading size="lg">
                    {{ $categoryId ? 'Editar categoría' : 'Nueva categoría' }}
                </flux:heading>

                <form wire:submit="save" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <flux:input wire:model="nombre" label="Nombre" />
                        </div>
                        <div>
                            <flux:input wire:model="orden" type="number" min="1" max="999" label="Orden" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <flux:input
                            wire:model="imagen"
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            label="Imagen de la categoría"
                        />
                        <p class="text-xs text-neutral-500">Formatos permitidos: JPG, PNG o WEBP (máx. 2 MB).</p>
                        <div wire:loading wire:target="imagen" class="text-xs text-neutral-500">Subiendo imagen...</div>

                        <?php if ($vistaPreviaImagenUrl): ?>
                            <div class="product-image-preview">
                                <img
                                    src="{{ $vistaPreviaImagenUrl }}"
                                    alt="Vista previa de la categoría"
                                    class="h-24 w-36 rounded-lg border border-neutral-200 object-cover dark:border-neutral-700"
                                >
                                <button type="button" wire:click="quitarImagen" class="btn-eliminar-imagen">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="btn-eliminar-icono" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Eliminar imagen</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if ($eliminarImagen): ?>
                            <p class="product-image-removed-note">
                                La imagen se eliminará al guardar los cambios.
                            </p>
                        <?php endif; ?>
                    </div>

                    <flux:textarea wire:model="descripcion" label="Descripción (opcional)" rows="2" />

                    <flux:checkbox wire:model="activo" label="Categoría activa" />

                    <div class="flex justify-end gap-2">
                        <flux:button type="button" wire:click="closeForm">Cancelar</flux:button>
                        <flux:button type="submit" variant="primary">Guardar</flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
