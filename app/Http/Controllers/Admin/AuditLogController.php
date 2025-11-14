<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use League\Csv\Writer;

/**
 * TASK-021: Audit Logs & Activity Feed
 * View and filter system audit logs for accountability
 */
class AuditLogController extends Controller
{
    /**
     * Display audit logs with filtering
     */
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('auditable_type', $request->model_type);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search in old_values and new_values JSON
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('old_values', 'like', "%{$search}%")
                  ->orWhere('new_values', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(50);

        // Get unique users for filter
        $users = User::whereIn('id', AuditLog::distinct()->pluck('user_id'))
            ->get();

        // Get unique model types for filter
        $modelTypes = AuditLog::distinct()->pluck('auditable_type')->filter();

        // Get unique actions for filter
        $actions = AuditLog::distinct()->pluck('action')->filter();

        return view('admin.audit-logs.index', compact('logs', 'users', 'modelTypes', 'actions'));
    }

    /**
     * Show detailed view of a single audit log entry
     */
    public function show(AuditLog $log): View
    {
        $log->load('user');
        
        // Parse old and new values
        $oldValues = $log->old_values ?? [];
        $newValues = $log->new_values ?? [];

        return view('admin.audit-logs.show', compact('log', 'oldValues', 'newValues'));
    }

    /**
     * Export audit logs to CSV
     */
    public function export(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        // Apply same filters as index
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->limit(5000)->get(); // Limit to 5000 for performance

        $csv = Writer::createFromString('');
        
        // Header
        $csv->insertOne([
            'ID',
            'User',
            'Action',
            'Model Type',
            'Model ID',
            'IP Address',
            'Date/Time',
            'Changes'
        ]);

        // Data
        foreach ($logs as $log) {
            $csv->insertOne([
                $log->id,
                $log->user?->name ?? 'N/A',
                $log->action,
                $log->auditable_type ?? 'N/A',
                $log->auditable_id ?? 'N/A',
                $log->ip_address,
                $log->created_at->format('Y-m-d H:i:s'),
                json_encode([
                    'old' => $log->old_values,
                    'new' => $log->new_values,
                ]),
            ]);
        }

        $filename = 'audit_logs_' . now()->format('Y-m-d_His') . '.csv';

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Get recent activity feed (for dashboard widgets)
     */
    public function recentActivity(Request $request)
    {
        $limit = $request->input('limit', 10);

        $logs = AuditLog::with('user')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(function($log) {
                return [
                    'id' => $log->id,
                    'user' => $log->user?->name ?? 'System',
                    'action' => $log->action,
                    'description' => $this->getActionDescription($log),
                    'time' => $log->created_at->diffForHumans(),
                    'timestamp' => $log->created_at->toIso8601String(),
                ];
            });

        return response()->json($logs);
    }

    /**
     * Get action description in human-readable format
     */
    private function getActionDescription(AuditLog $log): string
    {
        $action = $log->action;
        $modelType = class_basename($log->auditable_type ?? '');
        
        return match($action) {
            'created' => "Created {$modelType} #{$log->auditable_id}",
            'updated' => "Updated {$modelType} #{$log->auditable_id}",
            'deleted' => "Deleted {$modelType} #{$log->auditable_id}",
            'force_add' => "Force added student to course",
            'force_drop' => "Force dropped student from course",
            'grade_updated' => "Updated grades",
            'grades_locked' => "Locked grades for course section",
            'grades_unlocked' => "Unlocked grades for course section",
            'profile_updated' => "Updated profile",
            'photo_uploaded' => "Uploaded photo",
            'id_document_uploaded' => "Uploaded ID document",
            default => ucfirst(str_replace('_', ' ', $action)),
        };
    }
}

