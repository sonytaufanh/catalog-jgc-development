<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatalogSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('catalog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        \DB::table('catalog_settings')->insert([
            'key' => 'price_disclaimer',
            'value' => 'Harga dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya. Hubungi tim sales kami untuk informasi terbaru dan penawaran spesial.',
            'updated_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('catalog_settings');
    }
}
