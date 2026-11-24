<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class TiendaSeeder extends Seeder
{
    public function run(): void
    {
        $marcasData = [
            'Nike' => 'nike.png',
            'Jordan' => 'jordan.png',
            'Adidas' => 'adidas.png',
            'Puma' => 'puma.png',
            'New Balance' => 'new-balance.png',
        ];

        $marcas = [];
        foreach ($marcasData as $nombre => $archivoLogo) {
            $rutaLogo = $this->asegurarImagenPublica(
                public_path('images/brands/'.$archivoLogo),
                'marcas/'.$archivoLogo
            );

            $marca = Brand::firstOrCreate(
                ['nombre' => $nombre],
                ['logo' => $rutaLogo, 'activo' => true]
            );

            if (! $marca->logo && $rutaLogo) {
                $marca->update(['logo' => $rutaLogo]);
            }

            $marcas[$nombre] = $marca;
        }

        $categorias = [];
        foreach (['Running', 'Casual', 'Basketball', 'Skate'] as $indice => $nombre) {
            $orden = $indice + 1;
            $categoria = Category::firstOrCreate(
                ['nombre' => $nombre],
                ['orden' => $orden, 'activo' => true]
            );

            if ((int) $categoria->orden !== $orden && Category::where('orden', $orden)->doesntExist()) {
                $categoria->update(['orden' => $orden]);
            }

            $categorias[$nombre] = $categoria;
        }

        $zapatillas = [
            ['Nike', 'Running', 'Nike Pegasus 41', 'NK-PEG41', 459.90, 549.90, 'nike-pegasus-41.webp'],
            ['Nike', 'Casual', 'Nike Air Max 90', 'NK-AM90', 529.90, null, 'nike-air-max-90.webp'],
            ['Nike', 'Skate', 'Nike Dunk Low', 'NK-DNKL', 479.90, null, 'nike-dunk-low.webp'],
            ['Jordan', 'Basketball', 'Air Jordan 1 High', 'JD-AJ1H', 689.90, 799.90, 'air-jordan-1-high.webp'],
            ['Jordan', 'Basketball', 'Air Jordan 4 Retro', 'JD-AJ4R', 749.90, null, 'air-jordan-4-retro.webp'],
            ['Jordan', 'Casual', 'Air Jordan 1 Low', 'JD-AJ1L', 519.90, null, 'air-jordan-1-low.webp'],
            ['Adidas', 'Casual', 'Adidas Samba OG', 'AD-SMBA', 399.90, 479.90, 'adidas-samba-og.webp'],
            ['Adidas', 'Running', 'Adidas Ultraboost', 'AD-ULTB', 649.90, null, 'adidas-ultraboost.webp'],
            ['Adidas', 'Casual', 'Adidas Superstar', 'AD-SSTR', 349.90, null, 'adidas-superstar.webp'],
            ['Puma', 'Casual', 'Puma Suede Classic', 'PM-SUED', 299.90, 359.90, 'puma-suede-classic.webp'],
            ['New Balance', 'Casual', 'New Balance 550', 'NB-550', 459.90, null, 'new-balance-550.webp'],
            ['New Balance', 'Running', 'New Balance 574', 'NB-574', 379.90, 449.90, 'new-balance-574.webp'],
        ];

        foreach ($zapatillas as [$marca, $cat, $nombre, $sku, $precio, $precioAnterior, $archivoFoto]) {
            $rutaFoto = $this->asegurarImagenPublica(
                public_path('images/products/'.$archivoFoto),
                'zapatillas/'.$archivoFoto
            );

            $producto = Product::where('sku', $sku)->first();
            $datosProducto = [
                'brand_id' => $marcas[$marca]->id,
                'category_id' => $categorias[$cat]->id,
                'nombre' => $nombre,
                'descripcion' => 'Zapatilla '.$nombre.' de la marca '.$marca.'.',
                'precio' => $precio,
                'precio_anterior' => $precioAnterior,
                'destacado' => $precio > 600,
                'activo' => true,
            ];

            if (! $producto) {
                $datosProducto['sku'] = $sku;
                $datosProducto['imagen'] = $rutaFoto;
                $producto = Product::create($datosProducto);
            } else {
                if (! $producto->imagen && $rutaFoto) {
                    $datosProducto['imagen'] = $rutaFoto;
                }
                $producto->update($datosProducto);
            }

            foreach ([38, 39, 40, 41, 42, 43, 44] as $talla) {
                $producto->sizes()->firstOrCreate(
                    ['talla' => (string) $talla],
                    ['stock' => rand(2, 12)]
                );
            }
        }

        $this->sembrarBannersIniciales();
    }

    private function sembrarBannersIniciales(): void
    {
        $bannersIniciales = [
            [
                'titulo' => 'Muévete a tu manera.',
                'subtitulo' => 'Encuentra las siluetas más buscadas de Nike, Jordan, Adidas, Puma y New Balance con stock real por talla.',
                'texto_boton' => 'Comprar ahora',
                'origen' => public_path('images/hero-zapatillas.jpg'),
                'destino_imagen' => 'banners/banner-coleccion-2026.jpg',
                'destino_tipo' => 'catalogo',
                'destino_valor' => null,
                'orden' => 1,
                'duracion_segundos' => 5,
            ],
            [
                'titulo' => 'Ofertas de temporada.',
                'subtitulo' => 'Modelos seleccionados con descuentos reales y envío rápido a todo el Perú.',
                'texto_boton' => 'Ver ofertas',
                'origen' => public_path('images/banner-calle.jpg'),
                'destino_imagen' => 'banners/banner-ofertas-temporada.jpg',
                'destino_tipo' => 'ofertas',
                'destino_valor' => null,
                'orden' => 2,
                'duracion_segundos' => 5,
            ],
        ];

        foreach ($bannersIniciales as $item) {
            $rutaImagen = $this->asegurarImagenPublica($item['origen'], $item['destino_imagen']);

            if (! $rutaImagen) {
                continue;
            }

            Banner::firstOrCreate(
                ['titulo' => $item['titulo']],
                [
                    'subtitulo' => $item['subtitulo'],
                    'texto_boton' => $item['texto_boton'],
                    'imagen' => $rutaImagen,
                    'destino_tipo' => $item['destino_tipo'],
                    'destino_valor' => $item['destino_valor'],
                    'orden' => $item['orden'],
                    'duracion_segundos' => $item['duracion_segundos'],
                    'activo' => true,
                ]
            );
        }
    }

    private function asegurarImagenPublica(string $rutaOrigen, string $rutaDestino): ?string
    {
        if (! File::exists($rutaOrigen)) {
            return null;
        }

        if (! Storage::disk('public')->exists($rutaDestino)) {
            $contenido = File::get($rutaOrigen);
            Storage::disk('public')->put($rutaDestino, $contenido);
        }

        return $rutaDestino;
    }
}
