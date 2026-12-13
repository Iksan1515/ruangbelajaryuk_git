<?php
// [FILE BARU] app/Models/Material.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    public const CLASS_LEVELS = [
        'VI' => 'Kelas VI',
        'VII' => 'Kelas VII',
        'IX' => 'Kelas IX',
    ];

    protected $fillable = [
        'subject_id',
        'category_id',
        'user_id',
        'title',
        'description',
        'class_level',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'status',
        'view_count',
        'download_count',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'view_count' => 'integer',
        'download_count' => 'integer',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MaterialLog::class);
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}