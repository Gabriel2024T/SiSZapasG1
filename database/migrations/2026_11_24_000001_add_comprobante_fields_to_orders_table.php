<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tipo_comprobante', 20)->default('boleta')->after('codigo');
            $table->string('numero_comprobante', 30)->nullable()->unique()->after('tipo_comprobante');
            $table->string('documento_tipo', 10)->nullable()->after('numero_comprobante');
            $table->string('documento_numero', 20)->nullable()->after('documento_tipo');
            $table->string('documento_nombre', 180)->nullable()->after('documento_numero');
            $table->string('direccion_fiscal', 255)->nullable()->after('documento_nombre');
            $table->decimal('subtotal', 10, 2)->nullable()->after('metodo_pago');
            $table->string('checkout_token', 64)->nullable()->unique()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['numero_comprobante']);
            $table->dropUnique(['checkout_token']);
            $table->dropColumn([
                'tipo_comprobante',
                'numero_comprobante',
                'documento_tipo',
                'documento_numero',
                'documento_nombre',
                'direccion_fiscal',
                'subtotal',
                'checkout_token',
            ]);
        });
    }
};
