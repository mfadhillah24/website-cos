<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'username',
        'user_role',
        'action',
        'module',
        'description',
        'subject_type',
        'subject_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'browser',
        'os',
        'request_method',
        'request_url',
        'status',
        'session_id',
        'request_id',
        'previous_hash',
        'hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Append-only protection: prevent modification or deletion via Eloquent.
     */
    protected static function booted(): void
    {
        static::updating(function () {
            throw new RuntimeException('Audit log bersifat append-only dan tidak dapat diubah.');
        });

        static::deleting(function () {
            throw new RuntimeException('Audit log bersifat append-only dan tidak dapat dihapus.');
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Compute deterministic SHA-256 hash for hash chaining tamper detection.
     */
    public static function computeHash(array $payload, ?string $previousHash): string
    {
        $canonical = json_encode([
            'previous_hash' => $previousHash,
            'user_id'       => $payload['user_id'] ?? null,
            'action'        => $payload['action'] ?? null,
            'module'        => $payload['module'] ?? null,
            'subject_type'  => $payload['subject_type'] ?? null,
            'subject_id'    => isset($payload['subject_id']) ? (string) $payload['subject_id'] : null,
            'old_values'    => $payload['old_values'] ?? null,
            'new_values'    => $payload['new_values'] ?? null,
            'status'        => $payload['status'] ?? 'Success',
            'created_at'    => $payload['created_at'] instanceof \DateTimeInterface
                ? $payload['created_at']->format('Y-m-d H:i:s')
                : ($payload['created_at'] ?? null),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return hash('sha256', (string) $canonical);
    }

    /**
     * Verify whether this log entry's hash matches its stored content.
     */
    public function verifyIntegrity(): bool
    {
        if (!$this->hash) {
            return false;
        }

        $expected = self::computeHash([
            'user_id'      => $this->user_id,
            'action'       => $this->action,
            'module'       => $this->module,
            'subject_type' => $this->subject_type,
            'subject_id'   => $this->subject_id,
            'old_values'   => $this->old_values,
            'new_values'   => $this->new_values,
            'status'       => $this->status,
            'created_at'   => $this->created_at?->timezone('Asia/Makassar'),
        ], $this->previous_hash);

        return hash_equals($expected, $this->hash);
    }

    public function getCreatedAtWitaAttribute(): string
    {
        if (!$this->created_at) {
            return '-';
        }

        return $this->created_at->copy()->timezone('Asia/Makassar')->format('d M Y, H:i:s') . ' WITA';
    }
}
