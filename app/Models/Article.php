<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Artikel / tips wisata yang ditulis admin.
 */
class Article extends Model
{
    protected $fillable = ['user_id', 'destination_id', 'title', 'slug', 'excerpt', 'body', 'cover', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    // Hanya artikel yang sudah terbit (tanggal terbit sudah lewat).
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Sampul pengganti sementara dari beranda agar foto tidak kembar (false = pakai sampul gradasi). */
    public string|false|null $coverOverride = null;

    public function coverUrl(): ?string
    {
        if ($this->coverOverride !== null) {
            return $this->coverOverride ?: null;
        }

        return $this->cover ? Storage::url($this->cover) : null; // tanpa sampul sendiri: gradasi
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->body)) / 200));
    }
}
