<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visual_builder_layouts')) {
            Schema::create('visual_builder_layouts', function (Blueprint $table): void {
                $table->engine = 'InnoDB';
                $table->bigIncrements('layout_id');
                $table->string('theme_code', 120)->default('*');
                $table->string('target_type', 32);
                $table->string('target_code', 120);
                $table->string('title', 180);
                $table->string('slug', 180)->nullable();
                $table->boolean('status')->default(false);
                $table->longText('content_json')->nullable();
                $table->longText('draft_json')->nullable();
                $table->longText('custom_css')->nullable();
                $table->longText('meta_json')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->unique(['theme_code', 'target_type', 'target_code'], 'vb_theme_target_unique');
                $table->index(['target_type', 'slug'], 'vb_type_slug_idx');
            });
        }

        if (!Schema::hasTable('visual_builder_revisions')) {
            Schema::create('visual_builder_revisions', function (Blueprint $table): void {
                $table->engine = 'InnoDB';
                $table->bigIncrements('revision_id');
                $table->unsignedBigInteger('layout_id')->index('vb_rev_layout_idx');
                $table->longText('snapshot_json');
                $table->longText('custom_css')->nullable();
                $table->string('note', 190)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('visual_builder_revisions');
        Schema::dropIfExists('visual_builder_layouts');
    }
};
