<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi_akun', function (Blueprint $table) {
            $table->string('email_akun')->nullable()->after('status');
            $table->string('username_akun')->nullable()->after('email_akun');
            $table->text('password_akun')->nullable()->after('username_akun');
            $table->text('catatan_akun')->nullable()->after('password_akun');
            $table->timestamp('akun_dikirim_at')->nullable()->after('catatan_akun');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_akun', function (Blueprint $table) {
            $table->dropColumn([
                'email_akun',
                'username_akun',
                'password_akun',
                'catatan_akun',
                'akun_dikirim_at',
            ]);
        });
    }
};
