<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function mostrar(Request $request, Order $order): View
    {
        $this->autorizarAcceso($request, $order);
        $order->load('items');

        return view('receipt', array_merge(StoreController::datosNavegacion('pedidos'), [
            'order' => $order,
            'compraRecienConfirmada' => (bool) session('compra_confirmada', false),
        ]));
    }

    public function descargarPdf(Request $request, Order $order): Response
    {
        $this->autorizarAcceso($request, $order);
        $order->load('items');

        $html = view('receipt-pdf', [
            'order' => $order,
        ])->render();

        $options = new Options;
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $nombreArchivo = 'comprobante-'.preg_replace('/[^A-Za-z0-9\-_]/', '', $order->numeroComprobanteVisible()).'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$nombreArchivo.'"',
        ]);
    }

    public function ticket(Request $request, Order $order): View
    {
        $this->autorizarAcceso($request, $order);
        $order->load('items');

        $formato = $request->query('formato') === '58' ? '58' : '80';

        return view('receipt-ticket', [
            'order' => $order,
            'formato' => $formato,
            'autoImprimir' => $request->boolean('auto'),
        ]);
    }

    public function imprimirA4(Request $request, Order $order): View
    {
        $this->autorizarAcceso($request, $order);
        $order->load('items');

        return view('receipt-a4', [
            'order' => $order,
            'autoImprimir' => $request->boolean('auto'),
        ]);
    }

    private function autorizarAcceso(Request $request, Order $order): void
    {
        $user = Auth::user();

        // El administrador puede consultar cualquier comprobante.
        if ($user && $user->isAdmin()) {
            return;
        }

        // Un cliente autenticado solo puede consultar sus propios pedidos.
        if ($user) {
            if ($order->user_id !== null && (int) $order->user_id === (int) $user->id) {
                return;
            }

            abort(403, 'No tienes permiso para ver este comprobante.');
        }

        // Un invitado solo puede consultar el comprobante de una compra realizada en su propia sesión.
        $invitadoIds = $request->session()->get('guest_order_ids', []);
        if ($order->user_id === null && in_array($order->id, $invitadoIds, true)) {
            return;
        }

        abort(403, 'No tienes permiso para ver este comprobante.');
    }
}
