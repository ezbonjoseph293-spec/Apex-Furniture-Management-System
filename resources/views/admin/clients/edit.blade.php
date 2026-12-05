
@extends('layouts.admin')

@section('title', 'Edit Client | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Edit Client</h1>
        <p class="muted">Update client account, business and contact information.</p>
    </div>

    <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
        Back to Clients
    </a>
</div>

<div class="card">

    <form method="POST" action="{{ route('admin.clients.update', $client) }}">
        @csrf
        @method('PUT')

        <h3 style="margin-top:0;">Account Information</h3>

        <div class="form-grid">

            <label>
                Full Name / Contact Person *
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $client->name) }}"
                    required
                >
            </label>

            <label>
                Email Address *
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $client->email) }}"
                    required
                >
            </label>

            <label>
                New Password
                <input
                    type="password"
                    name="password"
                    minlength="8"
                    placeholder="Leave blank to keep current password"
                >
            </label>

            <label>
                Client Type *
                <select name="client_type" id="client_type" required>
                    <option value="individual"
                        {{ old('client_type', $client->client?->client_type ?? 'individual') === 'individual' ? 'selected' : '' }}>
                        Individual
                    </option>

                    <option value="corporate"
                        {{ old('client_type', $client->client?->client_type) === 'corporate' ? 'selected' : '' }}>
                        Corporate
                    </option>
                </select>
            </label>

            <label class="full-width" id="company-field">
                Company Name
                <input
                    type="text"
                    name="company_name"
                    value="{{ old('company_name', $client->client?->company_name) }}"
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
                    value="{{ old('phone', $client->client?->phone) }}"
                    required
                >
            </label>

            <label>
                Alternative Phone
                <input
                    type="text"
                    name="alternative_phone"
                    value="{{ old('alternative_phone', $client->client?->alternative_phone) }}"
                >
            </label>

            <label>
                City *
                <input
                    type="text"
                    name="city"
                    value="{{ old('city', $client->client?->city) }}"
                    required
                >
            </label>

            <label>
                Country *
                <input
                    type="text"
                    name="country"
                    value="{{ old('country', $client->client?->country ?? 'Uganda') }}"
                    required
                >
            </label>

            <label class="full-width">
                Physical Address *
                <input
                    type="text"
                    name="address"
                    value="{{ old('address', $client->client?->address) }}"
                    required
                >
            </label>

            <label class="full-width">
                Additional Notes
                <textarea
                    name="notes"
                    placeholder="Optional client information..."
                >{{ old('notes', $client->client?->notes) }}</textarea>
            </label>

        </div>

        <button type="submit" class="btn btn-primary">
            Save Changes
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
