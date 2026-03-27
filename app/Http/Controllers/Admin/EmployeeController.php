<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $employees = User::role('employee')
            ->with('profile')
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = (string) $request->string('q');

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::role('employee')->count(),
            'new_this_month' => User::role('employee')->whereMonth('created_at', now()->month)->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json($employees);
        }

        return view('admin.employees.index', compact('employees', 'stats'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('admin.employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        $this->authorize('create', User::class);

        $user = User::create([
            'name' => (string) $request->string('name'),
            'email' => (string) $request->string('email'),
            'password' => Hash::make((string) $request->input('password')),
        ]);

        $user->assignRole('employee');
        $user->profile()->create($request->only(['designation', 'joining_date']));

        return to_route('admin.employees.index')->with('status', 'Employee created successfully.');
    }

    public function show(User $employee)
    {
        $this->authorize('view', $employee);

        return view('admin.employees.show', compact('employee'));
    }

    public function edit(User $employee)
    {
        $this->authorize('update', $employee);

        return view('admin.employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, User $employee)
    {
        $this->authorize('update', $employee);

        $employee->update($request->only(['name', 'email']));
        $employee->profile()->updateOrCreate([], $request->only(['designation', 'joining_date']));

        return to_route('admin.employees.index')->with('status', 'Employee updated successfully.');
    }

    public function destroy(User $employee)
    {
        $this->authorize('delete', $employee);

        $employee->delete();

        return to_route('admin.employees.index')->with('status', 'Employee deleted successfully.');
    }
}
