<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\LeadService;
use App\Services\LockInService;
use App\Http\Requests\LeadRequest;
use Illuminate\Http\Request;

/**
 * Lead Controller
 * 
 * Handles all CRUD operations for leads (customers).
 * Uses LeadService for business logic.
 * 
 * Routes:
 * - GET /leads - List all leads
 * - GET /leads/create - Show create form
 * - POST /leads - Store new lead
 * - GET /leads/{id} - Show lead details
 * - GET /leads/{id}/edit - Show edit form
 * - PUT/PATCH /leads/{id} - Update lead
 * - DELETE /leads/{id} - Delete lead
 */
class LeadController extends Controller
{
    protected $leadService;
    protected $lockInService;

    /**
     * Constructor - inject services.
     * 
     * @param LeadService $leadService
     * @param LockInService $lockInService
     */
    public function __construct(LeadService $leadService, LockInService $lockInService)
    {
        $this->leadService = $leadService;
        $this->lockInService = $lockInService;
    }

    /**
     * Display a listing of leads.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $filters = [
            'status' => $request->get('status'),
            'broker_id' => $request->get('broker_id'),
            'search' => $request->get('search'),
            'is_duplicate' => $request->get('is_duplicate'),
            'is_direct_visit' => $request->get('is_direct_visit'),
        ];

        $leads = $this->leadService->getLeads($filters, 15, $user);

        return view('leads.index', [
            'leads' => $leads,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new lead.
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Store a newly created lead.
     * 
     * @param LeadRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LeadRequest $request)
    {
        try {
            $lead = $this->leadService->create($request->validated(), auth()->id());

            return redirect()->route('leads.index')
                ->with('success', 'Lead created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create lead: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $lead = Customer::with(['broker', 'employee', 'submittedBy', 'statusHistory' => function($query) {
            $query->orderBy('created_at', 'desc')->with('createdBy');
        }, 'duplicateOf', 'lockInAudits'])
            ->findOrFail($id);
        $user = auth()->user();
        
        // Check if user can view this lead
        $policy = new \App\Policies\CustomerPolicy();
        if (!$policy->view($user, $lead)) {
            abort(403, 'You do not have permission to view this lead.');
        }

        // Return JSON if API request
        if (request()->wantsJson() || request()->is('api/*') || request()->header('Accept') === 'application/json') {
            return response()->json([
                'id' => $lead->id,
                'client_name' => $lead->client_name,
                'client_contact_number' => $lead->client_contact_number,
                'registration_type' => $lead->registration_type,
                'occupation' => $lead->occupation,
                'current_living_city' => $lead->current_living_city,
                'visit_date' => $lead->visit_date?->format('Y-m-d'),
                'preferred_size' => $lead->preferred_size,
                'client_budget' => $lead->client_budget ? (float)$lead->client_budget : null,
                'budget_currency' => $lead->budget_currency,
                'status' => $lead->status,
                'broker' => $lead->broker ? ['company_name' => $lead->broker->company_name] : null,
                'employee' => $lead->employee ? ['employee_name' => $lead->employee->employee_name] : null,
            ]);
        }

        return view('leads.show', ['lead' => $lead]);
    }

    /**
     * Show the form for editing the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $lead = Customer::findOrFail($id);

        return view('leads.edit', ['lead' => $lead]);
    }

    /**
     * Update the specified lead.
     * 
     * @param LeadRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(LeadRequest $request, $id)
    {
        try {
            $lead = $this->leadService->update($id, $request->validated());

            return redirect()->route('leads.index')
                ->with('success', 'Lead updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update lead: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified lead.
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $this->leadService->delete($id);

            return redirect()->route('leads.index')
                ->with('success', 'Lead deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete lead: ' . $e->getMessage()]);
        }
    }

    /**
     * Update lead status.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        try {
            $this->leadService->updateStatus(
                $id,
                $request->status,
                $request->notes,
                auth()->id()
            );

            return back()->with('success', 'Status updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }

    /**
     * Force unlock a lead.
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function forceUnlock(Request $request, $id)
    {
        $request->validate([
            'justification' => 'required|string|min:10|max:500',
        ]);

        try {
            $customer = Customer::findOrFail($id);
            
            // Check if locked
            if (!$customer->isLocked()) {
                return back()->withErrors(['error' => 'This lead is not currently locked.']);
            }
            
            $this->lockInService->forceUnlock(
                $customer,
                auth()->user(),
                $request->justification
            );

            return back()->with('success', 'Lead unlocked successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Check if lead can be reassigned.
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkReassignPermission($id)
    {
        try {
            $customer = Customer::findOrFail($id);
            $result = $this->lockInService->canReassign($customer, auth()->user());
            
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'allowed' => false,
                'reason' => $e->getMessage(),
            ], 500);
        }
    }
}

