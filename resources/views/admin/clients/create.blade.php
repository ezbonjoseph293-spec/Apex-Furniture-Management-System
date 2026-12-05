
@extends('layouts.admin')

@section('title', 'Add Client | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Add New Client</h1>
        <p class="muted">Create a client account and save their business or contact details.</p>
    </div>

    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
        Back to Clients
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.clients.store') }}">
        @csrf

        <h3 style="margin-top:0;">Account Information</h3>

        <div class="form-grid">

            <label>
                Full Name / Contact Person *
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Enter client's full name"
                >
            </label>

            <label>
                Email Address *
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="client@example.com"
                >
            </label>

            <label>
                Account Password *
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimum 8 characters"
                >
            </label>

            <label>
                Client Type *
                <select name="client_type" id="client_type" required>
                    <option value="individual" {{ old('client_type', 'individual') === 'individual' ? 'selected' : '' }}>
                        Individual
                    </option>
                    <option value="corporate" {{ old('client_type') === 'corporate' ? 'selected' : '' }}>
                        Corporate
                    </option>
                </select>
            </label>

            <label class="full-width" id="company-field">
                Company Name
                <input
                    type="text"
                    name="company_name"
                    value="{{ old('company_name') }}"
                    placeholder="Enter registered company name"
                >
            </label>

        </div>

        <hr style="border:0; border-top:1px solid #edf0f2; margin:15px 0 25px;">

        <h3>Contact Information</h3>

        <div class="form-grid">

            <label>
                Primary Phone *
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    placeholder="+256..."
                >
            </label>

            <label>
                Alternative Phone
                <input
                    type="text"
                    name="alternative_phone"
                    value="{{ old('alternative_phone') }}"
                    placeholder="Optional contact number"
                >
            </label>

            <label>
                City *
                <input
                    type="text"
                    name="city"
                    value="{{ old('city') }}"
                    required
                    placeholder="Enter city"
                >
            </label>

            <label>
                Country *
                <input
                    type="text"
                    name="country"
                    value="{{ old('country', 'Uganda') }}"
                    required
                >
            </label>

            <label class="full-width">
                Physical Address *
                <input
                    type="text"
                    name="address"
                    value="{{ old('address') }}"
                    required
                    placeholder="Street, building or location"
                >
            </label>

            <label class="full-width">
                Additional Notes
                <textarea
                    name="notes"
                    placeholder="Optional client information..."
                >{{ old('notes') }}</textarea>
            </label>

        </div>

        <button type="submit" class="btn btn-primary">
            Create Client Account
        </button>

        <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<script>
    const clientType = document.getElementById('client_type');
    const companyField = document.getElementById('company-field');

    function updateCompanyField() {
        companyField.style.display =
            clientType.value === 'corporate' ? 'block' : 'none';
    }

    clientType.addEventListener('change', updateCompanyField);

    updateCompanyField();
</script>

@endsection
