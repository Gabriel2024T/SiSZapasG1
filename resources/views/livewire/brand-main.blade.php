<div class="mx-auto w-full max-w-5xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <flux:heading size="xl">Marcas</flux:heading>
            <flux:subheading>Marcas de zapatillas que vende la tienda</flux:subheading>
        </div>
        <flux:button variant="primary" wire:click="create">Nueva marca</flux:button>
    </div>

    @if (session('mensaje'))
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-600/40 bg-red-600/10 px-4 py-2 text-sm text-red-500">
            {{ session('error') }}
        </div>
    @endif

    <flux:input wire:model.live.debounce.300ms="search" placeholder="Buscar marca..." />

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-100 text-xs uppercase dark:bg-neutral-800">
                <tr>
                    <th class="px-4 py-3">Logo</th>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3 text-center">Zapatillas</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($brands as $brand)
                    <tr wire:key="brand-{{ $brand->id }}">
                        <td class="px-4 py-3">
                            <?php if ($brand->logo): ?>
                                <div class="flex h-11 w-14 items-center justify-center rounded-lg border border-neutral-200 bg-white p-1.5">
                                    <img
                                        src="<?= htmlspecialchars(asset('storage/' . $brand->logo)) ?>"
                                        alt="Logo <?= htmlspecialchars($brand->nombre) ?>"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                </div>
                            <?php else: ?>
                                <div class="flex h-11 w-14 items-center justify-center rounded-lg bg-neutral-200 text-xs text-neutral-500 dark:bg-neutral-800">
                                    Sin logo
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $brand->nombre }}</td>
                        <td class="px-4 py-3 text-center">{{ $brand->products_count }}</td>
                        <td class="px-4 py-3 text-center">
                            <button
                                type="button"
                                wire:click="toggleActivo({{ $brand->id }})"
                                class="rounded-full px-3 py-1 text-xs font-medium {{ $brand->activo ? 'bg-green-600/20 text-green-500' : 'bg-neutral-500/20 text-neutral-400' }}"
                            >
                                {{ $brand->activo ? 'Activa' : 'Inactiva' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" wire:click="edit({{ $brand->id }})">Editar</flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="delete({{ $brand->id }})"
                                    wire:confirm="¿Eliminar esta marca?"
                                >
                                    Eliminar
                                </flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-neutral-500">
                            No hay marcas para mostrar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $brands->links() }}

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="w-full max-w-md space-y-4 rounded-xl bg-white p-6 shadow-xl dark:bg-neutral-900">
                <flux:heading size="lg">
                    {{ $brandId ? 'Editar marca' : 'Nueva marca' }}
                </flux:heading>

                <form wire:submit="save" class="space-y-4">
                    <flux:input wire:model="nombre" label="Nombre" />

                    <div class="space-y-2">
                        <flux:input wire:model="logo" type="file" accept="image/*" label="Logo de la marca" />
                        <div wire:loading wire:target="logo" class="text-xs text-neutral-500">Subiendo logo...</div>

                        <?php if ($vistaPreviaLogoUrl): ?>
                            <div class="product-image-preview">
                                <div class="flex h-20 w-28 items-center justify-center rounded-lg border border-neutral-200 bg-white p-2">
                                    <img
                                        src="<?= htmlspecialchars($vistaPreviaLogoUrl) ?>"
                                        alt="Vista previa del logo"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                </div>
                                <button type="button" wire:click="quitarLogo" class="btn-eliminar-imagen">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="btn-eliminar-icono" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Eliminar logo</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if ($eliminarLogo): ?>
                            <p class="product-image-removed-note">
                                El logo se eliminará al guardar los cambios.
                            </p>
                        <?php endif; ?>
                    </div>

                    <flux:checkbox wire:model="activo" label="Marca activa" />

                    <div class="flex justify-end gap-2">
                        <flux:button type="button" wire:click="closeForm">Cancelar</flux:button>
                        <flux:button type="submit" variant="primary">Guardar</flux:button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
