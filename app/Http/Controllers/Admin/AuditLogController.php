<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display a listing of system audit trails.
     * Strictly restricted to platform administrators.
     */
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403, 'Administrator privilege required.');

        $query = AuditLog::with('user');

        // Filter by Actor (user_id)
        if ($actorId = $request->input('user_id')) {
            $query->where('user_id', $actorId);
        }

        // Filter by Action (supports both exact action names and quick-filter tokens like created, updated, status_updated, exception_logged)
        if ($action = $request->input('action')) {
            $normalizedAction = strtolower(trim($action));
            $query->where(function ($q) use ($action, $normalizedAction) {
                $q->where('action', $action)
                    ->orWhere('action', 'like', '%'.strtoupper($action).'%');

                if ($normalizedAction === 'status_updated') {
                    $q->orWhere('action', 'like', '%STATUS%')
                        ->orWhere('action', 'like', '%TRACKING%');
                } elseif ($normalizedAction === 'exception_logged') {
                    $q->orWhere('action', 'like', '%EXCEPTION%');
                } elseif ($normalizedAction === 'setting_updated') {
                    $q->orWhere('action', 'like', '%SETTING%')
                        ->orWhere('action', 'like', '%THRESHOLD%');
                }
            });
        }

        // Filter by Entity Type (matches both short class basename e.g. 'Shipment' and FQCN 'App\Models\Shipment')
        if ($entityType = $request->input('entity_type')) {
            $baseEntity = class_basename($entityType);
            $query->where(function ($q) use ($entityType, $baseEntity) {
                $q->where('entity_type', $entityType)
                    ->orWhere('entity_type', $baseEntity)
                    ->orWhere('entity_type', 'App\\Models\\'.$baseEntity);
            });
        }

        // Filter by Date Range
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $auditLogs = $query->latest('created_at')->paginate(20)->withQueryString();

        $actors = User::whereHas('auditLogs')->orderBy('name')->get();
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $entityTypes = AuditLog::select('entity_type')->distinct()->orderBy('entity_type')->pluck('entity_type');

        return view('admin.audit-logs.index', compact('auditLogs', 'actors', 'actions', 'entityTypes'));
    }
}
