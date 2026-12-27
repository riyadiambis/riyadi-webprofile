<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel dan kolom untuk tampilan "malam ke pagi": layanan, pengalaman,
 * sertifikat, dan cerita galeri, ditambah kolom yang selama ini hanya
 * tertulis langsung di halaman statis. Lihat docs/PRD.md bagian 6.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('ringkasan');
            $table->longText('isi')->nullable();
            $table->string('alat')->nullable();
            $table->string('harga')->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('tampil')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('peran');
            $table->string('keterangan');
            $table->boolean('tampil')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('penerbit');
            $table->date('terbit_pada')->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->string('tautan_cek')->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('tampil')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('label');
            $table->text('isi')->nullable();
            $table->string('sampul')->nullable();
            $table->unsignedTinyInteger('fokus')->default(50);
            $table->boolean('utama')->default(false);
            $table->boolean('tampil')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        Schema::table('photos', function (Blueprint $table) {
            $table->foreignId('story_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('tampil')->default(true);
            $table->unsignedInteger('lebar')->nullable();
            $table->unsignedInteger('tinggi')->nullable();
            $table->index(['story_id', 'urutan']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tautan')->nullable();
            $table->string('label_tombol')->nullable();
            $table->string('alat')->nullable();
            $table->string('kategori')->default('karya');
            $table->string('bentuk')->default('layar');
            $table->string('warna')->default('lavender');
            $table->boolean('tampil')->default(true);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('topik')->nullable();
            $table->index(['status', 'terbit_pada']);
        });

        Schema::table('profiles', function (Blueprint $table) {
            $table->string('whatsapp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', fn (Blueprint $table) => $table->dropColumn('whatsapp'));

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'terbit_pada']);
            $table->dropColumn('topik');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('service_id');
            $table->dropColumn(['tautan', 'label_tombol', 'alat', 'kategori', 'bentuk', 'warna', 'tampil']);
        });

        Schema::table('photos', function (Blueprint $table) {
            $table->dropIndex(['story_id', 'urutan']);
            $table->dropConstrainedForeignId('story_id');
            $table->dropColumn(['tampil', 'lebar', 'tinggi']);
        });

        Schema::dropIfExists('stories');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('services');
    }
};
