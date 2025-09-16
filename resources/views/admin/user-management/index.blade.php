@extends('admin.layouts.app')

@php
$activeRoute = 'admin.users';
@endphp

@section('title', 'User Management')

@section('content')
<style>
    /* User Management page styles */
    .users-section {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02), 0 8px 20px rgba(12, 53, 36, 0.05);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .section-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: var(--text);
    }

    .section-controls {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 8px 12px;
        border: 2px solid #d1d5db;
        border-radius: 8px;
        background: var(--surface);
        font-family: inherit;
        font-size: 14px;
        color: var(--text);
        min-width: 140px;
    }

    .filter-select:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .add-btn {
        background: #ee6d04;
        color: white;
        border: 2px solid #ee6d04;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(238, 109, 4, 0.2);
    }

    .add-btn:hover {
        background: #d55a03;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(238, 109, 4, 0.3);
        text-decoration: none;
    }

    .users-table-container {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 70vh;
        border-radius: 8px;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .users-table th {
        background: #f8fafb;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: var(--muted);
        border-left: none;
        border-right: none;
        border-top: none;
        border-bottom: 2px solid #9ca3af;
    }

    .users-table td {
        padding: 16px 12px;
        border-left: none;
        border-right: none;
        border-top: none;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--accent);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        flex-shrink: 0;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-details h4 {
        margin: 0 0 4px 0;
        font-weight: 600;
        color: var(--text);
    }

    .user-role {
        color: var(--muted);
        font-size: 12px;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .status-active {
        background: #e7f6ef;
        color: #148a3f;
    }

    .status-inactive {
        background: #fdeaea;
        color: #d64545;
    }

    .status-blocked {
        background: #fff4e6;
        color: #ff8a00;
    }

    .status-deleted {
        background: #fdeaea;
        color: #d64545;
    }

    .user-type-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        border: 1px solid #ffe4b3;
    }

    .user-type-admin {
        background: #fff4e6;
        color: var(--brand);
    }

    .user-type-customer {
        background: #e7f6ef;
        color: #148a3f;
    }

    .actions-buttons {
        display: flex;
        gap: 8px;
    }

    .action-btn {
        background: none;
        border: none;
        color: var(--muted);
        cursor: pointer;
        padding: 6px 8px;
        border-radius: 4px;
        font-size: 12px;
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        background: #f0f4f6;
        color: var(--text);
    }

    .action-btn.view {
        color: #3a7bff;
    }

    .action-btn.edit {
        color: var(--brand);
    }

    .action-btn.block {
        color: #ff8a00;
    }

    .action-btn.unblock {
        color: #148a3f;
    }

    .action-btn.delete {
        color: #d64545;
    }

    /* Modal styles */
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        z-index: 9999;
        padding: 20px;
        align-items: flex-start;
        justify-content: center;
        overflow-y: auto;
        pointer-events: auto;
    }

    .modal-dialog {
        max-width: 600px;
        width: 100%;
        margin: 20px auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        pointer-events: auto;
        z-index: 10000;
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-weight: 700;
        font-size: 18px;
        color: var(--text);
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: var(--muted);
    }

    .modal-body {
        padding: 20px;
        flex: 1;
        overflow-y: auto;
    }

    .modal-body.scrollable {
        max-height: 60vh;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #ccc transparent;
    }

    .modal-body.scrollable::-webkit-scrollbar {
        width: 6px;
    }

    .modal-body.scrollable::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .modal-body.scrollable::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    .modal-body.scrollable::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    .form-grid {
        display: grid;
        gap: 16px;
    }

    .form-row {
        display: grid;
        gap: 6px;
    }

    .form-row.half {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        align-items: start;
    }
    
    .form-row.half > div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text);
        font-size: 14px;
    }

    .form-input,
    .form-select,
    .form-textarea {
        padding: 10px 12px;
        border: 2px solid #d1d5db;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        color: var(--text);
        background: white;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .modal-footer {
        padding: 16px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #fbfdfc;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        font-size: 14px;
        border: 2px solid #d1d5db;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
    }

    .btn-secondary {
        background: white;
        color: var(--text);
        border-color: #d1d5db;
    }

    .btn-secondary:hover {
        border-color: #9ca3af;
        background: #f9fafb;
        text-decoration: none;
    }

    .btn-primary {
        background: #ee6d04 !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 2px 4px rgba(238, 109, 4, 0.3);
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn-primary:hover {
        background: #d55a03 !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(238, 109, 4, 0.4);
        text-decoration: none;
    }

    .btn-danger {
        background: #dc2626;
        color: white;
        border-color: #dc2626;
    }

    .btn-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        text-decoration: none;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .users-table-container {
            max-height: 60vh;
        }
        
        .users-table {
            font-size: 13px;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            font-size: 13px;
        }
    }

    @media (max-width: 992px) {
        .section-header {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .section-controls {
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-select {
            min-width: 120px;
            flex: 1;
        }

        .add-btn {
            flex: 1;
            justify-content: center;
        }

        .users-table th:nth-child(5),
        .users-table td:nth-child(5) {
            display: none; /* Hide joined date on medium screens */
        }
    }

    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: stretch;
        }

        .section-controls {
            flex-direction: column;
            gap: 8px;
        }

        .filter-select,
        .add-btn {
            width: 100%;
            min-width: unset;
        }

        .users-table-container {
            max-height: 50vh;
            overflow-x: auto;
        }

        .users-table {
            font-size: 12px;
            min-width: 600px; /* Ensure table doesn't get too cramped */
        }

        .users-table th,
        .users-table td {
            padding: 8px 6px;
        }

        .user-info {
            gap: 8px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }

        .user-details h4 {
            font-size: 13px;
        }

        .user-role {
            font-size: 11px;
        }

        .actions-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .action-btn {
            padding: 4px 6px;
            font-size: 11px;
        }

        /* Hide less important columns on mobile */
        .users-table th:nth-child(3),
        .users-table td:nth-child(3) {
            display: none; /* Hide type column */
        }

        .users-table th:nth-child(5),
        .users-table td:nth-child(5) {
            display: none; /* Hide joined date */
        }
    }

    @media (max-width: 576px) {
        .users-section {
            padding: 16px;
            margin: 10px;
            border-radius: 8px;
        }

        .section-title {
            font-size: 20px;
        }

        .users-table {
            min-width: 500px;
        }

        .users-table th,
        .users-table td {
            padding: 6px 4px;
        }

        .user-info {
            gap: 6px;
        }

        .user-avatar {
            width: 28px;
            height: 28px;
            font-size: 11px;
        }

        .user-details h4 {
            font-size: 12px;
            margin-bottom: 2px;
        }

        .user-role {
            font-size: 10px;
        }

        .status-badge,
        .user-type-badge {
            font-size: 10px;
            padding: 2px 6px;
        }

        .action-btn {
            padding: 3px 5px;
            font-size: 10px;
        }

        /* Modal responsive adjustments */
        .modal {
            padding: 10px;
        }

        .modal-dialog {
            margin: 10px auto;
            max-width: calc(100vw - 20px);
        }

        .modal-header,
        .modal-body,
        .modal-footer {
            padding: 12px 16px;
        }

        .form-row.half {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .btn {
            padding: 8px 12px;
            font-size: 13px;
        }
    }

    /* Extra small screens */
    @media (max-width: 480px) {
        .users-table {
            min-width: 450px;
        }

        /* Stack contact info vertically */
        .users-table td:nth-child(2) {
            font-size: 11px;
        }

        .users-table td:nth-child(2) .user-role {
            font-size: 9px;
        }

        /* Make actions more compact */
        .actions-buttons {
            min-width: 80px;
        }

        .action-btn {
            padding: 2px 4px;
            font-size: 9px;
        }

        .action-btn i {
            font-size: 10px;
        }
    }

    /* Print styles */
    @media print {
        .section-controls,
        .actions-buttons,
        .modal {
            display: none !important;
        }

        .users-section {
            box-shadow: none;
            border: 1px solid #000;
        }

        .users-table {
            font-size: 12px;
        }

        .users-table th,
        .users-table td {
            border: 1px solid #000 !important;
            padding: 8px !important;
        }

        .status-badge,
        .user-type-badge {
            border: 1px solid #000;
            background: transparent !important;
            color: #000 !important;
        }
    }
</style>

<section class="users-section section-content">
    <div class="section-header">
        <h1 class="section-title">User Management</h1>
        <div class="section-controls">
            <select id="userTypeFilter" class="filter-select">
                <option value="">All Types</option>
                <option value="customer" {{ request('user_type') == 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="admin" {{ request('user_type') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            <select id="statusFilter" class="filter-select">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
                <option value="deleted" {{ request('status') == 'deleted' ? 'selected' : '' }}>Deleted</option>
            </select>
            <input type="text" id="searchInput" class="filter-select" placeholder="Search users..." 
                   value="{{ request('search') }}" style="min-width: 200px;">
            <button id="addUserBtn" class="add-btn">
                <i class="fa-solid fa-plus"></i>
                Add New User
            </button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="users-table-container">
        <table class="users-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="user-info">
                            <div class="user-details">
                                <h4>{{ $user->full_name }}</h4>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>{{ $user->email }}</div>
                    </td>
                    <td>
                        <span class="user-type-badge user-type-{{ $user->user_type }}">
                            {{ ucfirst($user->user_type) }}
                        </span>
                    </td>
                    <td>
                        @if($user->trashed())
                            <span class="status-badge status-deleted">Deleted</span>
                        @elseif($user->is_blocked)
                            <span class="status-badge status-blocked">Blocked</span>
                        @elseif($user->is_active)
                            <span class="status-badge status-active">Active</span>
                        @else
                            <span class="status-badge status-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="actions-buttons">
                            @if($user->trashed())
                                <button class="action-btn unblock" onclick="restoreUser({{ $user->id }})" title="Restore">
                                    <i class="fa-solid fa-undo"></i>
                                </button>
                                <button class="action-btn delete" onclick="forceDeleteUser({{ $user->id }})" title="Permanently Delete">
                                    <i class="fa-solid fa-trash-alt"></i>
                                </button>
                            @else
                                <button class="action-btn view" onclick="viewUser({{ $user->id }})" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <button class="action-btn edit" onclick="editUser({{ $user->id }})" title="Edit">
                                    <i class="fa-solid fa-edit"></i>
                                </button>
                                @if($user->is_blocked)
                                    <button class="action-btn unblock" onclick="unblockUser({{ $user->id }})" title="Unblock">
                                        <i class="fa-solid fa-unlock"></i>
                                    </button>
                                @else
                                    <button class="action-btn block" onclick="blockUser({{ $user->id }})" title="Block">
                                        <i class="fa-solid fa-lock"></i>
                                    </button>
                                @endif
                                <button class="action-btn delete" onclick="deleteUser({{ $user->id }})" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px;">
                        <div style="color: var(--muted);">
                            <i class="fa-solid fa-users" style="font-size: 48px; margin-bottom: 16px; opacity: 0.5;"></i>
                            <p>No users found matching your criteria.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination - Fixed at bottom -->
    @if($users->hasPages())
    <div class="pagination-fixed">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif

    <style>
    /* Target specific Tailwind classes used by Laravel pagination */
    .relative.inline-flex.items-center,
    nav[role="navigation"] .relative.inline-flex.items-center,
    nav .relative.inline-flex.items-center {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #6b7280 !important;
        text-decoration: none !important;
        padding: 8px 12px !important;
        margin: 0 2px !important;
        border-radius: 6px !important;
        font-weight: 500 !important;
        transition: color 0.2s ease !important;
    }
    
    /* Override dark mode classes specifically */
    .dark\\:bg-gray-800,
    .bg-white.dark\\:bg-gray-800,
    nav .dark\\:bg-gray-800,
    nav .bg-white {
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Hover states */
    .relative.inline-flex.items-center:hover,
    nav .relative.inline-flex.items-center:hover {
        color: #3b82f6 !important;
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Active/current page */
    span[aria-current="page"] .relative.inline-flex.items-center,
    nav span[aria-current="page"] .relative.inline-flex.items-center {
        background: transparent !important;
        background-color: transparent !important;
        color: #3b82f6 !important;
        font-weight: 700 !important;
    }
    
    /* Disabled states */
    span[aria-disabled="true"] .relative.inline-flex.items-center,
    nav span[aria-disabled="true"] .relative.inline-flex.items-center {
        color: #d1d5db !important;
        background: transparent !important;
        background-color: transparent !important;
        cursor: not-allowed !important;
    }
    
    /* Arrow buttons with SVG icons */
    a[rel="prev"] .relative.inline-flex.items-center,
    a[rel="next"] .relative.inline-flex.items-center,
    nav a[rel="prev"],
    nav a[rel="next"] {
        background: transparent !important;
        background-color: transparent !important;
        color: #6b7280 !important;
        font-weight: 600 !important;
    }
    
    a[rel="prev"]:hover,
    a[rel="next"]:hover,
    nav a[rel="prev"]:hover,
    nav a[rel="next"]:hover {
        color: #3b82f6 !important;
        background: transparent !important;
        background-color: transparent !important;
    }
    
    /* Fixed pagination at bottom */
    .pagination-fixed {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        border-top: 1px solid #e5e7eb;
        padding: 16px 20px;
        display: flex;
        justify-content: center;
        z-index: 1000;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .character-count {
        text-align: right;
        font-size: 12px;
        color: var(--muted);
        margin-top: 4px;
    }
    
    /* Add padding to main content to prevent overlap */
    .section-content {
        padding-bottom: 80px;
    }
    </style>
</section>

<!-- Add/Edit User Modal -->
<div id="userModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="userModalTitle">Add New User</h3>
            <button type="button" class="modal-close" onclick="closeUserModal()">&times;</button>
        </div>
        <div class="modal-body scrollable">
            <form id="userForm">
                @csrf
                <input type="hidden" id="userId" name="user_id">
                <div class="form-grid">
                    <div class="form-row half">
                        <div>
                            <label class="form-label">First Name *</label>
                            <input type="text" id="firstName" name="first_name" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Last Name *</label>
                            <input type="text" id="lastName" name="last_name" class="form-input" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <label class="form-label">Email *</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    <div class="form-row">
                        <label class="form-label">User Type *</label>
                        <select id="userType" name="user_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-row" id="passwordSection">
                        <label class="form-label">Password *</label>
                        <input type="password" id="password" name="password" class="form-input">
                        <small style="color: var(--muted); font-size: 12px;">Leave blank to keep current password (for edit)</small>
                    </div>
                    <div class="form-row">
                        <label class="form-label">Status</label>
                        <select id="isActive" name="is_active" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeUserModal()">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="saveUser()">
                <i class="fa-solid fa-save"></i>
                Save User
            </button>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div id="viewUserModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">User Details</h3>
            <button type="button" class="modal-close" onclick="closeViewUserModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div id="viewUserContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeViewUserModal()">Close</button>
        </div>
    </div>
</div>

<!-- Block User Modal -->
<div id="blockUserModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">Block User</h3>
            <button type="button" class="modal-close" onclick="closeBlockUserModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="blockUserForm">
                @csrf
                <input type="hidden" id="blockUserId" name="user_id">
                <div class="form-row">
                    <label class="form-label">Reason for blocking *</label>
                    <textarea id="blockReason" name="blocked_reason" class="form-textarea" rows="4" required 
                              placeholder="Please provide a reason for blocking this user..." maxlength="255"></textarea>
                    <div class="character-count">
                        <span id="blockReasonCount">0</span>/255 characters
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeBlockUserModal()">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmBlockUser()">
                <i class="fa-solid fa-lock"></i>
                Block User
            </button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteUserModal" class="modal">
    <div class="modal-dialog" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title">Confirm Delete</h3>
            <button type="button" class="modal-close" onclick="closeDeleteUserModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete this user?</p>
            <p style="color: var(--muted); font-size: 14px;">This action can be undone by restoring the user.</p>
            <input type="hidden" id="deleteUserId">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeDeleteUserModal()">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmDeleteUser()">
                <i class="fa-solid fa-trash"></i>
                Delete User
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const userTypeFilter = document.getElementById('userTypeFilter');
    const statusFilter = document.getElementById('statusFilter');
    const searchInput = document.getElementById('searchInput');
    const addUserBtn = document.getElementById('addUserBtn');

    // Filter change handlers
    function applyFilters() {
        const params = new URLSearchParams();
        
        if (userTypeFilter.value) params.set('user_type', userTypeFilter.value);
        if (statusFilter.value) params.set('status', statusFilter.value);
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        
        const url = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
        window.location.href = url;
    }

    userTypeFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    
    // Debounced search
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(applyFilters, 500);
    });

    // Add user button
    addUserBtn.addEventListener('click', function() {
        openUserModal();
    });
});

// Modal management
function openUserModal(userId = null) {
    const modal = document.getElementById('userModal');
    const title = document.getElementById('userModalTitle');
    const form = document.getElementById('userForm');
    const passwordSection = document.getElementById('passwordSection');
    
    // Reset form
    form.reset();
    document.getElementById('userId').value = '';
    
    if (userId) {
        title.textContent = 'Edit User';
        passwordSection.querySelector('small').style.display = 'block';
        loadUserData(userId);
    } else {
        title.textContent = 'Add New User';
        passwordSection.querySelector('small').style.display = 'none';
        document.getElementById('password').required = true;
    }
    
    modal.style.display = 'flex';
}

function closeUserModal() {
    document.getElementById('userModal').style.display = 'none';
}

function openViewUserModal(userId) {
    const modal = document.getElementById('viewUserModal');
    loadUserDetails(userId);
    modal.style.display = 'flex';
}

function closeViewUserModal() {
    document.getElementById('viewUserModal').style.display = 'none';
}

function openBlockUserModal(userId) {
    const modal = document.getElementById('blockUserModal');
    document.getElementById('blockUserId').value = userId;
    document.getElementById('blockReason').value = '';
    modal.style.display = 'flex';
}

function closeBlockUserModal() {
    document.getElementById('blockUserModal').style.display = 'none';
}

function openDeleteUserModal(userId) {
    const modal = document.getElementById('deleteUserModal');
    document.getElementById('deleteUserId').value = userId;
    modal.style.display = 'flex';
}

function closeDeleteUserModal() {
    document.getElementById('deleteUserModal').style.display = 'none';
}

// User operations
function addUser() {
    openUserModal();
}

function editUser(userId) {
    openUserModal(userId);
}

function viewUser(userId) {
    openViewUserModal(userId);
}

function blockUser(userId) {
    openBlockUserModal(userId);
}

function deleteUser(userId) {
    openDeleteUserModal(userId);
}

// Load user data for editing
function loadUserData(userId) {
    fetch(`/admin/users/${userId}/edit`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const user = data.user;
            document.getElementById('userId').value = user.id;
            document.getElementById('firstName').value = user.first_name || '';
            document.getElementById('lastName').value = user.last_name || '';
            document.getElementById('email').value = user.email || '';
            document.getElementById('userType').value = user.user_type || '';
            document.getElementById('isActive').value = user.is_active ? '1' : '0';
            document.getElementById('password').required = false;
        } else {
            showAlert(data.message || 'Error loading user data', 'error');
        }
    })
    .catch(error => {
        console.error('Error loading user data:', error);
        showAlert('Error loading user data: ' + error.message, 'error');
    });
}

// Load user details for viewing
function loadUserDetails(userId) {
    const content = document.getElementById('viewUserContent');
    content.innerHTML = '<div style="text-align: center; padding: 20px;"><i class="fa-solid fa-spinner fa-spin"></i> Loading...</div>';
    
    fetch(`/admin/users/${userId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const user = data.user;
            content.innerHTML = `
                <div class="form-grid">
                    <div class="form-row half">
                        <div><strong>First Name:</strong> ${user.first_name || 'N/A'}</div>
                        <div><strong>Last Name:</strong> ${user.last_name || 'N/A'}</div>
                    </div>
                    <div class="form-row">
                        <div><strong>Email:</strong> ${user.email}</div>
                    </div>
                    <div class="form-row">
                        <div><strong>Phone:</strong> ${user.phone || 'N/A'}</div>
                    </div>
                    <div class="form-row half">
                        <div><strong>User Type:</strong> ${user.user_type ? user.user_type.charAt(0).toUpperCase() + user.user_type.slice(1) : 'N/A'}</div>
                        <div><strong>Status:</strong> ${user.is_active ? 'Active' : 'Inactive'}</div>
                    </div>
                    <div class="form-row half">
                        <div><strong>Blocked:</strong> ${user.is_blocked ? 'Yes' : 'No'}</div>
                        <div><strong>Joined:</strong> ${new Date(user.created_at).toLocaleDateString()}</div>
                    </div>
                    ${user.blocked_reason ? `<div class="form-row"><div><strong>Block Reason:</strong> ${user.blocked_reason}</div></div>` : ''}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading user details:', error);
        content.innerHTML = '<div style="color: red; text-align: center;">Error loading user details</div>';
    });
}

// Save user (add or edit)
function saveUser() {
    const form = document.getElementById('userForm');
    const formData = new FormData(form);
    const userId = document.getElementById('userId').value;
    
    // Basic form validation
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.getElementById('email').value.trim();
    const userType = document.getElementById('userType').value;
    const password = document.getElementById('password').value;
    
    if (!firstName || !lastName || !email || !userType) {
        showAlert('Please fill in all required fields', 'error');
        return;
    }
    
    if (!userId && !password) {
        showAlert('Password is required for new users', 'error');
        return;
    }
    
    const url = userId ? `/admin/users/${userId}` : '/admin/users';
    
    // Convert FormData to JSON
    const data = {};
    formData.forEach((value, key) => {
        if (key !== 'user_id' && key !== '_token') {
            data[key] = value;
        }
    });
    
    if (userId) {
        data._method = 'PUT';
    }
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            closeUserModal();
            showAlert(data.message || 'User saved successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            if (data.errors) {
                const errorMessages = Object.values(data.errors).flat().join(', ');
                showAlert(errorMessages, 'error');
            } else {
                showAlert(data.message || 'Error saving user', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error saving user:', error);
        showAlert('Error saving user: ' + error.message, 'error');
    });
}

// Block user
// Add character counter for block reason
document.addEventListener('DOMContentLoaded', function() {
    const blockReasonTextarea = document.getElementById('blockReason');
    const blockReasonCount = document.getElementById('blockReasonCount');
    
    if (blockReasonTextarea && blockReasonCount) {
        blockReasonTextarea.addEventListener('input', function() {
            const currentLength = this.value.length;
            blockReasonCount.textContent = currentLength;
            
            // Change color when approaching limit
            if (currentLength > 230) {
                blockReasonCount.style.color = '#ef4444';
            } else if (currentLength > 200) {
                blockReasonCount.style.color = '#f59e0b';
            } else {
                blockReasonCount.style.color = 'var(--muted)';
            }
        });
    }
});

function confirmBlockUser() {
    const userId = document.getElementById('blockUserId').value;
    const reason = document.getElementById('blockReason').value;
    
    if (!reason.trim()) {
        showAlert('Please provide a reason for blocking', 'error');
        return;
    }
    
    if (reason.length > 255) {
        showAlert('Reason must be 255 characters or less', 'error');
        return;
    }
    
    fetch(`/admin/users/${userId}/block`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            blocked_reason: reason
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            closeBlockUserModal();
            showAlert(data.message || 'User blocked successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showAlert(data.message || 'Error blocking user', 'error');
        }
    })
    .catch(error => {
        console.error('Error blocking user:', error);
        showAlert('Error blocking user: ' + error.message, 'error');
    });
}

// Unblock user
function unblockUser(userId) {
    if (!confirm('Are you sure you want to unblock this user?')) return;
    
    fetch(`/admin/users/${userId}/unblock`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message || 'User unblocked successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showAlert(data.message || 'Error unblocking user', 'error');
        }
    })
    .catch(error => {
        console.error('Error unblocking user:', error);
        showAlert('Error unblocking user', 'error');
    });
}

