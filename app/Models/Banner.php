<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $fecha_inicio
 * @property Carbon|null $fecha_fin
 */
class Banner extends Model
{
    protected $guarded = ['id'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'orden' => 'integer',
            'duracion_segundos' => 'integer',
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeVigentes(Builder $query): Builder
    {
        $ahora = now();

        return $query
            ->where('activo', true)
            ->where(function (Builder $q) use ($ahora) {
                $q->whereNull('fecha_inicio')
                    ->orWhere('fecha_inicio', '<=', $ahora);
            })
            ->where(function (Builder $q) use ($ahora) {
                $q->whereNull('fecha_fin')
                    ->orWhere('fecha_fin', '>=', $ahora);
            })
            ->orderBy('orden')
            ->orderBy('id');
    }

    public function imagenUrl(): ?string
    {
        if (! $this->imagen) {
            return null;
        }

        return asset('storage/'.$this->imagen);
    }

    public function destinoUrl(): string
    {
        $valor = trim((string) ($this->destino_valor ?? ''));

        return match ($this->destino_tipo) {
            'ofertas' => route('ofertas'),
            'categoria' => $valor !== ''
                ? route('tienda', ['categoria' => $valor])
                : route('tienda'),
            'marca' => $valor !== ''
                ? route('tienda', ['marca' => $valor])
                : route('tienda'),
            'producto' => ctype_digit($valor) && (int) $valor > 0
                ? url('/tienda/'.(int) $valor)
                : route('tienda'),
            'personalizado' => $this->urlPersonalizadaSegura($valor),
            default => route('tienda'),
        };
    }

    public function etiquetaDestino(): string
    {
        $valor = trim((string) ($this->destino_valor ?? ''));

        return match ($this->destino_tipo) {
            'ofertas' => 'Página de ofertas',
            'categoria' => 'Categoría: '.($valor ?: 'Todas'),
            'marca' => 'Marca: '.($valor ?: 'Todas'),
            'producto' => 'Producto #'.($valor ?: '-'),
            'personalizado' => $valor !== '' ? $valor : 'Enlace personalizado',
            default => 'Catálogo completo',
        };
    }

    public function estadoVigencia(): string
    {
        if (! $this->activo) {
            return 'Inactivo';
        }

        $ahora = now();

        if ($this->fecha_inicio && $this->fecha_inicio->gt($ahora)) {
            return 'Programado';
        }

        if ($this->fecha_fin && $this->fecha_fin->lt($ahora)) {
            return 'Finalizado';
        }

        return 'Vigente';
    }

    private function urlPersonalizadaSegura(string $url): string
    {
        if ($url === '') {
            return route('tienda');
        }

        if (str_starts_with($url, '/') || str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return '/'.ltrim($url, '/');
    }
}
