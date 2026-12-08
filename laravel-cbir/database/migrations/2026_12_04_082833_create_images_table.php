
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     * Membuat tabel "images" beserta kolom-kolomnya.
     */
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();                           // Nomor unik otomatis
            $table->string('name');                 // Nama atau judul gambar
            $table->text('description')->nullable(); // Keterangan (boleh kosong)
            $table->string('image_path');            // Lokasi file gambar
            $table->timestamps();                   // created_at dan updated_at
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     * Menghapus tabel "images".
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