// Delete user
function confirmDeleteUser() {
    const userId = document.getElementById('deleteUserId').value;
    
    fetch(`/admin/users/${userId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeDeleteUserModal();
            showAlert(data.message || 'User deleted successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showAlert(data.message || 'Error deleting user', 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting user:', error);
        showAlert('Error deleting user', 'error');
    });
}

// Restore user
function restoreUser(userId) {
    if (!confirm('Are you sure you want to restore this user?')) return;
    
    fetch(`/admin/users/${userId}/restore`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message || 'User restored successfully', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showAlert(data.message || 'Error restoring user', 'error');
        }
    })
    .catch(error => {
        console.error('Error restoring user:', error);
        showAlert('Error restoring user', 'error');
    });
}

// Force delete user
function forceDeleteUser(userId) {
    if (!confirm('Are you sure you want to permanently delete this user? This action cannot be undone!')) return;
    
    fetch(`/admin/users/${userId}/force-delete`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message || 'User permanently deleted', 'success');
            setTimeout(() => window.location.reload(), 1000);
        } else {
            showAlert(data.message || 'Error deleting user', 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting user:', error);
        showAlert('Error deleting user', 'error');
    });
}

// Alert system
function showAlert(message, type = 'info') {
    // Remove existing alerts
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = `custom-alert alert-${type}`;
    alert.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    // Set background color based on type
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6'
    };
    alert.style.backgroundColor = colors[type] || colors.info;
    
    alert.textContent = message;
    document.body.appendChild(alert);
    
    // Animate in
    setTimeout(() => {
        alert.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        alert.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 300);
    }, 3000);
}

// Remove all modal click event handlers completely
// Only use explicit close buttons and escape key

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUserModal();
        closeViewUserModal();
        closeBlockUserModal();
        closeDeleteUserModal();
    }
});
</script>
@endsection
