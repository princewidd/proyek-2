<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan_joki', function (Blueprint $table) {
            $table->string('email_akun')->nullable()->change();
            $table->text('password_akun')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('pesanan_joki')->whereNull('email_akun')->update(['email_akun' => '']);
        DB::table('pesanan_joki')->whereNull('password_akun')->update(['password_akun' => Crypt::encryptString('')]);

        Schema::table('pesanan_joki', function (Blueprint $table) {
            $table->string('email_akun')->nullable(false)->change();
            $table->text('password_akun')->nullable(false)->change();
        });
    }
};
