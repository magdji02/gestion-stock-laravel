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
        Schema::table('settings', function (Blueprint $table) {
            // Vérifier si les colonnes n'existent pas déjà avant de les ajouter
            if (!Schema::hasColumn('settings', 'key')) {
                $table->string('key')->unique();
            }
            if (!Schema::hasColumn('settings', 'value')) {
                $table->json('value')->nullable();
            }
            if (!Schema::hasColumn('settings', 'type')) {
                $table->string('type')->default('string');
            }
            if (!Schema::hasColumn('settings', 'group')) {
                $table->string('group')->default('general');
            }
            if (!Schema::hasColumn('settings', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['key', 'value', 'type', 'group', 'description']);
        });
    }
};
