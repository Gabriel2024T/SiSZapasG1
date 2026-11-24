<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class StoreContactConfig
{
    private const ARCHIVO = 'tienda_contacto.json';

    /**
     * @return array<string, string>
     */
    public static function porDefecto(): array
    {
        return [
            'whatsapp_numero' => '51999999999',
            'whatsapp_visible' => '+51 999 999 999',
            'correo' => 'hola@zapatillas.pe',
            'horario' => 'Lunes a sábado de 9:00 a. m. a 8:00 p. m.',
            'ubicacion_titulo' => 'Despacho desde Lima',
            'ubicacion_detalle' => 'Envíos a todo Lima Metropolitana y provincias del Perú.',
            'ciudad_footer' => 'Lima, Perú',
            'lema_footer' => 'Muévete con intención. Todo empieza por tus pies.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function obtener(): array
    {
        $base = self::porDefecto();

        if (! Storage::disk('local')->exists(self::ARCHIVO)) {
            return $base;
        }

        $guardado = json_decode((string) Storage::disk('local')->get(self::ARCHIVO), true);

        if (! is_array($guardado)) {
            return $base;
        }

        return array_merge($base, array_intersect_key($guardado, $base));
    }

    /**
     * @param  array<string, string>  $datos
     */
    public static function guardar(array $datos): void
    {
        $actual = self::obtener();
        $limpio = array_merge($actual, array_intersect_key($datos, self::porDefecto()));
        $limpio['whatsapp_numero'] = preg_replace('/\D+/', '', (string) $limpio['whatsapp_numero']) ?: self::porDefecto()['whatsapp_numero'];

        $json = json_encode($limpio, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        Storage::disk('local')->put(self::ARCHIVO, $json !== false ? $json : '{}');
    }
}
