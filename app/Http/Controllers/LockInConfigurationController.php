<?php

namespace App\Http\Controllers;

use App\Services\LockInConfigurationService;
use Illuminate\Http\Request;

/**
 * Lock-In Configuration Controller
 * 
 * Handles admin settings for lock-in system.
 */
class LockInConfigurationController extends Controller
{
    protected $configService;

    public function __construct(LockInConfigurationService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * Show global lock-in settings.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $globalConfig = $this->configService->getGlobalConfiguration();
        
        return view('lockin.settings', [
            'config' => $globalConfig,
        ]);
    }

    /**
     * Update global lock-in settings.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'lock_duration_days' => 'required|integer|min:0|max:365',
            'start_trigger' => 'required|in:creation,first_contact,booking',
            'allow_broker_override' => 'nullable|boolean',
            'allow_associate_override' => 'nullable|boolean',
            'notification_lead_times' => 'nullable|array',
            'notification_lead_times.*' => 'integer|min:0|max:30',
            'allowed_override_roles' => 'nullable|array',
            'allowed_override_roles.*' => 'string|in:admin,manager,crm',
            'merge_behavior' => 'required|in:prefer_longer,prefer_target,manual',
            'timezone' => 'required|string|max:50',
        ]);

        try {
            $this->configService->updateGlobalConfiguration($request->all());

            return back()->with('success', 'Lock-in settings updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}

