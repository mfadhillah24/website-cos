<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ActivityLogger
{
    protected static bool $disabled = false;

    /**
     * Keys that must NEVER be stored in activity logs.
     */
    protected const FORBIDDEN_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
        'password_hash',
        'remember_token',
        'token',
        'access_token',
        'refresh_token',
        'api_key',
        'secret',
        'secret_key',
        'otp',
        'otp_code',
        'cookie',
        'session',
        'session_id',
        '_token',
        'credit_card',
        'cvv',
    ];

    /**
     * Ignored attributes during Eloquent UPDATE diffing.
     */
    protected const IGNORED_DIFF_KEYS = [
        'updated_at',
        'created_at',
        'remember_token',
        'email_verified_at',
        'password',
    ];

    /**
     * Map model classes to Indonesian module names and entity labels.
     */
    protected const MODEL_MAP = [
        \App\Models\User::class                 => ['module' => 'Hak Akses', 'label' => 'akun pengguna'],
        \App\Models\Member::class               => ['module' => 'Anggota', 'label' => 'data anggota'],
        \App\Models\MemberStatus::class         => ['module' => 'Anggota', 'label' => 'status anggota'],
        \App\Models\MemberStatusHistory::class  => ['module' => 'Anggota', 'label' => 'riwayat status anggota'],
        \App\Models\Management::class           => ['module' => 'Kepengurusan', 'label' => 'data kepengurusan'],
        \App\Models\Period::class               => ['module' => 'Kepengurusan', 'label' => 'periode kepengurusan'],
        \App\Models\Position::class             => ['module' => 'Kepengurusan', 'label' => 'jabatan'],
        \App\Models\Division::class             => ['module' => 'Kepengurusan', 'label' => 'divisi'],
        \App\Models\DivisionMember::class       => ['module' => 'Anggota', 'label' => 'anggota divisi'],
        \App\Models\Program::class              => ['module' => 'Kegiatan', 'label' => 'program kerja'],
        \App\Models\Achievement::class          => ['module' => 'Kegiatan', 'label' => 'prestasi'],
        \App\Models\Finance::class              => ['module' => 'Keuangan', 'label' => 'transaksi keuangan'],
        \App\Models\FinanceCategory::class      => ['module' => 'Keuangan', 'label' => 'kategori keuangan'],
        \App\Models\Rab::class                  => ['module' => 'RAB', 'label' => 'RAB'],
        \App\Models\RabItem::class              => ['module' => 'RAB', 'label' => 'item anggaran RAB'],
        \App\Models\Activity::class             => ['module' => 'Kegiatan', 'label' => 'kegiatan'],
        \App\Models\ActivityPhoto::class        => ['module' => 'Kegiatan', 'label' => 'dokumentasi kegiatan'],
        \App\Models\GalleryPhoto::class         => ['module' => 'Berita & Dokumentasi', 'label' => 'foto galeri'],
        \App\Models\Letter::class               => ['module' => 'Surat & Notulen', 'label' => 'surat'],
        \App\Models\Disposition::class          => ['module' => 'Surat & Notulen', 'label' => 'disposisi surat'],
        \App\Models\LetterTemplate::class       => ['module' => 'Surat & Notulen', 'label' => 'template surat'],
        \App\Models\Agenda::class               => ['module' => 'Surat & Notulen', 'label' => 'agenda'],
        \App\Models\Meeting::class              => ['module' => 'Surat & Notulen', 'label' => 'rapat'],
        \App\Models\MeetingMinute::class        => ['module' => 'Surat & Notulen', 'label' => 'notulen rapat'],
        \App\Models\Archive::class              => ['module' => 'Surat & Notulen', 'label' => 'arsip dokumen'],
        \App\Models\Article::class              => ['module' => 'Berita & Dokumentasi', 'label' => 'berita/artikel'],
        \App\Models\ArticleCategory::class      => ['module' => 'Berita & Dokumentasi', 'label' => 'kategori berita'],
        \App\Models\ArticleImage::class         => ['module' => 'Berita & Dokumentasi', 'label' => 'gambar berita'],
        \App\Models\Announcement::class         => ['module' => 'Berita & Dokumentasi', 'label' => 'pengumuman'],
        \App\Models\Project::class              => ['module' => 'Proyek', 'label' => 'proyek showcase'],
        \App\Models\ProjectImage::class         => ['module' => 'Proyek', 'label' => 'gambar proyek'],
        \App\Models\Registration::class         => ['module' => 'Pendaftaran', 'label' => 'pendaftaran anggota'],
        \App\Models\DivisionReport::class       => ['module' => 'Laporan', 'label' => 'laporan divisi'],
        \App\Models\ReportReview::class         => ['module' => 'Laporan', 'label' => 'review laporan'],
        \App\Models\ReportPhoto::class          => ['module' => 'Laporan', 'label' => 'foto laporan'],
        \App\Models\Setting::class              => ['module' => 'Sistem', 'label' => 'pengaturan sistem'],
        \App\Models\Contact::class              => ['module' => 'Sistem', 'label' => 'pesan masuk'],
    ];

    /**
     * Human-readable attribute labels for automatic descriptions.
     */
    protected const ATTRIBUTE_LABELS = [
        'name'             => 'nama',
        'title'            => 'judul',
        'email'            => 'email',
        'phone'            => 'nomor telepon',
        'nim'              => 'NIM',
        'nta'              => 'NTA',
        'angkatan'         => 'angkatan',
        'status'           => 'status',
        'status_id'        => 'status keanggotaan',
        'is_active'        => 'status aktif',
        'is_published'     => 'status publikasi',
        'amount'           => 'nominal',
        'type'             => 'jenis',
        'category_id'      => 'kategori',
        'description'      => 'deskripsi',
        'date'             => 'tanggal',
        'position_id'      => 'jabatan',
        'period_id'        => 'periode',
        'division_id'      => 'divisi',
        'role'             => 'role',
        'permissions'      => 'hak akses',
        'notes'            => 'catatan',
        'subject'          => 'perihal',
        'letter_number'    => 'nomor surat',
        'quantity'         => 'jumlah',
        'unit_price'       => 'harga satuan',
        'subtotal'         => 'subtotal',
    ];

    public static function disable(): void
    {
        self::$disabled = true;
    }

    public static function enable(): void
    {
        self::$disabled = false;
    }

    public static function isDisabled(): bool
    {
        return self::$disabled;
    }

    /**
     * Execute a callback without triggering automatic audit logging.
     */
    public static function withoutLogging(callable $callback): mixed
    {
        $previous = self::$disabled;
        self::$disabled = true;
        try {
            return $callback();
        } finally {
            self::$disabled = $previous;
        }
    }

    /**
     * Main centralized logging method.
     */
    public static function log(
        string $action,
        string $module,
        string $description,
        array $options = []
    ): ?ActivityLog {
        if (self::$disabled && empty($options['force'])) {
            return null;
        }

        try {
            $request = request();
            $user = array_key_exists('user', $options) ? $options['user'] : Auth::user();

            $username = $options['username']
                ?? ($user ? $user->name : null)
                ?? 'Sistem / Anonim';

            $userRole = $options['user_role']
                ?? ($user && method_exists($user, 'getRoleNames')
                    ? ($user->getRoleNames()->implode(', ') ?: 'User')
                    : null);

            $userAgent = $options['user_agent'] ?? $request?->userAgent();
            $parsedUa = self::parseUserAgent($userAgent);

            $rawSessionId = null;
            if (!empty($options['session_id'])) {
                $sessionId = $options['session_id'];
            } else {
                try {
                    $rawSessionId = $request && $request->hasSession() ? $request->session()->getId() : null;
                } catch (Throwable) {
                    $rawSessionId = null;
                }
                $sessionId = self::hashSessionId($rawSessionId);
            }

            $oldValues = isset($options['old_values']) ? self::sanitizeData($options['old_values']) : null;
            $newValues = isset($options['new_values']) ? self::sanitizeData($options['new_values']) : null;

            $createdAt = now('Asia/Makassar');
            $previousHash = ActivityLog::query()->orderByDesc('id')->value('hash');

            $payload = [
                'user_id'        => $user?->id ?? ($options['user_id'] ?? null),
                'username'       => Str::limit((string) $username, 150, ''),
                'user_role'      => $userRole ? Str::limit((string) $userRole, 150, '') : null,
                'action'         => strtoupper($action),
                'module'         => $module,
                'description'    => $description,
                'subject_type'   => $options['subject_type'] ?? null,
                'subject_id'     => isset($options['subject_id']) ? (string) $options['subject_id'] : null,
                'old_values'     => $oldValues,
                'new_values'     => $newValues,
                'ip_address'     => $options['ip_address'] ?? $request?->ip(),
                'user_agent'     => $userAgent,
                'browser'        => $parsedUa['browser'],
                'os'             => $parsedUa['os'],
                'request_method' => $options['request_method'] ?? $request?->method(),
                'request_url'    => $options['request_url'] ?? $request?->fullUrl(),
                'status'         => $options['status'] ?? 'Success',
                'session_id'     => $sessionId,
                'request_id'     => $options['request_id'] ?? self::getRequestId(),
                'previous_hash'  => $previousHash,
                'created_at'     => $createdAt,
            ];

            $payload['hash'] = ActivityLog::computeHash($payload, $previousHash);

            return ActivityLog::create($payload);
        } catch (Throwable $e) {
            Log::error('AUDIT_LOG_FAILURE: Gagal mencatat activity log.', [
                'action'      => $action,
                'module'      => $module,
                'description' => $description,
                'error'       => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Log Eloquent model CREATE, UPDATE, DELETE, RESTORE, FORCE_DELETE.
     */
    public static function logModelChange(
        string $action,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $customDescription = null
    ): ?ActivityLog {
        $class = get_class($model);
        $meta = self::MODEL_MAP[$class] ?? [
            'module' => class_basename($model),
            'label'  => strtolower(Str::snake(class_basename($model), ' ')),
        ];

        $module = $meta['module'];
        $entityLabel = $meta['label'];
        $actor = Auth::user()?->name ?? 'Sistem';
        $subjectName = self::resolveSubjectName($model);

        if ($action === 'UPDATE') {
            $oldFiltered = [];
            $newFiltered = [];

            $allKeys = array_unique(array_merge(array_keys($oldValues ?? []), array_keys($newValues ?? [])));
            foreach ($allKeys as $key) {
                if (in_array($key, self::IGNORED_DIFF_KEYS, true)) {
                    continue;
                }

                $oldVal = $oldValues[$key] ?? null;
                $newVal = $newValues[$key] ?? null;

                if ($oldVal !== $newVal) {
                    $oldFiltered[$key] = $oldVal;
                    $newFiltered[$key] = $newVal;
                }
            }

            if (empty($oldFiltered) && empty($newFiltered)) {
                return null;
            }

            $oldValues = $oldFiltered;
            $newValues = $newFiltered;

            // Detect status change specifically
            if (count($newFiltered) === 1 && (isset($newFiltered['status']) || isset($newFiltered['status_id']) || isset($newFiltered['is_active']))) {
                $action = 'STATUS_CHANGE';
            }

            // Detect article publish/unpublish
            if ($model instanceof \App\Models\Article && isset($newFiltered['is_published'])) {
                $action = $newFiltered['is_published'] ? 'PUBLISH' : 'UNPUBLISH';
            }

            $description = $customDescription ?? self::buildUpdateDescription($actor, $entityLabel, $subjectName, $oldValues, $newValues);
        } elseif ($action === 'CREATE') {
            $description = $customDescription ?? "{$actor} menambahkan {$entityLabel}" . ($subjectName ? " ({$subjectName})" : '') . '.';
        } elseif ($action === 'DELETE') {
            $description = $customDescription ?? "{$actor} menghapus {$entityLabel}" . ($subjectName ? " ({$subjectName})" : '') . '.';
        } elseif ($action === 'RESTORE') {
            $description = $customDescription ?? "{$actor} memulihkan {$entityLabel}" . ($subjectName ? " ({$subjectName})" : '') . '.';
        } elseif ($action === 'FORCE_DELETE') {
            $description = $customDescription ?? "{$actor} menghapus permanen {$entityLabel}" . ($subjectName ? " ({$subjectName})" : '') . '.';
        } else {
            $description = $customDescription ?? "{$actor} melakukan {$action} pada {$entityLabel}" . ($subjectName ? " ({$subjectName})" : '') . '.';
        }

        return self::log($action, $module, $description, [
            'subject_type' => $class,
            'subject_id'   => $model->getKey(),
            'old_values'   => $oldValues,
            'new_values'   => $newValues,
        ]);
    }

    public static function logAuth(
        string $action,
        string $description,
        ?User $user = null,
        string $status = 'Success',
        array $extra = []
    ): ?ActivityLog {
        return self::log($action, 'Autentikasi', $description, array_merge([
            'user'         => $user,
            'subject_type' => $user ? User::class : null,
            'subject_id'   => $user?->id,
            'status'       => $status,
        ], $extra));
    }

    public static function logExport(
        string $module,
        string $format,
        string $description,
        array $filters = []
    ): ?ActivityLog {
        return self::log('EXPORT', $module, $description, [
            'new_values' => [
                'format'  => strtoupper($format),
                'filters' => $filters,
            ],
        ]);
    }

    public static function logAccessDenied(string $description, string $module = 'Sistem'): ?ActivityLog
    {
        return self::log('UNAUTHORIZED_ACCESS', $module, $description, [
            'status' => 'Failed',
        ]);
    }

    public static function hashSessionId(?string $sessionId): ?string
    {
        if (!$sessionId) {
            return null;
        }

        return hash('sha256', $sessionId . '|' . config('app.key'));
    }

    public static function getRequestId(): string
    {
        if (app()->bound('audit.request_id')) {
            return app('audit.request_id');
        }

        $id = (string) Str::uuid();
        app()->instance('audit.request_id', $id);

        return $id;
    }

    /**
     * Sanitize arrays recursively: strip forbidden secrets and truncate huge strings.
     */
    public static function sanitizeData(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }

        $clean = [];
        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string) $key);

            $isForbidden = false;
            foreach (self::FORBIDDEN_KEYS as $forbidden) {
                if ($lowerKey === $forbidden || str_contains($lowerKey, 'password') || str_contains($lowerKey, 'secret') || str_contains($lowerKey, 'token')) {
                    $isForbidden = true;
                    break;
                }
            }

            if ($isForbidden) {
                $clean[$key] = '[REDACTED]';
                continue;
            }

            if (is_array($value)) {
                $clean[$key] = self::sanitizeData($value);
            } elseif (is_string($value) && mb_strlen($value) > 1000) {
                $clean[$key] = mb_substr($value, 0, 1000) . '... [truncated]';
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }

    public static function parseUserAgent(?string $ua): array
    {
        if (!$ua) {
            return ['browser' => 'Tidak diketahui', 'os' => 'Tidak diketahui'];
        }

        $browser = 'Lainnya';
        if (str_contains($ua, 'Edg/')) {
            $browser = 'Microsoft Edge';
        } elseif (str_contains($ua, 'OPR/') || str_contains($ua, 'Opera')) {
            $browser = 'Opera';
        } elseif (str_contains($ua, 'Chrome/') && !str_contains($ua, 'Chromium')) {
            $browser = 'Google Chrome';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Mozilla Firefox';
        } elseif (str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome')) {
            $browser = 'Safari';
        } elseif (str_contains($ua, 'Postman')) {
            $browser = 'Postman';
        } elseif (str_contains($ua, 'curl')) {
            $browser = 'cURL';
        }

        $os = 'Lainnya';
        if (str_contains($ua, 'Windows NT 10.0') || str_contains($ua, 'Windows NT 11.0')) {
            $os = 'Windows 10/11';
        } elseif (str_contains($ua, 'Windows')) {
            $os = 'Windows';
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android';
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($ua, 'Mac OS X') || str_contains($ua, 'Macintosh')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        return ['browser' => $browser, 'os' => $os];
    }

    protected static function resolveSubjectName(Model $model): ?string
    {
        foreach (['name', 'title', 'subject', 'letter_number', 'email', 'key'] as $attr) {
            if (!empty($model->{$attr})) {
                return Str::limit((string) $model->{$attr}, 80);
            }
        }

        return $model->getKey() ? '#' . $model->getKey() : null;
    }

    protected static function buildUpdateDescription(
        string $actor,
        string $entityLabel,
        ?string $subjectName,
        array $oldValues,
        array $newValues
    ): string {
        $keys = array_keys($newValues);
        $target = $subjectName ? "{$entityLabel} ({$subjectName})" : $entityLabel;

        if (count($keys) === 1) {
            $key = $keys[0];
            $attrLabel = self::ATTRIBUTE_LABELS[$key] ?? str_replace('_', ' ', $key);
            $oldStr = self::formatScalar($oldValues[$key] ?? null);
            $newStr = self::formatScalar($newValues[$key] ?? null);

            return "{$actor} mengubah {$attrLabel} {$target} dari {$oldStr} menjadi {$newStr}.";
        }

        $labels = array_map(
            fn ($k) => self::ATTRIBUTE_LABELS[$k] ?? str_replace('_', ' ', $k),
            array_slice($keys, 0, 5)
        );
        $suffix = count($keys) > 5 ? ', dan lainnya' : '';

        return "{$actor} mengubah " . count($keys) . " atribut pada {$target} (" . implode(', ', $labels) . "{$suffix}).";
    }

    protected static function formatScalar(mixed $val): string
    {
        if ($val === null || $val === '') {
            return 'kosong';
        }
        if (is_bool($val)) {
            return $val ? 'Ya' : 'Tidak';
        }
        if (is_array($val)) {
            return '[data]';
        }

        return Str::limit((string) $val, 60);
    }
}
