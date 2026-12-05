@extends('layouts.admin')

@section('title', 'Edit Employee')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Employee</h1>
        <p class="muted">Update account and employment information.</p>
    </div>

    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
        Back to Employees
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.employees.update', $employee) }}">
        @csrf
        @method('PUT')

        <h3>Account Information</h3>

        <div class="form-grid">
            <label>
                Full Name *
                <input type="text" name="name"
                       value="{{ old('name', $employee->name) }}" required>
            </label>

            <label>
                Email Address *
                <input type="email" name="email"
                       value="{{ old('email', $employee->email) }}" required>
            </label>

            <label>
                New Password
                <input type="password" name="password" minlength="8">
                <small class="muted">Leave blank to keep the existing password.</small>
            </label>

            <label>
                Employee Role *
                <select name="role" required>
                    <option value="sales_manager" @selected(old('role', $employee->role) === 'sales_manager')>Sales Manager</option>
                    <option value="designer" @selected(old('role', $employee->role) === 'designer')>Designer</option>
                    <option value="craftsman" @selected(old('role', $employee->role) === 'craftsman')>Craftsman</option>
                    <option value="accountant" @selected(old('role', $employee->role) === 'accountant')>Accountant</option>
                </select>
            </label>
        </div>

        <hr style="border:0; border-top:1px solid #edf0f2; margin:10px 0 25px;">

        <h3>Employment Information</h3>

        <div class="form-grid">
            <label>
                Employee Number *
                <input type="text" name="employee_number"
                       value="{{ old('employee_number', $employee->employeeProfile?->employee_number) }}" required>
            </label>

            <label>
                Job Title *
                <input type="text" name="job_title"
                       value="{{ old('job_title', $employee->employeeProfile?->job_title) }}" required>
            </label>

            <label>
                Phone Number
                <input type="text" name="phone"
                       value="{{ old('phone', $employee->employeeProfile?->phone) }}">
            </label>

            <label>
                Department
                <input type="text" name="department"
                       value="{{ old('department', $employee->employeeProfile?->department) }}">
            </label>

            <label>
                Hire Date
                <input type="date" name="hire_date"
                       value="{{ old('hire_date', $employee->employeeProfile?->hire_date?->format('Y-m-d')) }}">
            </label>

            <label class="full-width">
                Address
                <textarea name="address">{{ old('address', $employee->employeeProfile?->address) }}</textarea>
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>

</div>

@endsection