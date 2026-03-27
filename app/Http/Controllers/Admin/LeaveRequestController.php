<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateLeaveStatusRequest;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $leaves = LeaveRequest::with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (string) $request->string('status'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = (string) $request->string('q');
                $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'pending' => LeaveRequest::where('status', LeaveRequest::STATUS_PENDING)->count(),
            'approved' => LeaveRequest::where('status', LeaveRequest::STATUS_APPROVED)->count(),
            'rejected' => LeaveRequest::where('status', LeaveRequest::STATUS_REJECTED)->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json($leaves);
        }

        return view('admin.leave-requests.index', compact('leaves', 'stats'));
    }

    public function update(UpdateLeaveStatusRequest $request, LeaveRequest $leaveRequest)
    {
        $this->authorize('update', $leaveRequest);

        $leaveRequest->update([
            'status' => (string) $request->string('status'),
            'admin_note' => (string) $request->string('admin_note'),
            'approved_by' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Leave status updated.']);
        }

        return back()->with('status', 'Leave status updated.');
    }
}
