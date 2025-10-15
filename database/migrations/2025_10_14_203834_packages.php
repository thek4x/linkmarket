<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            // Paket Adı ve Açıklaması
            $table->string('name')->unique()->comment('Üyelik paketinin adı (Örn: 30 Günlük Premium)');
            $table->text('description')->nullable()->comment('Paket açıklaması');

            // Fiyatlandırma ve Süre
            $table->decimal('price', 8, 2)->default(0.00)->comment('Paket fiyatı');
            $table->integer('duration_days')->comment('Üyeliğin süresi (gün cinsinden)');

            // Opsiyonel Kısıtlamalar/Ekstralar
            // Eğer is_unlimited_access = false ise, bu alana bir miktar kredi eklenebilir.
            $table->integer('base_credits')->default(0)->comment('Pakete dahil edilen başlangıç kredi miktarı');


            // Satış Durumu
            $table->boolean('is_active')->default(true)->comment('Paketin satışta olup olmadığı');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
