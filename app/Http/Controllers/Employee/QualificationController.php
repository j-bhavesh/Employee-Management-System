<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQualificationRequest;
use App\Http\Requests\UpdateQualificationRequest;
use App\Models\Qualification;

class QualificationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Qualification::class);

        $qualifications = auth()->user()->qualifications()->latest()->paginate(10);

        return view('employee.qualifications.index', compact('qualifications'));
    }

    public function create()
    {
        $this->authorize('create', Qualification::class);

        return view('employee.qualifications.create');
    }

    public function store(StoreQualificationRequest $request)
    {
        $this->authorize('create', Qualification::class);

        $request->user()->qualifications()->create($request->validated());

        return to_route('employee.qualifications.index')->with('status', 'Qualification added.');
    }

    public function edit(Qualification $qualification)
    {
        $this->authorize('update', $qualification);

        return view('employee.qualifications.edit', compact('qualification'));
    }

    public function update(UpdateQualificationRequest $request, Qualification $qualification)
    {
        $this->authorize('update', $qualification);

        $qualification->update($request->validated());

        return to_route('employee.qualifications.index')->with('status', 'Qualification updated.');
    }

    public function destroy(Qualification $qualification)
    {
        $this->authorize('delete', $qualification);

        $qualification->delete();

        return to_route('employee.qualifications.index')->with('status', 'Qualification deleted.');
    }
}
