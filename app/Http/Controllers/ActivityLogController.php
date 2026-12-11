<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PaginatesTables;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    use PaginatesTables;

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $actionFilter = $request->input('action');
        $sort = in_array($request->input('sort'), ['id', 'user', 'action', 'created_at'], true)
            ? $request->input('sort')
            : 'created_at';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';
        if (! $request->filled('direction') && $sort === 'created_at') {
            $direction = 'desc';
        }

        $query = ActivityLog::query()->with('user');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('action', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($actionFilter) {
            $query->where('action', $actionFilter);
        }

        $sortColumns = [
            'id' => 'activity_logs.id',
            'user' => User::withTrashed()->select('name')->whereColumn('users.id', 'activity_logs.user_id'),
            'action' => 'activity_logs.action',
            'created_at' => 'activity_logs.created_at',
        ];

        $query->orderBy($sortColumns[$sort], $direction);
        if ($sort !== 'id') {
            $query->orderByDesc('activity_logs.id');
        }

        $logs = $this->paginateTable($query, $request);
        $actions = ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('activity-logs.index', compact(
            'logs',
            'actions',
            'search',
            'actionFilter',
            'sort',
            'direction',
        ));
    }
}
