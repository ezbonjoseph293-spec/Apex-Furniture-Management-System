<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private array $employeeRoles = [
        'sales_manager',
        'designer',
        'craftsman',
        'accountant',
    ];

    public function index(Request $request)
    {
        $employees = User::with('employeeProfile')
            ->whereIn('role', $this->employeeRoles)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('employeeProfile', function ($profile) use ($search) {
                            $profile->where('employee_number', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->role, function ($query, $role) {
                if (in_array($role, $this->employeeRoles, true)) {
                    $query->where('role', $role);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in($this->employeeRoles)],
            'employee_number' => ['required', 'string', 'max:50', 'unique:employee_profiles,employee_number'],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:100'],
            'job_title' => ['required', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => $validated['role'],
                'is_active' => true,
            ]);

            $user->employeeProfile()->create([
                'employee_number' => $validated['employee_number'],
                'phone' => $validated['phone'] ?? null,
                'department' => $validated['department'] ?? null,
                'job_title' => $validated['job_title'],
                'hire_date' => $validated['hire_date'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);
        });

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee account created successfully.');
    }

    public function edit(User $employee)
    {
        abort_unless(in_array($employee->role, $this->employeeRoles, true), 404);

        $employee->load('employeeProfile');

        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        abort_unless(in_array($employee->role, $this->employeeRoles, true), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in($this->employeeRoles)],
            'employee_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employee_profiles', 'employee_number')
                    ->ignore($employee->employeeProfile?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:100'],
            'job_title' => ['required', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $employee) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $employee->update($userData);

            $employee->employeeProfile()->updateOrCreate(
                ['user_id' => $employee->id],
                [
                    'employee_number' => $validated['employee_number'],
                    'phone' => $validated['phone'] ?? null,
                    'department' => $validated['department'] ?? null,
                    'job_title' => $validated['job_title'],
                    'hire_date' => $validated['hire_date'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]
            );
        });

        return redirect()->route('admin.employees.index')
            ->with('success', 'Employee details updated successfully.');
    }

    public function toggleStatus(User $employee)
    {
        abort_unless(in_array($employee->role, $this->employeeRoles, true), 404);

        $employee->update([
            'is_active' => !$employee->is_active,
        ]);

        $message = $employee->is_active
            ? 'Employee account reactivated successfully.'
            : 'Employee account deactivated successfully.';

        return back()->with('success', $message);
    }
}