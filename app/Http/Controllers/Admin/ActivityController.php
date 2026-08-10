<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Revision;
use App\Services\AuditService;

class ActivityController extends Controller
{
    public function index()
    {
        return view('admin.activity.index', [
            'activities' => ActivityLog::with('actor')->latest()->paginate(30, ['*'], 'activity_page'),
            'revisions' => Revision::with('actor')->latest()->paginate(20, ['*'], 'revision_page'),
        ]);
    }

    public function restore(Revision $revision)
    {
        abort_unless(auth()->user()->hasPermission('content.publish'), 403);
        $type = $revision->revisionable_type;
        abort_unless(in_array($type, config('control-room.revision_models', []), true), 422);
        $query = in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($type), true) ? $type::withTrashed() : $type::query();
        $model = $query->findOrFail($revision->revisionable_id);
        if (method_exists($model, 'trashed') && $model->trashed()) {
            $model->restore();
        }
        if ($revision->old_values) {
            $model->forceFill($revision->old_values)->save();
        }
        app(AuditService::class)->record('revision_restored', 'Revision #'.$revision->id.' restored', $model, ['revision_id' => $revision->id]);
        return back()->with('success', 'Previous version restored.');
    }
}
