<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQualificationRequest;
use App\Http\Requests\UpdateQualificationRequest;
use App\Models\Qualification;
use App\Models\User;
use Illuminate\Http\Request;

class QualificationController extends Controller
{
    public function index(User $employee, Request $request)
    {
        $this->authorize('viewAny', Qualification::class);

        $qualifications = $employee->qualifications()->latest()->paginate(10);

        if ($request->expectsJson()) {
            return response()->json($qualifications);
        }

        return view('admin.qualifications.index', compact('employee', 'qualifications'));
    }

    public function create(User $employee)
    {
        $this->authorize('create', Qualification::class);

        return view('admin.qualifications.create', compact('employee'));
    }

    public function store(StoreQualificationRequest $request, User $employee)
    {
        $this->authorize('create', Qualification::class);

        $employee->qualifications()->create($request->validated());

        return to_route('admin.employees.qualifications.index', $employee)->with('status', 'Qualification added.');
    }

    public function edit(User $employee, Qualification $qualification)
    {
        $this->authorize('update', $qualification);
        abort_unless($qualification->user_id === $employee->id, 404);

        return view('admin.qualifications.edit', compact('employee', 'qualification'));
    }

    public function update(UpdateQualificationRequest $request, User $employee, Qualification $qualification)
    {
        $this->authorize('update', $qualification);
        abort_unless($qualification->user_id === $employee->id, 404);

        $qualification->update($request->validated());

        return to_route('admin.employees.qualifications.index', $employee)->with('status', 'Qualification updated.');
    }

    public function destroy(User $employee, Qualification $qualification)
    {
        $this->authorize('delete', $qualification);
        abort_unless($qualification->user_id === $employee->id, 404);

        $qualification->delete();

        return to_route('admin.employees.qualifications.index', $employee)->with('status', 'Qualification deleted.');
    }
}
