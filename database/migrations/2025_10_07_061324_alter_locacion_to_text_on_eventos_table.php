<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('eventos', 'locacion')) {
            DB::statement('ALTER TABLE eventos ALTER COLUMN locacion TYPE text USING locacion::text');
        } else {
            Schema::table('eventos', function (Blueprint $table) {
                $table->text('locacion')->after('lng')->nullable();
            });
        }
    }

    public function down(): void
    {
        // opcional revert: jsonb
        // DB::statement('ALTER TABLE eventos ALTER COLUMN locacion TYPE jsonb USING locacion::jsonb');
    }
};
