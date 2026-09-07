<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('fullname')->nullable()->after('name');
            $table->string('phone', 50)->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->string('role', 20)->default('customer')->after('password');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_phone', 50);
            $table->string('customer_email', 100)->nullable();
            $table->text('customer_address');
            $table->string('payment_method', 50);
            $table->decimal('total_amount', 12, 2);
            $table->string('status', 50)->default('Pending');
            $table->timestamp('created_at')->useCurrent();
            $table->text('customer_note')->nullable();
            $table->string('shipping_code', 100)->nullable();
            $table->date('estimated_delivery_date')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->uuid('idempotency_key')->nullable()->unique();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('price', 12, 2);
        });

        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->timestamp('created_at')->useCurrent();
        });

        DB::table('users')->insert([
            'name' => 'Administrator',
            'fullname' => 'Administrator',
            'phone' => '0999999999',
            'email' => 'admin@kkm.vn',
            'address' => 'KKM Headquarters',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['fullname', 'phone', 'address', 'role']);
        });
    }
};