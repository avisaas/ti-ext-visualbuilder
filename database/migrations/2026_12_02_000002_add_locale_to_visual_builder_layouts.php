<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visual_builder_layouts') || Schema::hasColumn('visual_builder_layouts', 'locale')) {
            return;
        }

        Schema::table('visual_builder_layouts', function (Blueprint $table): void {
            $table->string('locale', 16)->default('*')->after('theme_code');
            $table->dropUnique('vb_theme_target_unique');
            $table->unique(['theme_code', 'locale', 'target_type', 'target_code'], 'vb_theme_locale_target_unique');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('visual_builder_layouts') || !Schema::hasColumn('visual_builder_layouts', 'locale')) {
            return;
        }

        Schema::table('visual_builder_layouts', function (Blueprint $table): void {
            $table->dropUnique('vb_theme_locale_target_unique');
            $table->unique(['theme_code', 'target_type', 'target_code'], 'vb_theme_target_unique');
            $table->dropColumn('locale');
        });
    }
};
