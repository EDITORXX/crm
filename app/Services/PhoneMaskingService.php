<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\User;
use App\Helpers\PhoneHelper;
use Illuminate\Support\Facades\DB;

/**
 * Phone Masking Service
 * 
 * Handles phone number masking based on user roles and permissions.
 * Logs phone view events for audit trail.
 */
class PhoneMaskingService
{
    /**
     * Get masked phone number for display.
     * 
     * @param Customer $customer
     * @param User|null $viewer
     * @return string Masked or full phone number
     */
    public function getMaskedPhone(Customer $customer, ?User $viewer = null): string
    {
        if (!$viewer) {
            $viewer = auth()->user();
        }
        
        if (!$viewer) {
            return $this->maskPhone($customer->client_contact_number);
        }
        
        // Check if viewer can see full number
        if ($this->canViewFullPhone($customer, $viewer)) {
            // Log phone view
            $this->logPhoneView($customer->id, $viewer->id);
            return $customer->client_contact_number;
        }
        
        return $this->maskPhone($customer->client_contact_number);
    }
    
    /**
     * Check if user can view full phone number.
     * 
     * @param Customer $customer
     * @param User $viewer
     * @return bool
     */
    protected function canViewFullPhone(Customer $customer, User $viewer): bool
    {
        // Admin can always see full number
        if ($viewer->isAdmin()) {
            return true;
        }
        
        // CRM can see full number (configurable)
        if ($viewer->isCrm()) {
            return true; // Can be made configurable
        }
        
        // Assigned broker can see full number
        if ($customer->broker_id && $viewer->broker_id === $customer->broker_id) {
            return true;
        }
        
        // Assigned employee can see full number
        if ($customer->employee_id && $viewer->id === $customer->employee_id) {
            return true;
        }
        
        // Assigned manager can see full number
        if ($customer->assigned_manager_id === $viewer->id) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Mask phone number.
     * 
     * @param string $phone
     * @return string Masked phone
     */
    protected function maskPhone(string $phone): string
    {
        if (empty($phone)) {
            return '';
        }
        
        $normalized = PhoneHelper::normalize($phone);
        $length = strlen($normalized);
        
        if ($length <= 7) {
            return str_repeat('*', $length);
        }
        
        // Show country code if present, mask rest
        if ($length > 10) {
            $countryCode = substr($normalized, 0, $length - 10);
            $last4 = substr($normalized, -4);
            return '+' . $countryCode . ' ' . str_repeat('*', 6) . $last4;
        }
        
        // Show last 4 digits
        $last4 = substr($normalized, -4);
        return str_repeat('*', $length - 4) . $last4;
    }
    
    /**
     * Log phone view event.
     * 
     * @param int $customerId
     * @param int $userId
     * @return void
     */
    protected function logPhoneView(int $customerId, int $userId): void
    {
        $customer = Customer::find($customerId);
        if (!$customer) {
            return;
        }
        
        $log = $customer->phone_view_log ?? [];
        $log[] = [
            'user_id' => $userId,
            'user_name' => auth()->user()->username ?? 'Unknown',
            'viewed_at' => now()->toIso8601String(),
        ];
        
        // Keep only last 50 entries
        if (count($log) > 50) {
            $log = array_slice($log, -50);
        }
        
        $customer->update(['phone_view_log' => $log]);
    }
}

