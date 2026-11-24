<div class="mx-auto w-full max-w-3xl space-y-6">
    <div>
        <flux:heading size="xl">Información de contacto</flux:heading>
        <flux:subheading>Datos mostrados en la página de Contacto, inicio y pie de página</flux:subheading>
    </div>

    <?php if (session('mensaje')): ?>
        <div class="rounded-lg border border-green-600/40 bg-green-600/10 px-4 py-2 text-sm text-green-500">
            {{ session('mensaje') }}
        </div>
    <?php endif; ?>

    <form wire:submit="save" class="space-y-4 rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-900">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input wire:model="whatsapp_numero" label="Número WhatsApp (solo dígitos con código de país)" placeholder="51999999999" />
            <flux:input wire:model="whatsapp_visible" label="Teléfono visible" placeholder="+51 999 999 999" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input wire:model="correo" type="email" label="Correo de contacto" placeholder="hola@zapatillas.pe" />
            <flux:input wire:model="horario" label="Horario de atención" />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <flux:input wire:model="ubicacion_titulo" label="Título de ubicación" />
            <flux:input wire:model="ciudad_footer" label="Ciudad (pie de página)" />
        </div>

        <flux:input wire:model="ubicacion_detalle" label="Detalle de envíos / ubicación" />
        <flux:input wire:model="lema_footer" label="Frase del pie de página" />

        <div class="flex justify-end pt-2">
            <flux:button type="submit" variant="primary">Guardar cambios</flux:button>
        </div>
    </form>
</div>
