<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id', 'action', 'module', 'description',
        'ip_address', 'user_agent', 'created_at',
    ];

    public function record(?int $userId, string $action, ?string $module = null, ?string $description = null): void
    {
        $request = service('request');

        $this->insert([
            'user_id'     => $userId,
            'action'      => $action,
            'module'      => $module,
            'description' => $description,
            'ip_address'  => $request->getIPAddress(),
            'user_agent'  => substr((string) $request->getUserAgent(), 0, 255),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    // Jumlah login gagal dari satu IP dalam 15 menit terakhir
    public function failedAttempts(string $ip): int
    {
        return $this->where('action', 'login_failed')
            ->where('ip_address', $ip)
            ->where('created_at >=', date('Y-m-d H:i:s', time() - 900))
            ->countAllResults();
    }
}