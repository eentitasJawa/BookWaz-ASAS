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
        // 1. Tambah kolom pada tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'NIK')) {
                $table->string('NIK', 30)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('NIK');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('user')->after('address');
            }
        });

        // 2. Tabel categories
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        // 3. Tabel books
        if (!Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->integer('id', true);
                $table->integer('category_id');
                $table->string('title', 255);
                $table->string('author', 150);
                $table->string('publisher', 150)->nullable();
                $table->integer('year')->nullable();
                $table->decimal('price', 12, 2);
                $table->integer('stock')->default(0);
                $table->text('description')->nullable();
                $table->string('cover_image', 255)->nullable();
                $table->timestamp('created_at')->nullable();

                $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            });
        }

        // 4. Tabel orders
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('order_number', 50)->unique();
                $table->unsignedBigInteger('user_id');
                $table->string('recipient_name', 100);
                $table->string('recipient_phone', 20);
                $table->text('shipping_address');
                $table->string('payment_method', 50);
                $table->string('payment_status', 50)->default('Lunas');
                $table->string('order_status', 50)->default('Menunggu Konfirmasi');
                $table->decimal('total_amount', 12, 2);
                $table->text('notes')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 5. Tabel order_items
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->integer('id', true);
                $table->integer('order_id');
                $table->integer('book_id')->nullable();
                $table->string('book_title', 255);
                $table->decimal('price', 12, 2);
                $table->integer('quantity');
                $table->decimal('subtotal', 12, 2);

                $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            });
        }

        // 6. Tabel user_carts
        if (!Schema::hasTable('user_carts')) {
            Schema::create('user_carts', function (Blueprint $table) {
                $table->integer('id', true);
                $table->unsignedBigInteger('user_id')->unique();
                $table->longText('cart_data')->nullable();
                $table->timestamp('updated_at')->nullable();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 7. Tabel banners
        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('title', 255);
                $table->text('subtitle')->nullable();
                $table->string('badge_text', 100)->nullable();
                $table->string('btn1_label', 100)->nullable();
                $table->string('btn1_url', 255)->nullable();
                $table->string('btn2_label', 100)->nullable();
                $table->string('btn2_url', 255)->nullable();
                $table->string('bg_class', 50)->nullable();
                $table->string('image', 255)->nullable();
                $table->string('image_2', 255)->nullable();
                $table->string('image_3', 255)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamp('created_at')->nullable();
            });
        }

        // 8. Tabel messages
        if (!Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->integer('id', true);
                $table->string('ticket_number', 50)->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('topic', 100)->nullable();
                $table->string('order_number', 50)->nullable();
                $table->string('name', 100);
                $table->string('email', 100);
                $table->string('subject', 255)->nullable();
                $table->text('message');
                $table->string('status', 50)->default('Menunggu Tanggapan');
                $table->text('reply')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->timestamp('created_at')->nullable();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('user_carts');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('books');
        Schema::dropIfExists('categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'NIK', 'address', 'role']);
        });
    }
};
