<?php

namespace App\Policies;

use App\Models\Broker;
use App\Models\User;
use App\Models\ManagerBrokerAssignment;

class BrokerPolicy
{
    /**
     * Determine if user can view any brokers.
     */
    public function viewAny(User $user): bool
    {
        // Admin and CRM can view all
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view assigned brokers
        if ($user->isManager()) {
            return true;
        }
        
        // Broker can view only their own
        if ($user->isBroker()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can view the broker.
     */
    public function view(User $user, Broker $broker): bool
    {
        // Admin and CRM can view all
        if ($user->isAdmin() || $user->isCrm()) {
            return true;
        }
        
        // Manager can view only assigned brokers
        if ($user->isManager()) {
            return ManagerBrokerAssignment::where('manager_id', $user->id)
                ->where('broker_id', $broker->id)
                ->exists();
        }
        
        // Broker can view only their own
        if ($user->isBroker() && $user->broker_id === $broker->id) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine if user can create brokers.
     */
    public function create(User $user): bool
    {
        // Only Admin can create brokers
        return $user->isAdmin();
    }

    /**
     * Determine if user can update the broker.
     */
    public function update(User $user, Broker $broker): bool
    {
        // Only Admin can update brokers
        return $user->isAdmin();
    }

    /**
     * Determine if user can delete the broker.
     */
    public function delete(User $user, Broker $broker): bool
    {
        // Only Admin can delete brokers
        return $user->isAdmin();
    }

    /**
     * Determine if user can assign manager to broker.
     */
    public function assignManager(User $user, Broker $broker): bool
    {
        // Only Admin can assign managers
        return $user->isAdmin();
    }

    /**
     * Determine if user can verify broker.
     */
    public function verify(User $user, Broker $broker): bool
    {
        // Only Admin can verify brokers
        return $user->isAdmin();
    }
}
