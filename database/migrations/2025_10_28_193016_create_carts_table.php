<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->uuid("id")->primary();
//            $table->binary("id", length: 16)->primary();
            $table->timestamps();
        });

//        DB::statement('ALTER TABLE carts MODIFY COLUMN id CHR(16) DEFAULT (UUID_TO_BIN(UUID()));');
        DB::statement('ALTER TABLE carts MODIFY COLUMN id CHAR(36) DEFAULT (UUID());');
        DB::statement('ALTER TABLE carts MODIFY COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP;');
        DB::statement('ALTER TABLE carts MODIFY COLUMN updated_at DATETIME DEFAULT CURRENT_TIMESTAMP;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
