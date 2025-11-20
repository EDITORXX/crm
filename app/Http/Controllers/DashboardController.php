<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Broker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Dashboard Controller
 * 
 * Handles dashboard display for all roles.
 * Shows different data based on user role:
 * - Admin: All leads, all brokers, all users
 * - Manager: Assigned leads, assigned brokers
 * - Broker: Own leads, own employees
 * - CRM: All leads for data entry
 */
class DashboardController extends Controller
{
    /**
     * Show dashboard.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;

        // Get dashboard data based on role
        $data = $this->getDashboardData($user);

        return view('dashboard.index', [
            'user' => $user,
            'role' => $role,
            'data' => $data,
        ]);
    }

    /**
     * Get dashboard data based on user role.
     * 
     * @param User $user
     * @return array
     */
    protected function getDashboardData(User $user)
    {
        $data = [];

        switch ($user->role) {
            case 'admin':
                $data = $this->getAdminData();
                break;
            case 'manager':
                $data = $this->getManagerData($user);
                break;
            case 'broker':
                $data = $this->getBrokerData($user);
                break;
            case 'crm':
                $data = $this->getCrmData();
                break;
        }

        return $data;
    }

    /**
     * Get admin dashboard data.
     * 
     * @return array
     */
    protected function getAdminData()
    {
        return [
            'total_leads' => Customer::count(),
            'new_leads' => Customer::where('status', 'new')->count(),
            'in_progress_leads' => Customer::where('status', 'in-progress')->count(),
            'completed_leads' => Customer::where('status', 'completed')->count(),
            'total_brokers' => Broker::count(),
            'pending_brokers' => Broker::where('verification_status', 'pending')->count(),
            'verified_brokers' => Broker::where('verification_status', 'verified')->count(),
            'duplicate_leads' => Customer::where('is_duplicate', true)->count(),
            'recent_leads' => Customer::orderBy('created_at', 'desc')->limit(10)->get(),
        ];
    }

    /**
     * Get manager dashboard data.
     * 
     * @param User $user
     * @return array
     */
    protected function getManagerData(User $user)
    {
        // Get assigned broker IDs
        $assignedBrokerIds = DB::table('manager_broker_assignments')
            ->where('manager_id', $user->id)
            ->pluck('broker_id')
            ->toArray();

        // Get direct visit leads assigned to this manager
        $directVisitLeads = Customer::where('assigned_manager_id', $user->id)
            ->where('is_direct_visit', true)
            ->get();

        // Get leads from assigned brokers
        $brokerLeads = Customer::whereIn('broker_id', $assignedBrokerIds)->get();

        // Combine all leads
        $allLeads = $directVisitLeads->merge($brokerLeads)->unique('id');

        return [
            'total_leads' => $allLeads->count(),
            'new_leads' => $allLeads->where('status', 'new')->count(),
            'in_progress_leads' => $allLeads->where('status', 'in-progress')->count(),
            'completed_leads' => $allLeads->where('status', 'completed')->count(),
            'assigned_brokers' => Broker::whereIn('id', $assignedBrokerIds)->count(),
            'recent_leads' => $allLeads->sortByDesc('created_at')->take(10)->values(),
        ];
    }

    /**
     * Get broker dashboard data.
     * 
     * @param User $user
     * @return array
     */
    protected function getBrokerData(User $user)
    {
        $brokerId = $user->broker_id;

        if (!$brokerId) {
            return [
                'total_leads' => 0,
                'today_leads' => 0,
                'new_leads' => 0,
                'follow_up_leads' => 0,
                'visit_done_leads' => 0,
                'booking_leads' => 0,
                'won_leads' => 0,
                'lost_leads' => 0,
                'in_progress_leads' => 0,
                'completed_leads' => 0,
                'total_employees' => 0,
                'active_customers' => 0,
                'expired_customers' => 0,
                'recent_leads' => collect(),
                'broker' => null,
            ];
        }

        $broker = Broker::find($brokerId);
        $leadsQuery = Customer::where('broker_id', $brokerId);

        return [
            'total_leads' => $leadsQuery->count(),
            'today_leads' => $leadsQuery->whereDate('created_at', today())->count(),
            'new_leads' => $leadsQuery->where('status', 'new')->count(),
            'follow_up_leads' => $leadsQuery->where('status', 'follow-up')->count(),
            'visit_done_leads' => $leadsQuery->where('status', 'visit_done')->count(),
            'booking_leads' => $leadsQuery->where('status', 'booking')->count(),
            'won_leads' => $leadsQuery->where('status', 'won')->count(),
            'lost_leads' => $leadsQuery->where('status', 'lost')->count(),
            'in_progress_leads' => $leadsQuery->where('status', 'in-progress')->count(),
            'completed_leads' => $leadsQuery->where('status', 'completed')->count(),
            'total_employees' => DB::table('broker_employees')->where('broker_id', $brokerId)->count(),
            'active_customers' => $leadsQuery->where('is_expired', false)->count(),
            'expired_customers' => $leadsQuery->where('is_expired', true)->count(),
            'recent_leads' => Customer::where('broker_id', $brokerId)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
            'broker' => $broker,
        ];
    }

    /**
     * Get CRM dashboard data.
     * 
     * @return array
     */
    protected function getCrmData()
    {
        // CRM can see all leads
        return [
            'total_leads' => Customer::count(),
            'new_leads' => Customer::where('status', 'new')->count(),
            'in_progress_leads' => Customer::where('status', 'in-progress')->count(),
            'completed_leads' => Customer::where('status', 'completed')->count(),
            'recent_leads' => Customer::orderBy('created_at', 'desc')->limit(10)->get(),
        ];
    }
}

