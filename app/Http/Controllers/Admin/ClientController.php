<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = User::with('client')
            ->where('role', 'client')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($client) use ($search) {
                            $client->where('client_number', 'like', "%{$search}%")
                                ->orWhere('company_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->client_type, function ($query, $type) {
                if (in_array($type, ['individual', 'corporate'], true)) {
                    $query->whereHas('client', function ($client) use ($type) {
                        $client->where('client_type', $type);
                    });
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'client_type' => ['required', Rule::in(['individual', 'corporate'])],
            'company_name' => [
                'nullable',
                'required_if:client_type,corporate',
                'string',
                'max:255',
            ],
            'phone' => ['required', 'string', 'max:30'],
            'alternative_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'client',
                'is_active' => true,
            ]);

            $user->client()->create([
                'client_number' => $this->generateClientNumber(),
                'company_name' => $validated['company_name'] ?? null,
                'contact_person' => $validated['name'],
                'phone' => $validated['phone'],
                'alternative_phone' => $validated['alternative_phone'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'country' => $validated['country'],
                'client_type' => $validated['client_type'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client account created successfully.');
    }

    public function edit(User $client)
    {
        abort_unless($client->role === 'client', 404);

        $client->load('client');

        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, User $client)
    {
        abort_unless($client->role === 'client', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($client->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'client_type' => ['required', Rule::in(['individual', 'corporate'])],
            'company_name' => [
                'nullable',
                'required_if:client_type,corporate',
                'string',
                'max:255',
            ],
            'phone' => ['required', 'string', 'max:30'],
            'alternative_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $client) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $client->update($userData);

            $client->client()->updateOrCreate(
                ['user_id' => $client->id],
                [
                    'client_number' => $client->client?->client_number
                        ?? $this->generateClientNumber(),
                    'company_name' => $validated['company_name'] ?? null,
                    'contact_person' => $validated['name'],
                    'phone' => $validated['phone'],
                    'alternative_phone' => $validated['alternative_phone'] ?? null,
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'country' => $validated['country'],
                    'client_type' => $validated['client_type'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );
        });

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client details updated successfully.');
    }

    public function toggleStatus(User $client)
    {
        abort_unless($client->role === 'client', 404);

        $client->update([
            'is_active' => !$client->is_active,
        ]);

        return back()->with(
            'success',
            $client->is_active
                ? 'Client account reactivated successfully.'
                : 'Client account deactivated successfully.'
        );
    }

    private function generateClientNumber(): string
    {
        do {
            $number = 'CLI-' . now()->format('Ymd') . '-'
                . strtoupper(Str::random(6));
        } while (
            DB::table('clients')->where('client_number', $number)->exists()
        );

        return $number;
    }
}
