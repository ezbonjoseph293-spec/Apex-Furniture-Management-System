@extends('layouts.admin')

@section('title', 'Employee Management')

@section('content')

<div class="page-heading">
    <div>
        <h1>Employee Management</h1>
        <p class="muted">Manage employee accounts, roles and employment details.</p>
    </div>

    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
        + Add Employee
    </a>
</div>

<div class="card">

    <form method="GET" action="{{ route('admin.employees.index') }}"
          style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:22px;">

        <input
            type="text"
            name="search"
            placeholder="Search name, email or employee number..."
            value="{{ request('search') }}"
            style="flex:1; min-width:220px; margin:0;"
        >

        <select name="role" style="width:190px; margin:0;">
            <option value="">All employee roles</option>
            <option value="sales_manager" @selected(request('role') === 'sales_manager')>Sales Manager</option>
            <option value="designer" @selected(request('role') === 'designer')>Designer</option>
            <option value="craftsman" @selected(request('role') === 'craftsman')>Craftsman</option>
            <option value="accountant" @selected(request('role') === 'accountant')>Accountant</option>
        </select>

        <button class="btn btn-dark" type="submit">Search</button>

        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Employee No.</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>
                            <strong>{{ $employee->name }}</strong><br>
                            <span class="muted">{{ $employee->email }}</span>
                        </td>

                        <td>{{ $employee->employeeProfile?->employee_number ?? 'N/A' }}</td>

                        <td>{{ ucwords(str_replace('_', ' ', $employee->role)) }}</td>

                        <td>{{ $employee->employeeProfile?->department ?? '—' }}</td>

                        <td>
                            <span class="status {{ $employee->is_active ? 'active' : 'inactive' }}">
                                {{ $employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.employees.edit', $employee) }}"
                                   class="btn btn-secondary">Edit</a>

                                <form method="POST"
                                      action="{{ route('admin.employees.toggle-status', $employee) }}"
                                      onsubmit="return confirm('Are you sure you want to change this employee account status?')">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn {{ $employee->is_active ? 'btn-danger' : 'btn-primary' }}">
                                        {{ $employee->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:35px;">
                            No employees found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $employees->links() }}
    </div>

</div>

@endsection