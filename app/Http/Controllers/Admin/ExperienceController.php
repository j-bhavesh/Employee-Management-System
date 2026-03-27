<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index(User $employee, Request $request)
    {
        $this->authorize('viewAny', Experience::class);

        $experiences = $employee->experiences()->latest()->paginate(10);

        if ($request->expectsJson()) {
            return response()->json($experiences);
        }

        return view('admin.experiences.index', compact('employee', 'experiences'));
    }

    public function create(User $employee)
    {
        $this->authorize('create', Experience::class);

        return view('admin.experiences.create', compact('employee'));
    }

    public function store(StoreExperienceRequest $request, User $employee)
    {
        $this->authorize('create', Experience::class);

        $employee->experiences()->create($request->validated());

        return to_route('admin.employees.experiences.index', $employee)->with('status', 'Experience added.');
    }

    public function edit(User $employee, Experience $experience)
    {
        $this->authorize('update', $experience);
        abort_unless($experience->user_id === $employee->id, 404);

        return view('admin.experiences.edit', compact('employee', 'experience'));
    }

    public function update(UpdateExperienceRequest $request, User $employee, Experience $experience)
    {
        $this->authorize('update', $experience);
        abort_unless($experience->user_id === $employee->id, 404);

        $experience->update($request->validated());

        return to_route('admin.employees.experiences.index', $employee)->with('status', 'Experience updated.');
    }

    public function destroy(User $employee, Experience $experience)
    {
        $this->authorize('delete', $experience);
        abort_unless($experience->user_id === $employee->id, 404);

        $experience->delete();

        return to_route('admin.employees.experiences.index', $employee)->with('status', 'Experience deleted.');
    }
}
