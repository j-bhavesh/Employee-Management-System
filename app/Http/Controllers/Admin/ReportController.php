<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function employeesCsv(): StreamedResponse
    {
        $this->authorize('viewAny', User::class);

        $filename = 'employees-report.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Designation', 'Joining Date', 'Created At']);

            User::role('employee')->with('profile')->chunk(200, function ($employees) use ($handle) {
                foreach ($employees as $employee) {
                    fputcsv($handle, [
                        $employee->id,
                        $employee->name,
                        $employee->email,
                        $employee->profile?->designation,
                        $employee->profile?->joining_date?->format('Y-m-d'),
                        $employee->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function leavesCsv(): StreamedResponse
    {
        $this->authorize('viewAny', LeaveRequest::class);

        $filename = 'leave-requests-report.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Employee', 'From Date', 'To Date', 'Status', 'Admin Note', 'Created At']);

            LeaveRequest::with('user')->chunk(200, function ($leaves) use ($handle) {
                foreach ($leaves as $leave) {
                    fputcsv($handle, [
                        $leave->id,
                        $leave->user?->name,
                        $leave->from_date?->format('Y-m-d'),
                        $leave->to_date?->format('Y-m-d'),
                        $leave->status,
                        $leave->admin_note,
                        $leave->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
