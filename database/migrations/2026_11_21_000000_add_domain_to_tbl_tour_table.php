<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function shouldRun(): bool
    {
        return ! Schema::hasColumn('tbl_tour', 'domain');
    }

    public function up(): void
    {
        // Tour cũ chưa có miền cần được phân loại thủ công.
        $hasExistingTours = DB::table('tbl_tour')->exists();

        Schema::table('tbl_tour', function (Blueprint $table) use ($hasExistingTours) {
            $table->enum('domain', ['b', 't', 'n'])->nullable($hasExistingTours);
        });
    }

    public function down(): void
    {
        Schema::table('tbl_tour', function (Blueprint $table) {
            $table->dropColumn('domain');
        });
    }
};
