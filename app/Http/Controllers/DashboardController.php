<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show dashboard based on user role
     */
    public function index()
    {
        $user = Auth::user();
        
        return match($user->role) {
            'admin_bpbd' => $this->adminBpbdDashboard(),
            'admin_desa' => $this->adminDesaDashboard(),
            'supplier' => $this->supplierDashboard(),
            'kabid-kedlog' => $this->kabidKedlogDashboard(),
            default => $this->userDashboard(),
        };
    }

    /**
     * Admin BPBD Dashboard
     */
    public function adminBpbd()
    {
        $user = Auth::user();
        return view('dashboard.admin_bpbd', compact('user'));
    }

    /**
     * Kabid Kedlog Dashboard
     */
    public function kabidKedlog()
    {
        $user = Auth::user();
        return view('dashboard.kabid-kedlog', compact('user'));
    }

    /**
     * Admin Desa Dashboard
     */
    public function adminDesa()
    {
        $user = Auth::user();
        return view('dashboard.admin_desa', compact('user'));
    }

    /**
     * Supplier Dashboard
     */
    public function supplier()
    {
        $user = Auth::user();
        return view('dashboard.supplier', compact('user'));
    }

    /**
     * Default User Dashboard
     */
    public function user()
    {
        $user = Auth::user();
        return view('dashboard.user', compact('user'));
    }

    /**
     * Private method for admin_bpbd dashboard
     */
    private function adminBpbdDashboard()
    {
        return $this->adminBpbd();
    }

    /**
     * Private method for admin_desa dashboard
     */
    private function adminDesaDashboard()
    {
        return $this->adminDesa();
    }

    /**
     * Private method for supplier dashboard
     */
    private function supplierDashboard()
    {
        return $this->supplier();
    }

    /**
     * Private method for kabid-kedlog dashboard
     */
    private function kabidKedlogDashboard()
    {
        return $this->kabidKedlog();
    }

    /**
     * Private method for user dashboard
     */
    private function userDashboard()
    {
        return $this->user();
    }
}
