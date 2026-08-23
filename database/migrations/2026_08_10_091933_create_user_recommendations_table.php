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
        Schema::create('user_recommendations', function (Blueprint $table) {

            $table->id();

            // User yang menerima rekomendasi
            $table->unsignedBigInteger('user_id');

            // Buku yang direkomendasikan
            $table->unsignedBigInteger('book_id');

            // Nilai predicted rating / score dari sistem rekomendasi
            $table->decimal('score', 10, 6)->nullable();

            // Urutan rekomendasi
            // 1 = rekomendasi tertinggi
            // 10 = rekomendasi terendah
            $table->unsignedInteger('rank');

            // Menandai versi/jumlah rating user saat rekomendasi dibuat
            $table->unsignedInteger('rating_version')->default(0);

            $table->timestamps();


            // Relasi ke users
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');


            // Relasi ke books
            $table->foreign('book_id')
                ->references('id')
                ->on('books')
                ->onDelete('cascade');


            // Satu user tidak boleh mempunyai
            // buku rekomendasi yang sama dua kali
            $table->unique([
                'user_id',
                'book_id'
            ]);


            // Mempercepat pencarian rekomendasi user
            $table->index([
                'user_id',
                'rank'
            ]);


            // Mempercepat pengecekan versi rating
            $table->index([
                'user_id',
                'rating_version'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_recommendations');
    }
};