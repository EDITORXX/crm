<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Broker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * Auth Controller
 * 
 * Handles authentication for the CRM system.
 * Uses session-based authentication (not token-based).
 * 
 * Login requires: username, phone_number, and PIN
 */
class AuthController extends Controller
{
    /**
     * Show login form.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        // Get role from route name
        $routeName = $request->route()->getName();
        $role = 'crm'; // default
        
        if (str_contains($routeName, 'admin')) {
            $role = 'admin';
        } elseif (str_contains($routeName, 'manager')) {
            $role = 'manager';
        } elseif (str_contains($routeName, 'broker')) {
            $role = 'broker';
        } elseif (str_contains($routeName, 'crm')) {
            $role = 'crm';
        }
        
        return view("auth.login-{$role}", ['role' => $role]);
    }

    /**
     * Handle login request.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Get role from route name
        $routeName = $request->route()->getName();
        $expectedRole = null;
        
        if (str_contains($request->url(), '/admin/login')) {
            $expectedRole = 'admin';
        } elseif (str_contains($request->url(), '/manager/login')) {
            $expectedRole = 'manager';
        } elseif (str_contains($request->url(), '/broker/login')) {
            $expectedRole = 'broker';
        } elseif (str_contains($request->url(), '/crm/login')) {
            $expectedRole = 'crm';
        }
        
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'phone' => 'required|string',
            'pin' => 'required|string',
        ]);

        // Find user by username and phone
        $user = User::where('username', $request->username)
            ->where('phone_number', $request->phone)
            ->first();

        // Check if user exists
        if (!$user) {
            return back()->withErrors(['credentials' => 'Invalid credentials'])->withInput();
        }

        // Check if user is active
        if (!$user->is_active) {
            return back()->withErrors(['credentials' => 'Account is inactive'])->withInput();
        }

        // Check PIN (plain text comparison - same as old system)
        if ($request->pin !== $user->pin) {
            return back()->withErrors(['credentials' => 'Invalid PIN'])->withInput();
        }

        // Verify role matches (if role-specific login)
        if ($expectedRole && $user->role !== $expectedRole) {
            $roleNames = [
                'admin' => 'Admin',
                'manager' => 'Manager',
                'broker' => 'Broker',
                'crm' => 'CRM'
            ];
            return back()->withErrors(['credentials' => "This login is for {$roleNames[$expectedRole]} users only. Please use the correct login page."])->withInput();
        }

        // Check broker verification status
        if ($user->role === 'broker' && $user->broker_id) {
            $broker = Broker::find($user->broker_id);
            if ($broker) {
                if ($broker->verification_status === 'pending' || $broker->verification_status === null) {
                    return back()->withErrors(['credentials' => 'Your registration is under verification. Please wait for approval.'])->withInput();
                } elseif ($broker->verification_status === 'rejected') {
                    return back()->withErrors(['credentials' => 'Your registration has been rejected. Please contact support.'])->withInput();
                }
            }
        }

        // Login user (session-based)
        Auth::login($user, true); // true = remember me

        // Store user data in session
        Session::put('user_id', $user->id);
        Session::put('username', $user->username);
        Session::put('role', $user->role);
        Session::put('broker_id', $user->broker_id);

        // Redirect based on role
        return redirect()->route('dashboard.index');
    }

    /**
     * Handle logout request.
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        // Get role before logout
        $role = auth()->user()->role ?? 'crm';
        
        Auth::logout();
        Session::flush();
        
        // Redirect to appropriate login page based on role
        return redirect()->route("{$role}.login");
    }
}

