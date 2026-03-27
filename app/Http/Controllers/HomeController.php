<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            $stats = [
                'employees' => User::role('employee')->count(),
                'pending_leaves' => LeaveRequest::where('status', LeaveRequest::STATUS_PENDING)->count(),
                'approved_leaves' => LeaveRequest::where('status', LeaveRequest::STATUS_APPROVED)->count(),
            ];

            return view('home', compact('stats'));
        }

        $stats = [
            'my_pending' => $user->leaveRequests()->where('status', LeaveRequest::STATUS_PENDING)->count(),
            'my_approved' => $user->leaveRequests()->where('status', LeaveRequest::STATUS_APPROVED)->count(),
            'my_rejected' => $user->leaveRequests()->where('status', LeaveRequest::STATUS_REJECTED)->count(),
        ];

        return view('home', compact('stats'));
    }
}
