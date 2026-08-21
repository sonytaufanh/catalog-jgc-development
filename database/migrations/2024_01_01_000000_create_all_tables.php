<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class CreateAllTables extends Migration
{
    public function up()
    {
        // USERS
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('admin'); // super_admin, admin, approval
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        // Insert super admin
        \DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'admin@modernland.co.id',
            'password' => Hash::make('modern888'),
            'role' => 'super_admin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // CLUSTERS
        Schema::create('clusters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['perumahan', 'apartemen', 'komersil', 'kavling'])->default('perumahan');
            $table->text('description')->nullable();
            $table->string('logo_path')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // PRODUCTS
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('cluster_id')->nullable();
            $table->string('parent_name');
            $table->string('category_name');
            $table->string('block_unit')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->text('description')->nullable();
            $table->text('promo')->nullable();
            $table->boolean('is_best_deal')->default(false);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // PRODUCT DETAILS
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->string('parent_id'); // uuid reference
            $table->integer('floor')->nullable()->default(0);
            $table->integer('electricity')->nullable()->default(0);
            $table->decimal('land_length', 10, 2)->nullable()->default(0);
            $table->decimal('land_width', 10, 2)->nullable()->default(0);
            $table->decimal('building_length', 10, 2)->nullable()->default(0);
            $table->decimal('building_width', 10, 2)->nullable()->default(0);
            $table->decimal('luas_tanah', 10, 2)->nullable()->default(0);
            $table->decimal('luas_bangunan', 10, 2)->nullable()->default(0);
            $table->decimal('luas_unit', 10, 2)->nullable()->default(0);
            $table->decimal('panjang_tanah', 10, 2)->nullable()->default(0);
            $table->decimal('lebar_tanah', 10, 2)->nullable()->default(0);
            $table->integer('bedroom')->nullable()->default(0);
            $table->integer('bedroom_bonus')->nullable()->default(0);
            $table->integer('bathroom')->nullable()->default(0);
            $table->integer('bathroom_bonus')->nullable()->default(0);
            $table->integer('garage')->nullable()->default(0);
            $table->integer('garage_bonus')->nullable()->default(0);
            $table->integer('carport')->nullable()->default(0);
            $table->integer('kitchen')->nullable()->default(0);
            $table->integer('kitchen_bonus')->nullable()->default(0);
            $table->integer('living_room')->nullable()->default(0);
            $table->integer('living_room_bonus')->nullable()->default(0);
            $table->integer('ruang_keluarga')->nullable()->default(0);
            $table->integer('ruang_usaha')->nullable()->default(0);
            $table->integer('additional_room')->nullable()->default(0);
            $table->integer('additional_room_bonus')->nullable()->default(0);
            $table->string('sumber_air')->nullable();
            $table->string('furnished')->nullable();
            $table->string('view_direction')->nullable();
            $table->string('tower')->nullable();
            $table->string('balkon')->nullable();
            $table->string('parkir')->nullable();
            $table->string('parkir_bayar')->nullable();
            $table->string('kontur_tanah')->nullable();
            $table->string('bentuk_tanah')->nullable();
            $table->string('stock_status')->nullable();
            $table->text('map_embed_code')->nullable();
            $table->string('cluster_logo_path')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // PRODUCT PRICES
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->string('parent_id'); // uuid reference
            $table->string('prefix')->nullable();
            $table->bigInteger('price')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // PRODUCT IMAGES
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->string('parent_id'); // uuid reference
            $table->string('image');
            $table->string('type')->default('exterior'); // exterior, fasad
            $table->string('description')->nullable();
            $table->integer('position')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // FASILITAS
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->nullable();
            $table->string('name');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // FASILITAS TRANSACTIONS
        Schema::create('fasilitas_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('parent_id'); // cluster_id or product uuid
            $table->unsignedBigInteger('fasilitas_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // MY SLIDERS (Banners)
        Schema::create('my_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('action')->nullable();
            $table->string('action_link')->nullable();
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // SALES
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // SHARE LINKS
        Schema::create('share_links', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('product_uuid');
            $table->unsignedBigInteger('sales_id');
            $table->string('sales_name')->nullable();
            $table->string('sales_phone')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->integer('views')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // APPROVAL REQUESTS
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->string('product_uuid');
            $table->unsignedBigInteger('requested_by');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('handled_by')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamps();
        });

        // APPROVAL SETTINGS
        Schema::create('approval_settings', function (Blueprint $table) {
            $table->id();
            $table->string('pin')->nullable();
            $table->boolean('is_open')->default(true);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert default approval setting
        \DB::table('approval_settings')->insert([
            'pin' => '123456',
            'is_open' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // CMS NOTIFICATIONS
        Schema::create('cms_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('type')->nullable();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cms_notifications');
        Schema::dropIfExists('approval_settings');
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('share_links');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('my_sliders');
        Schema::dropIfExists('fasilitas_transactions');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_prices');
        Schema::dropIfExists('product_details');
        Schema::dropIfExists('products');
        Schema::dropIfExists('clusters');
        Schema::dropIfExists('users');
    }
}
