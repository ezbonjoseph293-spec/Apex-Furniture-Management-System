@extends('layouts.admin')

@section('title', 'Administrator Dashboard')

@section('content')

<div class="page-heading">
    <div>
        <h1>Administrator Dashboard</h1>
        <p class="muted">
            Overview of your company's accounts and workforce.
        </p>
    </div>

    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
        + Add Employee
    </a>
</div>


<div class="dashboard-stats">

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Employees</span>
            <span class="stat-indicator gold">E</span>
        </div>
        <h2>{{ $totalEmployees }}</h2>
        <p>Registered staff accounts</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Active Employees</span>
            <span class="stat-indicator green">A</span>
        </div>
        <h2>{{ $activeEmployees }}</h2>
        <p>Currently active accounts</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Inactive Employees</span>
            <span class="stat-indicator red">I</span>
        </div>
        <h2>{{ $inactiveEmployees }}</h2>
        <p>Deactivated staff accounts</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Registered Clients</span>
            <span class="stat-indicator blue">C</span>
        </div>
        <h2>{{ $totalClients }}</h2>
        <p>Client login accounts</p>
    </div>

</div>



<div class="card employee-card">

    <div class="employee-card-heading">
        <div>
            <h2>Recent Employees</h2>
            <p class="muted">The latest employee accounts added to the system.</p>
        </div>

        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
            View All Employees
        </a>
    </div>

    <div class="table-wrap">
        <table class="employee-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Employee Number</th>
                    <th>Position</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentEmployees as $employee)
                    <tr>
                        <td>
                            <div class="employee-identity">
                                <div class="employee-avatar">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>{{ $employee->name }}</strong>
                                    <span>{{ $employee->email }}</span>
                                </div>
                            </div>
                        </td>

                        <td>
                            {{ $employee->employeeProfile?->employee_number ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $employee->employeeProfile?->job_title ?? ucwords(str_replace('_', ' ', $employee->role)) }}
                        </td>

                        <td>
                            <span class="status {{ $employee->is_active ? 'active' : 'inactive' }}">
                                {{ $employee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-table">
                            No employees have been registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>



@endsection