<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('judul')->after('id');
            $table->string('penulis')->after('judul');
            $table->string('penerbit')->after('penulis');
            $table->year('tahun_terbit')->after('penerbit');
            $table->integer('stok')->after('tahun_terbit');
            $table->string('cover')->nullable()->after('stok');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'judul',
                'penulis',
                'penerbit',
                'tahun_terbit',
                'stok',
                'cover'
            ]);
        });
    }
};
