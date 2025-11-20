<?php

namespace App\Services;

use App\Models\LeadLockInConfiguration;
use Illuminate\Support\Facades\DB;

/**
 * Lock-In Configuration Service
 * 
 * Manages lock-in settings at global, broker, and associate levels.
 */
class LockInConfigurationService
{
    /**
     * Get or create global configuration.
     * 
     * @return LeadLockInConfiguration
     */
    public function getGlobalConfiguration(): LeadLockInConfiguration
    {
        return LeadLockInConfiguration::firstOrCreate(
            ['level' => 'global'],
            [
                'lock_duration_days' => 30,
                'start_trigger' => 'creation',
                'allow_broker_override' => true,
                'allow_associate_override' => true,
                'notification_lead_times' => [7, 3, 1],
                'allowed_override_roles' => ['admin'],
                'merge_behavior' => 'prefer_longer',
                'timezone' => 'UTC',
                'is_active' => true,
            ]
        );
    }

    /**
     * Update global configuration.
     * 
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateGlobalConfiguration(array $data): LeadLockInConfiguration
    {
        $config = $this->getGlobalConfiguration();
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $config->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $config->start_trigger,
            'allow_broker_override' => $data['allow_broker_override'] ?? $config->allow_broker_override,
            'allow_associate_override' => $data['allow_associate_override'] ?? $config->allow_associate_override,
            'notification_lead_times' => $data['notification_lead_times'] ?? $config->notification_lead_times,
            'allowed_override_roles' => $data['allowed_override_roles'] ?? $config->allowed_override_roles,
            'merge_behavior' => $data['merge_behavior'] ?? $config->merge_behavior,
            'timezone' => $data['timezone'] ?? $config->timezone,
        ]);
        
        return $config->fresh();
    }

    /**
     * Get or create broker configuration.
     * 
     * @param int $brokerId
     * @return LeadLockInConfiguration
     */
    public function getBrokerConfiguration(int $brokerId): LeadLockInConfiguration
    {
        return LeadLockInConfiguration::firstOrCreate(
            [
                'level' => 'broker',
                'broker_id' => $brokerId,
            ],
            [
                'lock_duration_days' => 30,
                'start_trigger' => 'creation',
                'is_active' => true,
            ]
        );
    }

    /**
     * Update broker configuration.
     * 
     * @param int $brokerId
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateBrokerConfiguration(int $brokerId, array $data): LeadLockInConfiguration
    {
        $config = $this->getBrokerConfiguration($brokerId);
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $config->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $config->start_trigger,
        ]);
        
        return $config->fresh();
    }

    /**
     * Get or create associate configuration.
     * 
     * @param int $associateId
     * @return LeadLockInConfiguration
     */
    public function getAssociateConfiguration(int $associateId): LeadLockInConfiguration
    {
        return LeadLockInConfiguration::firstOrCreate(
            [
                'level' => 'associate',
                'associate_id' => $associateId,
            ],
            [
                'lock_duration_days' => 30,
                'start_trigger' => 'creation',
                'is_active' => true,
            ]
        );
    }

    /**
     * Update associate configuration.
     * 
     * @param int $associateId
     * @param array $data
     * @return LeadLockInConfiguration
     */
    public function updateAssociateConfiguration(int $associateId, array $data): LeadLockInConfiguration
    {
        $config = $this->getAssociateConfiguration($associateId);
        
        $config->update([
            'lock_duration_days' => $data['lock_duration_days'] ?? $config->lock_duration_days,
            'start_trigger' => $data['start_trigger'] ?? $config->start_trigger,
        ]);
        
        return $config->fresh();
    }
}

