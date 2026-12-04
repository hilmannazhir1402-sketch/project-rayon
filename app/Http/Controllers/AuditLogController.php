<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\KasAuditLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Tampilkan log audit kas yang dibuat trigger dan log aktivitas transaksi.
     */
    public function __invoke(Request $request): View
    {
        $kasAuditLogs = KasAuditLog::query()
            ->with('rayon:id,nama_rayon')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'audit_page')
            ->withQueryString();

        $activityLogs = ActivityLog::query()
            ->with('user:id,username,role')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'activity_page')
            ->withQueryString();

        return view('audit_logs.index', [
            'kasAuditLogs' => $kasAuditLogs,
            'activityLogs' => $activityLogs,
        ]);
    }
}
