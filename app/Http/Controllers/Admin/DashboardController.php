<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    private array $employeeRoles = [
        'sales_manager',
        'designer',
        'craftsman',
        'accountant',
    ];

    public function index()
    {
        $totalEmployees = User::whereIn('role', $this->employeeRoles)->count();

        $activeEmployees = User::whereIn('role', $this->employeeRoles)
            ->where('is_active', true)
            ->count();

        $inactiveEmployees = User::whereIn('role', $this->employeeRoles)
            ->where('is_active', false)
            ->count();

        $totalClients = User::where('role', 'client')->count();

        $recentEmployees = User::with('employeeProfile')
            ->whereIn('role', $this->employeeRoles)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.admin', compact(
            'totalEmployees',
            'activeEmployees',
            'inactiveEmployees',
            'totalClients',
            'recentEmployees'
        ));
    }
}