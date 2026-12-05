<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Show registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register a new client and create their profile
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'client_type' => ['required', 'in:individual,corporate'],
            'company_name' => ['nullable', 'required_if:client_type,corporate', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'client',
                'is_active' => true,
            ]);

            // Generate a unique client reference number
            do {
                $clientNumber = 'CLI-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            } while (
                DB::table('clients')->where('client_number', $clientNumber)->exists()
            );

            $user->client()->create([
                'client_number' => $clientNumber,
                'company_name' => $validated['company_name'] ?? null,
                'contact_person' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'country' => 'Uganda',
                'client_type' => $validated['client_type'],
            ]);

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Your client account has been created successfully.');
    }

    // Show login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Authenticate user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !$user->is_active) {
            throw ValidationException::withMessages([
                'email' => 'These credentials are invalid or your account is inactive.',
            ]);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials are invalid or your account is inactive.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // Redirect users according to their roles
    public function dashboard()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'sales_manager' => redirect()->route('sales.dashboard'),
            'designer' => redirect()->route('designer.dashboard'),
            'craftsman' => redirect()->route('craftsman.dashboard'),
            'accountant' => redirect()->route('accountant.dashboard'),
            'client' => redirect()->route('client.dashboard'),
            default => abort(403, 'Your account does not have a valid role.'),
        };
    }

    // Log out user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}