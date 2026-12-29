<?php

namespace App\Models;

use Database\Factories\ReligiousEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'speaker',
    'category',
    'event_date',
    'start_time',
    'location',
    'description',
    'status',
])]
class ReligiousEvent extends Model
{
    /** @use HasFactory<ReligiousEventFactory> */
    use HasFactory;

    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    public const CATEGORIES = [
        'Kajian Rutin',
        'Seminar',
        'Peringatan Hari Besar',
        'Tabligh Akbar',
        'Kuliah Umum',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    /**
     * Label status berbahasa Indonesia untuk ditampilkan pada antarmuka.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UPCOMING => 'Mendatang',
            self::STATUS_ONGOING => 'Berlangsung',
            self::STATUS_COMPLETED => 'Selesai',
            default => ucfirst((string) $this->status),
        };
    }

    /**
     * Format tanggal pelaksanaan dalam Bahasa Indonesia (contoh: 04 Januari 2027).
     */
    public function formattedDate(): string
    {
        return $this->event_date?->locale('id')->translatedFormat('d F Y') ?? '-';
    }

    /**
     * Format tanggal singkat dalam Bahasa Indonesia (contoh: 04 Jan 2027).
     */
    public function shortDate(): string
    {
        return $this->event_date?->locale('id')->translatedFormat('d M Y') ?? '-';
    }

    /**
     * Format tanggal lengkap dengan nama hari (contoh: Senin, 04 Januari 2027).
     */
    public function formattedFullDate(): string
    {
        return $this->event_date?->locale('id')->translatedFormat('l, d F Y') ?? '-';
    }

    /**
     * Format jam mulai tanpa detik (contoh: 09.00 WIB).
     */
    public function formattedTime(): string
    {
        if (! $this->start_time) {
            return '-';
        }

        return str_replace(':', '.', substr($this->start_time, 0, 5)).' WIB';
    }

    /**
     * Nilai jam untuk input HTML type="time" (HH:MM).
     */
    public function timeInputValue(): string
    {
        return $this->start_time ? substr($this->start_time, 0, 5) : '';
    }

    /**
     * Penanda apakah lokasi kegiatan dilaksanakan secara daring.
     */
    public function isOnline(): bool
    {
        $location = strtolower((string) $this->location);

        return str_contains($location, 'online')
            || str_contains($location, 'zoom')
            || str_contains($location, 'youtube')
            || str_contains($location, 'daring');
    }

    /**
     * Scope filter pencarian, kategori, status, dan tanggal.
     */
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['q'] ?? null, function ($q, $keyword) {
                $pattern = '%'.mb_strtolower(trim($keyword)).'%';
                $q->where(function ($sub) use ($pattern) {
                    // Gunakan LOWER(...) agar pencarian tetap case-insensitive di MySQL, PostgreSQL, dan SQLite.
                    $sub->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(speaker) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(location) LIKE ?', [$pattern]);
                });
            })
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category', $category))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when($filters['date'] ?? null, fn ($q, $date) => $q->whereDate('event_date', $date));
    }
}
