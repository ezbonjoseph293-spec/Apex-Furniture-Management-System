
@extends('layouts.admin')

@section('title', 'Client Management | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Client Management</h1>
        <p class="muted">Manage registered clients and their account information.</p>
    </div>

    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
        + Add New Client
    </a>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.clients.index') }}">
        <div class="form-grid">

            <label>
                Search Clients
                <input
                    type="text"
                    name="search"
                    placeholder="Name, email, company, phone or client number"
                    value="{{ request('search') }}"
                >
            </label>

            <label>
                Client Type
                <select name="client_type">
                    <option value="">All Client Types</option>
                    <option value="individual" {{ request('client_type') === 'individual' ? 'selected' : '' }}>
                        Individual
                    </option>
                    <option value="corporate" {{ request('client_type') === 'corporate' ? 'selected' : '' }}>
                        Corporate
                    </option>
                </select>
            </label>

        </div>

        <button type="submit" class="btn btn-dark">Apply Filters</button>

        <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
            Clear
        </a>
    </form>
</div>

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:18px;">
        <h3 style="margin:0;">Registered Clients</h3>
        <span class="muted">
            {{ $clients->total() }} client(s) found
        </span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Client Number</th>
                    <th>Company</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>
                            <strong>{{ $client->name }}</strong><br>
                            <span class="muted">{{ $client->email }}</span>
                        </td>

                        <td>
                            {{ $client->client?->client_number ?? 'Profile incomplete' }}
                        </td>

                        <td>
                            {{ $client->client?->company_name ?? '—' }}
                        </td>

                        <td>
                            {{ $client->client?->phone ?? '—' }}
                        </td>

                        <td>
                            {{ ucfirst($client->client?->client_type ?? 'Unknown') }}
                        </td>

                        <td>
                            @if($client->is_active)
                                <span class="status active">Active</span>
                            @else
                                <span class="status inactive">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">
                                <a
                                    href="{{ route('admin.clients.edit', $client) }}"
                                    class="btn btn-secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.clients.toggle-status', $client) }}"
                                    onsubmit="return confirm('Are you sure you want to change this client account status?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn {{ $client->is_active ? 'btn-danger' : 'btn-primary' }}"
                                    >
                                        {{ $client->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px;">
                            No clients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $clients->links() }}
    </div>

</div>

@endsection
