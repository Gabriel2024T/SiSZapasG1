<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Support\StoreContactConfig;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    public static function datosNavegacion(string $paginaActiva = ''): array
    {
        $user = Auth::user();

        $accountUrl = route('login');
        $accountLabel = 'Mi cuenta';
        $footerAdminUrl = route('login');
        $footerAdminLabel = 'Administración';

        if ($user) {
            if ($user->isAdmin()) {
                $accountUrl = route('dashboard');
                $accountLabel = 'Panel';
                $footerAdminUrl = route('dashboard');
            } else {
                $accountUrl = route('mis-pedidos');
                $accountLabel = 'Mis pedidos';
                $footerAdminUrl = route('mis-pedidos');
                $footerAdminLabel = 'Mis pedidos';
            }
        }

        $cartSession = session('cart', []);
        $cartCount = 0;
        if (is_array($cartSession)) {
            foreach ($cartSession as $linea) {
                $cartCount += (int) ($linea['cantidad'] ?? 0);
            }
        }

        $nav = [
            'paginaActiva' => $paginaActiva,
            'cartCount' => $cartCount,
            'accountUrl' => $accountUrl,
            'accountLabel' => $accountLabel,
            'footerAdminUrl' => $footerAdminUrl,
            'footerAdminLabel' => $footerAdminLabel,
            'searchQuery' => (string) request('search', ''),
            'contacto' => StoreContactConfig::obtener(),
        ];

        return array_merge($nav, ['nav' => $nav]);
    }

    /**
     * @return Builder<Product>
     */
    private function consultaProductosActivos(): Builder
    {
        return Product::with(['brand', 'category', 'sizes'])
            ->withSum('sizes as stock_total', 'stock')
            ->where('activo', true)
            ->whereHas('brand', fn ($q) => $q->where('activo', true))
            ->whereHas('category', fn ($q) => $q->where('activo', true));
    }

    public function inicio(): View
    {
        $featuredProducts = $this->consultaProductosActivos()
            ->orderByDesc('destacado')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $newProducts = $this->consultaProductosActivos()
            ->whereNotIn('id', $featuredProducts->pluck('id'))
            ->orderByDesc('id')
            ->take(4)
            ->get();

        if ($newProducts->isEmpty()) {
            $newProducts = $featuredProducts;
        }

        $brands = Brand::where('activo', true)
            ->withCount(['products' => fn ($q) => $q->where('activo', true)])
            ->orderBy('id')
            ->get();

        $categories = Category::where('activo', true)
            ->withCount(['products' => fn ($q) => $q->where('activo', true)])
            ->with([
                'products' => fn ($q) => $q
                    ->where('activo', true)
                    ->whereNotNull('imagen')
                    ->orderByDesc('destacado')
                    ->orderBy('id'),
            ])
            ->orderBy('orden')
            ->orderBy('id')
            ->get()
            ->each(function (Category $category) {
                $imagenCategoria = $category->imagenUrl();
                if ($imagenCategoria) {
                    $category->imagen_portada = $imagenCategoria;

                    return;
                }

                $productoConFoto = $category->products->first();
                $category->imagen_portada = $productoConFoto
                    ? asset('storage/'.$productoConFoto->imagen)
                    : asset('images/hero-zapatillas.jpg');
            });

        $banners = Banner::vigentes()->get();

        return view('home', array_merge(self::datosNavegacion('inicio'), [
            'banners' => $banners,
            'featuredProducts' => $featuredProducts,
            'newProducts' => $newProducts,
            'brands' => $brands,
            'categories' => $categories,
        ]));
    }

    public function catalogo(): View
    {
        $products = $this->consultaProductosActivos()
            ->orderBy('id')
            ->get();

        $brands = Brand::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $categories = Category::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $tallas = $products
            ->flatMap(fn ($product) => $product->sizes->where('stock', '>', 0)->pluck('talla'))
            ->unique()
            ->sortBy(fn ($t) => (int) $t)
            ->values();

        return view('catalog', array_merge(self::datosNavegacion('catalogo'), [
            'products' => $products,
            'brands' => $brands,
            'categories' => $categories,
            'tallas' => $tallas,
        ]));
    }

    public function marcas(): View
    {
        $brands = Brand::where('activo', true)
            ->with([
                'products' => fn ($q) => $q
                    ->with(['brand', 'category'])
                    ->withSum('sizes as stock_total', 'stock')
                    ->where('activo', true)
                    ->whereHas('category', fn ($cat) => $cat->where('activo', true))
                    ->orderBy('id'),
            ])
            ->orderBy('id')
            ->get();

        return view('brands', array_merge(self::datosNavegacion('marcas'), [
            'brands' => $brands,
        ]));
    }

    public function ofertas(): View
    {
        $products = $this->consultaProductosActivos()
            ->whereNotNull('precio_anterior')
            ->whereColumn('precio_anterior', '>', 'precio')
            ->get()
            ->sortByDesc(fn ($product) => $product->porcentajeDescuento())
            ->values();

        $maxDiscount = $products->isNotEmpty()
            ? $products->max(fn ($product) => $product->porcentajeDescuento())
            : 0;

        return view('offers', array_merge(self::datosNavegacion('ofertas'), [
            'products' => $products,
            'maxDiscount' => $maxDiscount,
        ]));
    }

    public function producto(Product $product): View
    {
        abort_unless($product->activo, 404);

        $product->load(['brand', 'category', 'sizes']);
        $tallas = $product->sizes->sortBy(fn ($s) => (int) $s->talla)->values();
        $stockTotal = (int) $tallas->sum('stock');
        $hayStock = $stockTotal > 0;
        $tallaOld = old('talla', '');
        $tallaSeleccionada = is_string($tallaOld) ? $tallaOld : '';

        $tallaObj = $tallas->firstWhere('talla', $tallaSeleccionada);
        if (! $tallaObj || (int) $tallaObj->stock < 1) {
            $tallaSeleccionada = '';
        }

        $cantidadOld = old('cantidad', '1');
        $cantidadInicial = max(1, is_scalar($cantidadOld) ? (int) $cantidadOld : 1);

        return view('product-detail', array_merge(self::datosNavegacion('catalogo'), [
            'product' => $product,
            'tallas' => $tallas,
            'hayStock' => $hayStock,
            'stockTotal' => $stockTotal,
            'tallaSeleccionada' => $tallaSeleccionada,
            'cantidadInicial' => $cantidadInicial,
        ]));
    }

    public function contacto(): View
    {
        return view('contact', array_merge(self::datosNavegacion('contacto'), [
            'mensajeExito' => (string) session('contacto_enviado', ''),
        ]));
    }

    public function enviarContacto(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:120',
            'correo' => 'required|email|max:150',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|min:10|max:1500',
        ]);

        Log::info('Mensaje de contacto recibido desde la tienda', $datos);

        return redirect()->route('contacto')
            ->with('contacto_enviado', '¡Gracias, '.$datos['nombre'].'! Recibimos tu mensaje y te responderemos muy pronto.');
    }

    public function misPedidos(): View
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders', array_merge(self::datosNavegacion('pedidos'), [
            'orders' => $orders,
            'user' => Auth::user(),
        ]));
    }
}
