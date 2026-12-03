<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->dateTime('batas_revisi')->nullable();
            $table->text('catatan_pembimbing')->nullable();
        });

        Schema::table('revisi_ta', function (Blueprint $table) {
            $table->string('file_revisi')->nullable()->change();
            $table->string('status_ketua', 20)->default('pending')->change();
            $table->string('status_penguji', 20)->default('pending')->change();
            $table->string('status_pembimbing', 20)->default('pending')->change();
            $table->string('file_revisi_penguji')->nullable();
            $table->string('file_revisi_ketua')->nullable();
            $table->string('file_revisi_pembimbing')->nullable();
            $table->text('catatan_pembimbing')->nullable();
        });

        DB::table('revisi_ta')->where('status_ketua', 'reject')->update(['status_ketua' => 'revisi']);
        DB::table('revisi_ta')->where('status_penguji', 'reject')->update(['status_penguji' => 'revisi']);
        DB::table('revisi_ta')->where('status_pembimbing', 'approved')->update(['status_pembimbing' => 'acc']);
    }

    public function down(): void
    {
        DB::table('revisi_ta')
            ->whereNull('file_revisi')
            ->update([
                'file_revisi' => DB::raw('COALESCE(file_revisi_penguji, file_revisi_ketua, file_revisi_pembimbing)'),
            ]);
        DB::table('revisi_ta')->where('status_ketua', 'revisi')->update(['status_ketua' => 'reject']);
        DB::table('revisi_ta')->where('status_penguji', 'revisi')->update(['status_penguji' => 'reject']);
        DB::table('revisi_ta')->where('status_pembimbing', 'acc')->update(['status_pembimbing' => 'approved']);
        DB::table('revisi_ta')->where('status_pembimbing', 'revisi')->update(['status_pembimbing' => 'pending']);

        Schema::table('revisi_ta', function (Blueprint $table) {
            $table->dropColumn([
                'file_revisi_penguji',
                'file_revisi_ketua',
                'file_revisi_pembimbing',
                'catatan_pembimbing',
            ]);
            $table->string('file_revisi')->nullable(false)->change();
            $table->enum('status_ketua', ['pending', 'acc', 'reject'])->default('pending')->change();
            $table->enum('status_penguji', ['pending', 'acc', 'reject'])->default('pending')->change();
            $table->enum('status_pembimbing', ['pending', 'approved'])->default('pending')->change();
        });

        Schema::table('penilaian_sidang', function (Blueprint $table) {
            $table->dropColumn(['batas_revisi', 'catatan_pembimbing']);
        });
    }
};
