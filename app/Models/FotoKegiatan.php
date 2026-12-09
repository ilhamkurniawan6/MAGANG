<?php

namespace App\Models;

use App\Services\StorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoKegiatan extends Model
{
    use HasFactory;

    protected $table = 'foto_kegiatan';

    protected $fillable = [
        'judul',
        'keterangan',
        'foto_path',
        'urutan',
        'is_aktif',
        'created_by',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_aktif' => 'boolean',
    ];

    protected $appends = ['foto_url'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto_path) {
            return null;
        }

        if (filter_var($this->foto_path, FILTER_VALIDATE_URL) || str_starts_with($this->foto_path, '/')) {
            return $this->foto_path;
        }

        return app(StorageService::class)->getUrl($this->foto_path);
    }
}
