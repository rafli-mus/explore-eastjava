<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pesan dari form kontak: pertanyaan umum, trip custom, atau kerja sama.
 */
class Message extends Model
{
    public const SUBJECTS = [
        'umum' => 'Pertanyaan umum',
        'custom' => 'Trip custom / rombongan',
        'kerjasama' => 'Kerja sama',
    ];

    protected $fillable = ['name', 'phone', 'email', 'subject', 'body', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    public function subjectLabel(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }
}
