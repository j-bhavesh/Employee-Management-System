<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveRequest;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $leaves = $request->user()->leaveRequests()
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (string) $request->string('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'pending' => $request->user()->leaveRequests()->where('status', LeaveRequest::STATUS_PENDING)->count(),
            'approved' => $request->user()->leaveRequests()->where('status', LeaveRequest::STATUS_APPROVED)->count(),
            'rejected' => $request->user()->leaveRequests()->where('status', LeaveRequest::STATUS_REJECTED)->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json($leaves);
        }

        return view('employee.leave-requests.index', compact('leaves', 'stats'));
    }

    public function create()
    {
        $this->authorize('create', LeaveRequest::class);

        return view('employee.leave-requests.create');
    }

    public function store(StoreLeaveRequest $request)
    {
        $this->authorize('create', LeaveRequest::class);

        $request->user()->leaveRequests()->create([
            'from_date' => $request->date('from_date'),
            'to_date' => $request->date('to_date'),
            'reason' => (string) $request->string('reason'),
            'status' => LeaveRequest::STATUS_PENDING,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Leave request submitted.'], 201);
        }

        return to_route('employee.leave-requests.index')->with('status', 'Leave request submitted.');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);

        return view('employee.leave-requests.show', compact('leaveRequest'));
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        $this->authorize('delete', $leaveRequest);

        $leaveRequest->delete();

        return to_route('employee.leave-requests.index')->with('status', 'Leave request deleted.');
    }
}
