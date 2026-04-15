// database/migrations/2024_01_01_000001_create_portfolios_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel about me
        Schema::create('about', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('bio');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('deskripsi');
            $table->timestamps();
        });

        // Tabel skills
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skill');
            $table->integer('persentase')->nullable();
            $table->timestamps();
        });

        // Tabel experiences
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('posisi');
            $table->string('tempat');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('masih_berjalan')->default(false);
            $table->text('deskripsi');
            $table->timestamps();
        });

        // Tabel contacts
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('pesan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('about');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('contacts');
    }
};