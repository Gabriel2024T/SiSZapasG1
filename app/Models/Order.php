<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $guarded = ['id'];

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function esFactura(): bool
    {
        return $this->tipo_comprobante === 'factura';
    }

    public function etiquetaComprobante(): string
    {
        return $this->esFactura() ? 'Factura' : 'Boleta de venta';
    }

    public function numeroComprobanteVisible(): string
    {
        return $this->numero_comprobante ?: $this->codigo;
    }

    public function etiquetaMetodoPago(): string
    {
        return match ($this->metodo_pago) {
            'yape' => 'Yape / Plin',
            'tarjeta' => 'Tarjeta',
            'efectivo' => 'Efectivo contra entrega',
            default => ucfirst((string) $this->metodo_pago),
        };
    }

    public function subtotalCalculado(): float
    {
        if ($this->subtotal !== null) {
            return (float) $this->subtotal;
        }

        return (float) $this->total;
    }

    public function valorVentaSinIgv(): float
    {
        return round((float) $this->total / 1.18, 2);
    }

    public function montoIgv(): float
    {
        return round((float) $this->total - $this->valorVentaSinIgv(), 2);
    }
}
