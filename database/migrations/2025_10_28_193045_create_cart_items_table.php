<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
//            $table->uuid("cart_id");
//            $table->foreign("cart_id")->references("id")->on("carts")->cascadeOnDelete();
//            in short
            $table->foreignUuid("cart_id")->constrained("carts")->cascadeOnDelete();

            $table->foreignIdFor(Product::class)->constrained()->cascadeOnDelete();
            $table->bigInteger('quantity')->default(1);
            $table->timestamps();
            $table->unique(['cart_id', 'product_id']);
        });

        DB::statement('ALTER TABLE cart_items MODIFY COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;');
        DB::statement('ALTER TABLE cart_items MODIFY COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
