@extends('layouts.admin')

@section('title', 'Add Employee')

@section('content')

<div class="page-heading">
    <div>
        <h1>Add Employee</h1>
        <p class="muted">Create an employee login account and employment profile.</p>
    </div>

    <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">
        Back to Employees
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.employees.store') }}">
        @csrf

        <h3>Account Information</h3>

        <div class="form-grid">
            <label>
                Full Name *
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>

            <label>
                Email Address *
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>

            <label>
                Initial Password *
                <input type="password" name="password" required minlength="8">
            </label>

            <label>
                Employee Role *
                <select name="role" required>
                    <option value="">Select role</option>
                    <option value="sales_manager" @selected(old('role') === 'sales_manager')>Sales Manager</option>
                    <option value="designer" @selected(old('role') === 'designer')>Designer</option>
                    <option value="craftsman" @selected(old('role') === 'craftsman')>Craftsman</option>
                    <option value="accountant" @selected(old('role') === 'accountant')>Accountant</option>
                </select>
            </label>
        </div>

        <hr style="border:0; border-top:1px solid #edf0f2; margin:10px 0 25px;">

        <h3>Employment Information</h3>

        <div class="form-grid">
            <label>
                Employee Number *
                <input type="text" name="employee_number" value="{{ old('employee_number') }}" required>
            </label>

            <label>
                Job Title *
                <input type="text" name="job_title" value="{{ old('job_title') }}" required>
            </label>

            <label>
                Phone Number
                <input type="text" name="phone" value="{{ old('phone') }}">
            </label>

            <label>
                Department
                <input type="text" name="department" value="{{ old('department') }}">
            </label>

            <label>
                Hire Date
                <input type="date" name="hire_date" value="{{ old('hire_date') }}">
            </label>

            <label class="full-width">
                Address
                <textarea name="address">{{ old('address') }}</textarea>
            </label>
        </div>

        <button type="submit" class="btn btn-primary">Create Employee Account</button>
    </form>

</div>

@endsection