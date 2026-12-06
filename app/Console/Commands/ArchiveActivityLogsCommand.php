<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ArchiveActivityLogsCommand extends Command
{
    protected $signature = 'audit:archive {--days=180 : Arsipkan log yang lebih tua dari jumlah hari ini}';

    protected $description = 'Pindahkan activity logs lama ke tabel activity_log_archives untuk menjaga performa database.';

    public function handle(): int
    {
        $days = max(30, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $count = ActivityLog::where('created_at', '<', $cutoff)->count();

        if ($count === 0) {
            $this->info("Tidak ada activity log yang lebih tua dari {$days} hari.");
            return self::SUCCESS;
        }

        $archived = 0;

        DB::transaction(function () use ($cutoff, &$archived) {
            ActivityLog::where('created_at', '<', $cutoff)
                ->orderBy('id')
                ->chunk(500, function ($logs) use (&$archived) {
                    $rows = [];
                    $ids = [];

                    foreach ($logs as $log) {
                        $ids[] = $log->id;
                        $rows[] = [
                            'original_id'    => $log->id,
                            'user_id'        => $log->user_id,
                            'username'       => $log->username,
                            'user_role'      => $log->user_role,
                            'action'         => $log->action,
                            'module'         => $log->module,
                            'description'    => $log->description,
                            'subject_type'   => $log->subject_type,
                            'subject_id'     => $log->subject_id,
                            'old_values'     => $log->old_values ? json_encode($log->old_values) : null,
                            'new_values'     => $log->new_values ? json_encode($log->new_values) : null,
                            'ip_address'     => $log->ip_address,
                            'user_agent'     => $log->user_agent,
                            'browser'        => $log->browser,
                            'os'             => $log->os,
                            'request_method' => $log->request_method,
                            'request_url'    => $log->request_url,
                            'status'         => $log->status,
                            'session_id'     => $log->session_id,
                            'request_id'     => $log->request_id,
                            'previous_hash'  => $log->previous_hash,
                            'hash'           => $log->hash,
                            'created_at'     => $log->created_at,
                            'archived_at'    => now(),
                        ];
                    }

                    DB::table('activity_log_archives')->insert($rows);
                    DB::table('activity_logs')->whereIn('id', $ids)->delete();
                    $archived += count($ids);
                });
        });

        $this->info("Berhasil mengarsipkan {$archived} activity log ke activity_log_archives.");

        return self::SUCCESS;
    }
}
