<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $action = $request->input('action', 'all');
        $query = AuditLog::with('user')->orderByDesc('created_at');

        if ($action !== 'all') {
            $query->where('action', $action);
        }

        $logs = $query->paginate(25)->withQueryString();
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('portal.audit.index', compact('logs', 'actions', 'action'));
    }
}
