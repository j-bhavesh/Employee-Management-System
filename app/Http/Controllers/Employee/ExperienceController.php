<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExperienceRequest;
use App\Http\Requests\UpdateExperienceRequest;
use App\Models\Experience;

class ExperienceController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Experience::class);

        $experiences = auth()->user()->experiences()->latest()->paginate(10);

        return view('employee.experiences.index', compact('experiences'));
    }

    public function create()
    {
        $this->authorize('create', Experience::class);

        return view('employee.experiences.create');
    }

    public function store(StoreExperienceRequest $request)
    {
        $this->authorize('create', Experience::class);

        $request->user()->experiences()->create($request->validated());

        return to_route('employee.experiences.index')->with('status', 'Experience added.');
    }

    public function edit(Experience $experience)
    {
        $this->authorize('update', $experience);

        return view('employee.experiences.edit', compact('experience'));
    }

    public function update(UpdateExperienceRequest $request, Experience $experience)
    {
        $this->authorize('update', $experience);

        $experience->update($request->validated());

        return to_route('employee.experiences.index')->with('status', 'Experience updated.');
    }

    public function destroy(Experience $experience)
    {
        $this->authorize('delete', $experience);

        $experience->delete();

        return to_route('employee.experiences.index')->with('status', 'Experience deleted.');
    }
}
