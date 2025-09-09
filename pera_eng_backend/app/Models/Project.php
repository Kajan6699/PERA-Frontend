<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'img',
        'blurb',
        'description',
        'owner',
        'address',
        'price',
        'contract_value',
        'status',
        'images',
    ];

    protected $casts = [
        'images'     => 'array',   // stored as JSON in DB, returned as array
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Computed fields returned with the model JSON
    protected $appends = ['cover', 'img_url', 'images_urls'];

    public const STATUS_ONGOING  = 'ongoing';
    public const STATUS_FINISHED = 'finished';

    /* -----------------------------
     |           Mutators
     * ----------------------------- */

    /** Normalize status on write (maps "completed" -> "finished"). */
    public function setStatusAttribute($value): void
    {
        $v = strtolower((string) $value);
        if ($v === 'completed') {
            $v = self::STATUS_FINISHED;
        }
        $this->attributes['status'] = $v;
    }

    /**
     * Accept array / JSON string / comma-separated list for images,
     * and persist as a PHP array (cast will JSON-encode).
     */
    public function setImagesAttribute($value): void
    {
        $arr = [];

        if (is_array($value)) {
            $arr = $value;
        } elseif (is_string($value)) {
            // Try JSON first
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $arr = $decoded;
            } else {
                // Fallback: comma-separated
                $arr = array_map('trim', explode(',', $value));
            }
        }

        // Clean + de-dup
        $arr = array_values(array_unique(array_filter($arr, fn ($v) => $v !== null && $v !== '')));
        $this->attributes['images'] = json_encode($arr); // let cast read back as array
    }

    /* -----------------------------
     |           Accessors
     * ----------------------------- */

    /** Absolute URL for cover image (alias for img). */
    public function getCoverAttribute(): ?string
    {
        return $this->absoluteUrl($this->img);
    }

    /** Also provide img_url explicitly. */
    public function getImgUrlAttribute(): ?string
    {
        return $this->absoluteUrl($this->img);
    }

    /** Absolute URLs for images[] */
    public function getImagesUrlsAttribute(): array
    {
        $imgs = $this->images ?? [];
        if (!is_array($imgs)) {
            // Back-compat if DB contains a raw string
            $decoded = json_decode((string) $imgs, true);
            $imgs = is_array($decoded) ? $decoded : [];
        }
        return array_values(array_filter(array_map(fn ($p) => $this->absoluteUrl($p), $imgs)));
    }

    /* -----------------------------
     |           Scopes
     * ----------------------------- */

    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        if (!$status) return $q;
        $s = strtolower($status);
        if ($s === 'completed') $s = self::STATUS_FINISHED;
        return $q->where('status', $s);
    }

    public function scopeFinished(Builder $q): Builder
    {
        return $q->where('status', self::STATUS_FINISHED);
    }

    public function scopeOngoing(Builder $q): Builder
    {
        return $q->where('status', self::STATUS_ONGOING);
    }

    public function scopeRecent(Builder $q, string $column = 'updated_at', string $dir = 'desc'): Builder
    {
        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';
        return $q->orderBy($column, $dir);
    }

    /* -----------------------------
     |          Helpers
     * ----------------------------- */

    protected function absoluteUrl(?string $path): ?string
    {
        if (!$path) return null;

        // Already absolute
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // Common stored-path patterns -> convert using Storage::url
        if (Str::startsWith($path, ['public/', 'projects/', 'uploads/', 'images/', 'storage/'])) {
            // If it already looks like "/storage/..." just prefix app.url
            if (Str::startsWith($path, ['storage/', '/storage/'])) {
                $prefix = rtrim(config('app.url'), '/');
                return $prefix . '/' . ltrim($path, '/');
            }
            return Storage::url($path);
        }

        // Leading slash: prefix app.url
        if (Str::startsWith($path, ['/'])) {
            return rtrim(config('app.url'), '/') . $path;
        }

        // Default: prefix app.url
        return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
    }
}
