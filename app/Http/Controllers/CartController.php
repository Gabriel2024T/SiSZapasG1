<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        [$items, $total] = $this->armarCarrito();
        $user = Auth::user();

        if (count($items) > 0 && ! session()->has('checkout_token')) {
            session(['checkout_token' => (string) Str::uuid()]);
        }

        $tipoComprobante = $this->oldString('tipo_comprobante', 'boleta');
        if (! in_array($tipoComprobante, ['boleta', 'factura'], true)) {
            $tipoComprobante = 'boleta';
        }

        $erroresCheckout = session()->has('errors') && (
            session('errors')->hasAny([
                'cliente', 'email', 'telefono', 'direccion', 'metodo_pago',
                'tipo_comprobante', 'dni', 'nombres_boleta', 'ruc', 'razon_social', 'direccion_fiscal',
            ])
        );

        return view('cart', array_merge(StoreController::datosNavegacion('carrito'), [
            'items' => $items,
            'total' => $total,
            'checkoutToken' => (string) session('checkout_token', ''),
            'clienteInicial' => $this->oldString('cliente', $user ? $user->name : ''),
            'emailInicial' => $this->oldString('email', $user ? $user->email : ''),
            'nombresBoletaInicial' => $this->oldString('nombres_boleta', $user ? $user->name : ''),
            'tipoComprobante' => $tipoComprobante,
            'mostrarCheckout' => old('_checkout') === '1' || $erroresCheckout,
        ]));
    }

    private function oldString(string $key, string $default = ''): string
    {
        $val = old($key, $default);

        return is_string($val) ? $val : $default;
    }

    public function agregar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'talla' => 'required|string|max:10',
            'cantidad' => 'required|integer|min:1',
        ], [
            'talla.required' => 'Elige una talla disponible.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad mínima es 1.',
        ]);

        $product = Product::with('sizes')
            ->where('activo', true)
            ->findOrFail((int) $datos['product_id']);

        if ((int) $product->sizes->sum('stock') < 1) {
            return back()
                ->withInput()
                ->withErrors(['stock' => 'PRODUCTO NO DISPONIBLE. No hay stock en ninguna talla.']);
        }

        $size = $product->sizes->firstWhere('talla', (string) $datos['talla']);

        if (! $size || (int) $size->stock < 1) {
            return back()
                ->withInput()
                ->withErrors(['talla' => 'La talla '.$datos['talla'].' está agotada y no se puede seleccionar.']);
        }

        $stockDisponible = (int) $size->stock;
        $cantidadSolicitada = (int) $datos['cantidad'];

        if ($cantidadSolicitada > $stockDisponible) {
            return back()
                ->withInput()
                ->withErrors([
                    'cantidad' => 'Stock insuficiente. El stock máximo disponible en talla '.$size->talla.' es '.$stockDisponible.'.',
                ]);
        }

        $cart = session('cart', []);
        $key = $product->id.'-'.$datos['talla'];
        $enCarrito = (int) ($cart[$key]['cantidad'] ?? 0);

        if (($enCarrito + $cantidadSolicitada) > $stockDisponible) {
            $restantes = max(0, $stockDisponible - $enCarrito);
            $detalle = $restantes > 0
                ? 'Ya tienes '.$enCarrito.' en tu carrito; puedes agregar hasta '.$restantes.' más.'
                : 'Ya tienes el máximo disponible ('.$stockDisponible.') en tu carrito.';

            return back()
                ->withInput()
                ->withErrors([
                    'cantidad' => 'El stock máximo en talla '.$size->talla.' es '.$stockDisponible.'. '.$detalle,
                ]);
        }

        $cart[$key] = [
            'product_id' => $product->id,
            'talla' => (string) $datos['talla'],
            'cantidad' => $enCarrito + $cantidadSolicitada,
        ];

        session([
            'cart' => $cart,
            'checkout_token' => (string) Str::uuid(),
        ]);

        return redirect()->route('carrito');
    }

    public function cambiar(Request $request): RedirectResponse
    {
        $key = (string) $request->input('key', '');
        $delta = (int) $request->input('delta', 0);
        $cart = session('cart', []);

        if ($key === '' || ! isset($cart[$key])) {
            return redirect()->route('carrito');
        }

        $nueva = (int) $cart[$key]['cantidad'] + $delta;

        if ($nueva < 1) {
            unset($cart[$key]);
            session(['cart' => $cart]);

            return redirect()->route('carrito');
        }

        $producto = Product::where('activo', true)->find((int) $cart[$key]['product_id']);
        $stock = (int) ProductSize::where('product_id', $cart[$key]['product_id'])
            ->where('talla', $cart[$key]['talla'])
            ->value('stock');

        if (! $producto || $stock < 1) {
            $nombre = $producto ? $producto->nombre : 'El producto';
            $talla = $cart[$key]['talla'];
            unset($cart[$key]);
            session(['cart' => $cart]);

            return redirect()->route('carrito')
                ->withErrors(['stock' => $nombre.' en talla '.$talla.' ya no tiene stock disponible.']);
        }

        if ($nueva > $stock) {
            $cart[$key]['cantidad'] = $stock;
            session(['cart' => $cart]);

            return redirect()->route('carrito')
                ->withErrors([
                    'stock' => 'Stock máximo alcanzado para '.$producto->nombre.' en talla '.$cart[$key]['talla'].': solo hay '.$stock.' disponible(s).',
                ]);
        }

        $cart[$key]['cantidad'] = $nueva;
        session(['cart' => $cart]);

        return redirect()->route('carrito');
    }

    public function quitar(Request $request): RedirectResponse
    {
        $key = (string) $request->input('key', '');
        $cart = session('cart', []);

        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->route('carrito');
    }

    public function vaciar(): RedirectResponse
    {
        session()->forget(['cart', 'checkout_token']);

        return redirect()->route('carrito');
    }

    public function confirmar(Request $request): RedirectResponse
    {
        $checkoutToken = trim((string) $request->input('checkout_token', ''));

        // Protección contra doble envío: si este token ya generó un pedido, redirigir al comprobante existente.
        if ($checkoutToken !== '') {
            $pedidoExistente = Order::where('checkout_token', $checkoutToken)->first();
            if ($pedidoExistente) {
                $this->registrarAccesoInvitado($pedidoExistente);

                return redirect()->route('comprobante.mostrar', $pedidoExistente)
                    ->with('compra_confirmada', true);
            }
        }

        $datos = $this->validarCheckout($request);
        $cartRaw = session('cart', []);

        if (! is_array($cartRaw) || count($cartRaw) === 0) {
            return redirect()->route('carrito')
                ->withErrors(['stock' => 'Tu carrito está vacío.']);
        }

        $productIds = array_map(
            static fn (array $linea): int => (int) ($linea['product_id'] ?? 0),
            $cartRaw
        );

        $productos = Product::whereIn('id', $productIds)
            ->where('activo', true)
            ->get()
            ->keyBy('id');

        $tokenFinal = $checkoutToken !== '' ? Str::limit($checkoutToken, 64, '') : (string) Str::uuid();

        try {
            $order = $this->crearPedidoEnTransaccion($cartRaw, $productos, $datos, $tokenFinal);
        } catch (\RuntimeException $e) {
            return redirect()->route('carrito')
                ->withInput()
                ->withErrors(['stock' => $e->getMessage()]);
        }

        session()->forget(['cart', 'checkout_token']);
        $this->registrarAccesoInvitado($order);

        return redirect()->route('comprobante.mostrar', $order)
            ->with('compra_confirmada', true);
    }

    /**
     * @return array<string, mixed>
     */
    private function validarCheckout(Request $request): array
    {
        return $request->validate([
            'cliente' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'telefono' => 'required|digits:9',
            'direccion' => 'required|string|max:200',
            'metodo_pago' => 'required|in:efectivo,yape,tarjeta',
            'tipo_comprobante' => 'required|in:boleta,factura',
            'dni' => 'exclude_unless:tipo_comprobante,boleta|required|digits:8',
            'nombres_boleta' => 'exclude_unless:tipo_comprobante,boleta|required|string|max:180',
            'ruc' => 'exclude_unless:tipo_comprobante,factura|required|digits:11',
            'razon_social' => 'exclude_unless:tipo_comprobante,factura|required|string|max:180',
            'direccion_fiscal' => 'exclude_unless:tipo_comprobante,factura|required|string|max:255',
        ], [
            'cliente.required' => 'Escribe tu nombre completo.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'El correo electrónico no es válido.',
            'telefono.required' => 'Escribe tu número de celular.',
            'telefono.digits' => 'El celular debe tener 9 dígitos.',
            'direccion.required' => 'Escribe la dirección de entrega.',
            'tipo_comprobante.required' => 'Selecciona si deseas boleta o factura.',
            'tipo_comprobante.in' => 'El tipo de comprobante seleccionado no es válido.',
            'dni.required' => 'Ingresa el número de DNI para la boleta.',
            'dni.digits' => 'El DNI debe tener exactamente 8 dígitos numéricos.',
            'nombres_boleta.required' => 'Ingresa los nombres y apellidos para la boleta.',
            'ruc.required' => 'Ingresa el número de RUC para la factura.',
            'ruc.digits' => 'El RUC debe tener exactamente 11 dígitos numéricos.',
            'razon_social.required' => 'Ingresa la razón social para la factura.',
            'direccion_fiscal.required' => 'Ingresa la dirección fiscal para la factura.',
        ]);
    }

    /**
     * @param  array<string, array{product_id: int, talla: string, cantidad: int}>  $cartRaw
     * @param  EloquentCollection<int, Product>  $productos
     * @param  array<string, mixed>  $datos
     */
    private function crearPedidoEnTransaccion(array $cartRaw, EloquentCollection $productos, array $datos, string $tokenFinal): Order
    {
        return DB::transaction(function () use ($cartRaw, $productos, $datos, $tokenFinal) {
            $duplicado = Order::where('checkout_token', $tokenFinal)->lockForUpdate()->first();
            if ($duplicado) {
                return $duplicado;
            }

            [$lineas, $subtotal] = $this->reservarStockYArmarLineas($cartRaw, $productos);
            $esFactura = $datos['tipo_comprobante'] === 'factura';

            $order = Order::create([
                'user_id' => Auth::id(),
                'codigo' => 'PED-'.Str::upper(Str::random(8)),
                'tipo_comprobante' => $datos['tipo_comprobante'],
                'numero_comprobante' => $this->generarNumeroComprobante((string) $datos['tipo_comprobante']),
                'documento_tipo' => $esFactura ? 'RUC' : 'DNI',
                'documento_numero' => $esFactura ? $datos['ruc'] : $datos['dni'],
                'documento_nombre' => $esFactura ? $datos['razon_social'] : $datos['nombres_boleta'],
                'direccion_fiscal' => $esFactura ? $datos['direccion_fiscal'] : null,
                'cliente' => $datos['cliente'],
                'email' => $datos['email'],
                'telefono' => $datos['telefono'],
                'direccion' => $datos['direccion'],
                'metodo_pago' => $datos['metodo_pago'],
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'checkout_token' => $tokenFinal,
            ]);

            $order->items()->createMany($lineas);

            return $order;
        });
    }

    /**
     * @param  array<string, array{product_id: int, talla: string, cantidad: int}>  $cartRaw
     * @param  EloquentCollection<int, Product>  $productos
     * @return array{0: array<int, array<string, mixed>>, 1: float}
     */
    private function reservarStockYArmarLineas(array $cartRaw, EloquentCollection $productos): array
    {
        $subtotal = 0;
        $lineas = [];

        foreach ($cartRaw as $linea) {
            $producto = $productos->get($linea['product_id']);
            if (! $producto) {
                throw new \RuntimeException('Uno de los productos de tu carrito ya no está disponible.');
            }

            $talla = (string) $linea['talla'];
            $cantidad = (int) $linea['cantidad'];

            $size = ProductSize::where('product_id', $producto->id)
                ->where('talla', $talla)
                ->lockForUpdate()
                ->first();

            $stockActual = $size ? (int) $size->stock : 0;

            if ($stockActual < 1) {
                throw new \RuntimeException(
                    $producto->nombre.' en talla '.$talla.' ya no tiene stock disponible (PRODUCTO NO DISPONIBLE).'
                );
            }

            if ($cantidad < 1 || $stockActual < $cantidad) {
                throw new \RuntimeException(
                    'Stock insuficiente para '.$producto->nombre.' en talla '.$talla.'. Stock máximo disponible: '.$stockActual.'.'
                );
            }

            $size->decrement('stock', $cantidad);

            $precio = (float) $producto->precio;
            $subtotal += $precio * $cantidad;

            $lineas[] = [
                'product_id' => $producto->id,
                'nombre' => $producto->nombre,
                'talla' => $talla,
                'cantidad' => $cantidad,
                'precio' => $precio,
            ];
        }

        return [$lineas, $subtotal];
    }

    private function generarNumeroComprobante(string $tipo): string
    {
        $serie = $tipo === 'factura' ? 'F001' : 'B001';

        $ultimo = Order::where('tipo_comprobante', $tipo)
            ->whereNotNull('numero_comprobante')
            ->where('numero_comprobante', 'like', $serie.'-%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('numero_comprobante');

        $correlativo = 1;
        if (is_string($ultimo) && str_contains($ultimo, '-')) {
            $partes = explode('-', $ultimo);
            $correlativo = ((int) end($partes)) + 1;
        }

        return sprintf('%s-%08d', $serie, $correlativo);
    }

    private function registrarAccesoInvitado(Order $order): void
    {
        if ($order->user_id !== null) {
            return;
        }

        $permitidos = session('guest_order_ids', []);
        if (! in_array($order->id, $permitidos, true)) {
            $permitidos[] = $order->id;
            session(['guest_order_ids' => $permitidos]);
        }
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: float}
     */
    private function armarCarrito(): array
    {
        $cart = session('cart', []);
        if (! is_array($cart)) {
            $cart = [];
        }

        $productIds = array_map(
            static fn (array $linea): int => (int) ($linea['product_id'] ?? 0),
            $cart
        );

        $productos = Product::with('brand')
            ->whereIn('id', $productIds)
            ->where('activo', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $valido = [];
        $total = 0;

        foreach ($cart as $key => $linea) {
            $producto = $productos->get($linea['product_id']);

            if (! $producto) {
                continue;
            }

            $stock = (int) ProductSize::where('product_id', $producto->id)
                ->where('talla', $linea['talla'])
                ->value('stock');

            if ($stock < 1) {
                continue;
            }

            $cantidad = min((int) $linea['cantidad'], $stock);
            $subtotal = $cantidad * (float) $producto->precio;
            $total += $subtotal;

            $valido[$key] = array_merge($linea, ['cantidad' => $cantidad]);
            $items[] = [
                'key' => $key,
                'producto' => $producto,
                'talla' => $linea['talla'],
                'cantidad' => $cantidad,
                'stock' => $stock,
                'subtotal' => $subtotal,
            ];
        }

        session(['cart' => $valido]);

        return [$items, $total];
    }
}
