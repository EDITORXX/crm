@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Dashboard</h1>
            <p class="text-muted">Welcome, {{ auth()->user()->username }} ({{ ucfirst(auth()->user()->role) }})</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Leads</h5>
                    <h2 class="text-primary">{{ $data['total_leads'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        
        @if(auth()->user()->isBroker())
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Today's Leads</h5>
                        <h2 class="text-info">{{ $data['today_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New Leads</h5>
                        <h2 class="text-info">{{ $data['new_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        @endif
        
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">In Progress</h5>
                    <h2 class="text-warning">{{ $data['in_progress_leads'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <h2 class="text-success">{{ $data['completed_leads'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->isBroker())
        <!-- Broker Specific Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New</h5>
                        <h2 class="text-info">{{ $data['new_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Follow-up</h5>
                        <h2 class="text-warning">{{ $data['follow_up_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Visit Done</h5>
                        <h2 class="text-primary">{{ $data['visit_done_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Booking</h5>
                        <h2 class="text-success">{{ $data['booking_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Won</h5>
                        <h2 class="text-success">{{ $data['won_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Lost</h5>
                        <h2 class="text-danger">{{ $data['lost_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Active Customers</h5>
                        <h2 class="text-success">{{ $data['active_customers'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Employees</h5>
                        <h2 class="text-primary">{{ $data['total_employees'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($data['broker']) && $data['broker'])
            <!-- Broker Info Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">My Broker Profile</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Company:</strong> {{ $data['broker']->company_name }}<br>
                                    <strong>Type:</strong> {{ ucfirst($data['broker']->registration_type) }}<br>
                                    <strong>Contact:</strong> {{ $data['broker']->contact_number }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Status:</strong> 
                                    @if($data['broker']->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($data['broker']->status === 'inactive')
                                        <span class="badge bg-secondary">Inactive</span>
                                    @else
                                        <span class="badge bg-danger">Suspended</span>
                                    @endif
                                    <br>
                                    <strong>Verification:</strong> 
                                    @if($data['broker']->verification_status === 'verified')
                                        <span class="badge bg-success">Verified</span>
                                    @elseif($data['broker']->verification_status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                    <br>
                                    @if($data['broker']->assignedManager)
                                        <strong>Manager:</strong> {{ $data['broker']->assignedManager->username }}
                                    @endif
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('brokers.show', $data['broker']->id) }}" class="btn btn-outline-primary">
                                    View Full Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    @if(auth()->user()->isAdmin())
        <!-- Admin Specific Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Brokers</h5>
                        <h2 class="text-primary">{{ $data['total_brokers'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pending Brokers</h5>
                        <h2 class="text-warning">{{ $data['pending_brokers'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Verified Brokers</h5>
                        <h2 class="text-success">{{ $data['verified_brokers'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Duplicate Leads</h5>
                        <h2 class="text-danger">{{ $data['duplicate_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Recent Leads -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Leads</h5>
                    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    @if(isset($data['recent_leads']) && $data['recent_leads']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client Name</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['recent_leads'] as $lead)
                                        <tr>
                                            <td>{{ $lead->id }}</td>
                                            <td>{{ $lead->client_name }}</td>
                                            <td>{{ $lead->client_contact_number }}</td>
                                            <td>
                                                <span class="badge bg-{{ $lead->status === 'new' ? 'info' : ($lead->status === 'completed' ? 'success' : 'warning') }}">
                                                    {{ ucfirst($lead->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $lead->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">No recent leads found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

