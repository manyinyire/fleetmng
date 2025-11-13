<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        // Query and display comprehensive list of all users registered in the system
        $users = User::with('tenant')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total_users' => User::count(),
            'super_admins' => User::where('role', 'super_admin')->count(),
            'tenant_admins' => User::where('role', 'tenant_admin')->count(),
            'regular_users' => User::where('role', 'user')->count(),
        ];

        return view('super-admin.users.index', compact('users', 'stats'));
    }
}
