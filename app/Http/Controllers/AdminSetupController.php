<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminSetupController extends Controller
{
    // Display the one-time administrator setup page
    public function showSetup()
    {
        if (User::where('role', 'admin')->exists()) {
            abort(404);
        }

        return view('auth.admin-setup');
    }

    // Create the first administrator
    public function createAdmin(Request $request)
    {
        if (User::where('role', 'admin')->exists()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'setup_key' => ['required', 'string'],
        ]);

        $setupKey = config('services.apex_admin.setup_key');

        if (!$setupKey || !hash_equals($setupKey, $validated['setup_key'])) {
            return back()
                ->withErrors(['setup_key' => 'Invalid administrator setup key.'])
                ->withInput($request->only('name', 'email'));
        }

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
            'is_active' => true,
        ]);

        Auth::login($admin);

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Administrator account created successfully.');
    }
}
