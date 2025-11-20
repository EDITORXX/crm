@extends('layouts.app')

@section('title', 'Leads')

@push('styles')
<style>
    :root {
        --dark-bg: #1a1a1a;
        --dark-card: #2d2d2d;
        --dark-border: #404040;
        --dark-text: #ffffff;
        --accent-red: #D22027;
        --accent-red-hover: #B01D23;
        --status-new: #ffc107;
        --status-follow-up: #17a2b8;
        --status-visit-done: #28a745;
        --status-negotiation: #ff9800;
    }

    body.dark-mode {
        background: var(--dark-bg) !important;
        color: var(--dark-text) !important;
    }

    .dark-mode-toggle {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 8px 15px;
        border-radius: 25px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    body.dark-mode .dark-mode-toggle {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .dark-mode-toggle label {
        color: #333;
        margin: 0;
        font-size: 14px;
        cursor: pointer;
    }

    body.dark-mode .dark-mode-toggle label {
        color: var(--dark-text);
    }

    .dark-mode-toggle .form-switch {
        margin: 0;
    }

    .dark-mode-toggle .form-check-input {
        width: 50px;
        height: 25px;
        cursor: pointer;
    }

    .dark-mode-toggle .form-check-input:checked {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
    }

    .leads-container {
        padding: 20px;
        min-height: auto;
        overflow: visible;
    }

    body {
        overflow-x: hidden;
    }

    .leads-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .leads-header {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .leads-header h1 {
        color: #333;
        margin: 0;
    }

    body.dark-mode .leads-header h1 {
        color: var(--dark-text);
    }

    .filters-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .filters-section {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .filters-section .form-control,
    .filters-section .form-select {
        background: white;
        border: 1px solid #ddd;
        color: #333;
    }

    body.dark-mode .filters-section .form-control,
    body.dark-mode .filters-section .form-select {
        background: var(--dark-bg);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
    }

    .filters-section .form-label {
        color: #333;
    }

    body.dark-mode .filters-section .form-label {
        color: var(--dark-text);
    }

    .leads-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .lead-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    body.dark-mode .lead-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
    }

    .lead-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(210, 32, 39, 0.3);
        border-color: var(--accent-red);
    }

    .lead-card.highlighted {
        background: rgba(210, 32, 39, 0.1);
        border: 2px solid var(--accent-red);
    }

    .lead-card .field-label {
        color: var(--accent-red);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .lead-card .field-value {
        color: #333;
        font-size: 16px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    body.dark-mode .lead-card .field-value {
        color: var(--dark-text);
    }

    .lead-card .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-badge.new {
        background: var(--status-new);
        color: #000;
    }

    .status-badge.follow-up {
        background: var(--status-follow-up);
        color: #fff;
    }

    .status-badge.visit-done {
        background: var(--status-visit-done);
        color: #fff;
    }

    .status-badge.negotiation {
        background: var(--status-negotiation);
        color: #fff;
    }

    .status-badge.in-progress {
        background: #17a2b8;
        color: #fff;
    }

    .status-badge.completed {
        background: #28a745;
        color: #fff;
    }

    .lead-card .divider {
        height: 1px;
        background: rgba(0, 0, 0, 0.1);
        margin: 15px 0;
    }

    body.dark-mode .lead-card .divider {
        background: rgba(255, 255, 255, 0.1);
    }

    .btn-view-more {
        background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-hover) 100%);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        width: 100%;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-view-more:hover {
        background: linear-gradient(135deg, var(--accent-red-hover) 0%, var(--accent-red) 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(210, 32, 39, 0.4);
    }

    /* Dark Mode Modal */
    .dark-mode .modal-content {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
    }

    .dark-mode .modal-header {
        background: var(--accent-red);
        border-bottom: none;
        border-radius: 10px 10px 0 0;
    }

    .dark-mode .modal-header .modal-title {
        color: white;
        font-weight: 700;
    }

    .dark-mode .modal-header .btn-close {
        filter: invert(1);
    }

    .dark-mode .modal-body {
        background: var(--dark-card);
    }

    .dark-mode .info-field {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--dark-border);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
    }

    .dark-mode .info-field-label {
        color: var(--accent-red);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .dark-mode .info-field-value {
        color: var(--dark-text);
        font-size: 16px;
        font-weight: 500;
    }

    .dark-mode .lead-info-section {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .dark-mode .lead-info-section h5 {
        color: var(--dark-text);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dark-mode .status-tag {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        background: var(--status-new);
        color: #000;
    }

    .dark-mode .btn-close-modal {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        color: var(--dark-text);
        padding: 10px 30px;
        border-radius: 8px;
    }

    .dark-mode .btn-close-modal:hover {
        background: var(--dark-bg);
        border-color: var(--accent-red);
    }

    /* Pagination Dark Mode */
    .dark-mode .pagination .page-link {
        background: var(--dark-card);
        border-color: var(--dark-border);
        color: var(--dark-text);
    }

    .dark-mode .pagination .page-link:hover {
        background: var(--accent-red);
        border-color: var(--accent-red);
        color: white;
    }

    .dark-mode .pagination .page-item.active .page-link {
        background: var(--accent-red);
        border-color: var(--accent-red);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--dark-text);
    }

    .empty-state i {
        font-size: 64px;
        color: var(--accent-red);
        margin-bottom: 20px;
    }

    /* Fix for any overflow or extra content */
    html, body {
        overflow-x: hidden;
        max-width: 100%;
    }

    .container-fluid {
        overflow-x: hidden;
    }

    main {
        overflow-x: hidden;
        position: relative;
    }

    /* Remove any pseudo-elements that might create arrows */
    *::before,
    *::after {
        box-sizing: border-box;
    }

    /* Hide any unwanted decorative elements */
    .leads-container::after,
    .leads-container::before,
    .leads-grid::after,
    .leads-grid::before {
        display: none !important;
        content: none !important;
    }

    /* Ensure pagination doesn't create extra shapes */
    .pagination {
        margin: 20px 0;
        justify-content: center;
        position: relative;
    }

    .pagination .page-link {
        border-radius: 5px;
        margin: 0 2px;
        text-decoration: none;
    }

    /* Hide any large decorative arrows or SVG elements */
    .pagination::before,
    .pagination::after,
    .pagination > *::before,
    .pagination > *::after {
        display: none !important;
        content: none !important;
    }

    /* Hide any SVG arrows that might be rendered */
    .pagination svg,
    .pagination path,
    .pagination polygon {
        display: none !important;
    }

    /* Ensure pagination container doesn't overflow */
    .pagination-wrapper {
        overflow: hidden;
        position: relative;
        max-width: 100%;
    }

    /* Hide any large arrow shapes outside pagination */
    body > svg,
    body > path,
    main > svg,
    main > path,
    .container-fluid > svg,
    .container-fluid > path {
        display: none !important;
    }

    /* Prevent any overflow creating visual artifacts */
    .leads-container {
        position: relative;
        z-index: 1;
    }

    /* Ensure footer doesn't have extra elements */
    footer::before,
    footer::after {
        display: none !important;
        content: none !important;
    }

    /* Hide any large decorative arrows or SVG elements outside pagination */
    body > svg:not(.navbar svg):not(.pagination svg),
    body > path:not(.navbar path):not(.pagination path),
    main > svg:not(.pagination svg),
    main > path:not(.pagination path),
    .container-fluid > svg:not(.pagination svg),
    .container-fluid > path:not(.pagination path) {
        display: none !important;
        visibility: hidden !important;
    }

    /* Specifically hide large SVG elements that might be arrows */
    svg[width][height]:not(.navbar svg):not(.pagination svg):not(.bi) {
        max-width: 50px !important;
        max-height: 50px !important;
        overflow: hidden !important;
    }

    /* Hide any elements with large dimensions that might be arrows */
    *[style*="width: 100px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="width: 200px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="height: 100px"]:not(.lead-card):not(.pagination *):not(.btn),
    *[style*="height: 200px"]:not(.lead-card):not(.pagination *):not(.btn) {
        display: none !important;
    }

    /* Ensure no overflow creates visual artifacts */
    .leads-container {
        overflow: hidden;
        position: relative;
    }

    /* Hide any pseudo-elements creating arrows in pagination wrapper */
    .pagination-wrapper::before,
    .pagination-wrapper::after {
        display: none !important;
        content: none !important;
    }

    /* Ensure pagination only shows text links, no large icons */
    .pagination .page-link i,
    .pagination .page-link svg {
        font-size: 14px !important;
        width: 14px !important;
        height: 14px !important;
    }
</style>
@endpush

@section('content')
<div class="leads-container">
    <!-- Dark Mode Toggle -->
    <div class="dark-mode-toggle">
        <label for="darkModeToggle">Light</label>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="darkModeToggle" onchange="toggleDarkMode()">
        </div>
        <label for="darkModeToggle">Dark</label>
    </div>

    <!-- Header -->
    <div class="leads-header">
        <h1>Leads</h1>
        <a href="{{ route('leads.create') }}" class="btn btn-primary" style="background: var(--accent-red); border: none;">
            <i class="bi bi-plus-circle"></i> Add New Lead
        </a>
    </div>

    <!-- Filters -->
    <div class="filters-section">
        <form method="GET" action="{{ route('leads.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, Phone, Employee">
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="new" {{ ($filters['status'] ?? '') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="follow-up" {{ ($filters['status'] ?? '') === 'follow-up' ? 'selected' : '' }}>Follow-up</option>
                    <option value="visit-done" {{ ($filters['status'] ?? '') === 'visit-done' ? 'selected' : '' }}>Visit Done</option>
                    <option value="negotiation" {{ ($filters['status'] ?? '') === 'negotiation' ? 'selected' : '' }}>Negotiation</option>
                    <option value="in-progress" {{ ($filters['status'] ?? '') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ ($filters['status'] ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="is_duplicate" class="form-select">
                    <option value="">All</option>
                    <option value="0" {{ ($filters['is_duplicate'] ?? '') === '0' ? 'selected' : '' }}>Not Duplicate</option>
                    <option value="1" {{ ($filters['is_duplicate'] ?? '') === '1' ? 'selected' : '' }}>Duplicate</option>
                </select>
            </div>
            
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2" style="background: var(--accent-red); border: none;">Filter</button>
                <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <!-- Leads Grid -->
    @if($leads->count() > 0)
        <div class="leads-grid">
            @foreach($leads as $lead)
                <div class="lead-card" data-href="{{ route('leads.show', $lead->id) }}" style="cursor: pointer;">
                    <div class="field-label">CUSTOMER NAME</div>
                    <div class="field-value">{{ $lead->client_name }}</div>

                    <div class="field-label">EMPLOYEE NAME</div>
                    <div class="field-value">{{ $lead->employee->employee_name ?? 'N/A' }}</div>

                    <div class="field-label">BUDGET</div>
                    <div class="field-value">
                        @if($lead->client_budget)
                            @php
                                $budget = (float)$lead->client_budget;
                                $currency = $lead->budget_currency ?? 'lakhs';
                                // Format with Indian number system
                                $formatted = number_format($budget, 0, '.', ',');
                            @endphp
                            ₹{{ $formatted }}
                        @else
                            N/A
                        @endif
                    </div>

                    <div class="field-label">STATUS</div>
                    <div class="field-value">
                        <span class="status-badge {{ str_replace('_', '-', $lead->status) }}">
                            {{ ucfirst(str_replace('-', ' ', $lead->status)) }}
                        </span>
                    </div>

                    <div class="divider"></div>

                    <a href="{{ route('leads.show', $lead->id) }}" class="btn-view-more" onclick="event.stopPropagation();">
                        View More
                    </a>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-4 pagination-wrapper">
            {{ $leads->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No leads found</h3>
            <p>Try adjusting your filters or add a new lead.</p>
        </div>
    @endif
</div>


@push('scripts')
<script>
    // Dark Mode Toggle
    function toggleDarkMode() {
        const toggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        if (toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    }

    // Load dark mode preference
    document.addEventListener('DOMContentLoaded', function() {
        const darkMode = localStorage.getItem('darkMode');
        const toggle = document.getElementById('darkModeToggle');
        
        if (darkMode === 'enabled') {
            toggle.checked = true;
            document.body.classList.add('dark-mode');
        }

        // Handle lead card clicks
        document.querySelectorAll('.lead-card[data-href]').forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't navigate if clicking on the View More button
                if (!e.target.closest('.btn-view-more')) {
                    window.location.href = this.dataset.href;
                }
            });
        });
    });

</script>
@endpush
@endsection
