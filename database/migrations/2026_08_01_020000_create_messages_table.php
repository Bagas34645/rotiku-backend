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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Pemilik thread (selalu user dengan role pelanggan) — kunci
            // yang dipakai channel realtime `chat.{customerId}`. Satu
            // thread per pelanggan, dibagikan ke semua admin.
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();

            // Penulis pesan sesungguhnya — bisa pelanggan itu sendiri atau
            // salah satu admin yang membalas.
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();

            $table->boolean('is_from_admin')->default(false);
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
