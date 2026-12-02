<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisualRevision extends Model
{
    public $timestamps = false;

    protected $table = 'visual_builder_revisions';

    protected $primaryKey = 'revision_id';

    protected $fillable = [
        'layout_id',
        'snapshot_json',
        'custom_css',
        'note',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'snapshot_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function layout(): BelongsTo
    {
        return $this->belongsTo(VisualLayout::class, 'layout_id', 'layout_id');
    }
}
