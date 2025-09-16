@extends('admin.layouts.app')

@php
$activeRoute = 'admin.therapist';
@endphp

@section('content')
<style>
    /* Therapists page styles */
    .therapists-section {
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
    }

    .add-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(238, 109, 4, 0.2);
    }

    .add-btn:hover {
        background: #d55a03;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(238, 109, 4, 0.3);
    }

    .therapists-table-container {
        overflow-x: auto;
        overflow-y: auto;
        max-height: 70vh;
        border-radius: 8px;
    }

    .therapists-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .therapists-table th {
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

    .therapists-table td {
        padding: 16px 12px;
        border-left: none;
        border-right: none;
        border-top: none;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .therapist-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .therapist-avatar {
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
    }

    .therapist-details h4 {
        margin: 0 0 4px 0;
        font-weight: 600;
        color: var(--text);
    }

    .therapist-role {
        color: var(--muted);
        font-size: 12px;
    }

    .specialty-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    .specialty-chip {
        background: #fff4e6;
        color: var(--brand);
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
        border: 1px solid #ffe4b3;
    }


    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .status-available {
        background: #e7f6ef;
        color: #148a3f;
    }

    .status-session {
        background: #fff4e6;
        color: #ff8a00;
    }

    .status-off {
        background: #fdeaea;
        color: #d64545;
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
        padding: 4px;
        border-radius: 4px;
        font-size: 12px;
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

    .action-btn.remove {
        color: #d64545;
    }

    /* Modal styles */
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        z-index: 1000;
        padding: 20px;
        align-items: flex-start;
        justify-content: center;
        overflow-y: auto;
    }

    .modal-dialog {
        max-width: 600px;
        width: 100%;
        margin: 20px auto;
        background: white;
        border-radius: 12px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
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
        max-height: calc(100vh - 200px);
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
    }

    .btn-danger {
        background: #dc2626;
        color: white;
        border-color: #dc2626;
    }

    .btn-danger:hover {
        background: #b91c1c;
        border-color: #b91c1c;
    }

    .btn:hover {
        filter: brightness(0.95);
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }

    .image-preview {
        margin-top: 10px;
        position: relative;
        display: inline-block;
    }

    .image-preview img {
        max-width: 150px;
        max-height: 150px;
        border-radius: 8px;
        border: 2px solid var(--border);
    }

    .remove-image-btn {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        cursor: pointer;
        font-size: 16px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .remove-image-btn:hover {
        background: #dc2626;
    }

    .inactive-therapist {
        opacity: 0.6;
        border: 2px dashed #ef4444 !important;
        background-color: #fef2f2 !important;
    }

    .inactive-therapist .therapist-name::after {
        content: " (HIDDEN)";
        color: #ef4444;
        font-weight: 600;
        font-size: 12px;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-available {
        background: #dcfce7;
        color: #166534;
    }

    .status-in-session {
        background: #fef3c7;
        color: #92400e;
    }

    .status-off-duty {
        background: #fee2e2;
        color: #991b1b;
    }

    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: stretch;
        }

        .section-controls {
            justify-content: stretch;
        }

        .filter-select,
        .add-btn {
            flex: 1;
        }

        .therapists-table {
            font-size: 12px;
        }

        .therapists-table th,
        .therapists-table td {
            padding: 8px;
        }

        .specialty-chips {
            max-width: 120px;
        }
    }
</style>
<section class="therapists-section">
    <div class="section-header">
        <h1 class="section-title">Therapists</h1>
        <div class="section-controls">
            <select id="specialtyFilter" class="filter-select">
                <option value="">All Specialties</option>
                @foreach($services as $service)
                    <option value="{{ $service }}">{{ $service }}</option>
                @endforeach
            </select>
            <select id="branchFilter" class="filter-select">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch }}">{{ $branch }}</option>
                @endforeach
            </select>
            <button id="addTherapistBtn" class="add-btn">
                <i class="fa-solid fa-plus"></i>
                Add New Therapist
            </button>
        </div>
    </div>

    <div class="therapists-table-container">
        <table class="therapists-table">
            <thead>
                <tr>
                    <th>Therapist</th>
                    <th>Specialties</th>
                    <th>Experience</th>
                    <th>Branches</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="therapistsTableBody">
                <!-- Therapists will be loaded dynamically via JavaScript -->
            </tbody>
        </table>
    </div>
</section>

<!-- Add/Edit Therapist Modal -->
<div id="therapistModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add New Therapist</h3>
            <button class="modal-close" onclick="closeModal('therapistModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form id="therapistForm" class="form-grid">
                <div class="form-row half">
                    <div>
                        <label class="form-label">First Name</label>
                        <input type="text" id="firstName" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Last Name</label>
                        <input type="text" id="lastName" class="form-input" required>
                    </div>
                </div>
                <div class="form-row half">
                    <div>
                        <label class="form-label">Title/Prefix</label>
                        <select id="title" class="form-select" required>
                            <option value="">Select Title</option>
                            <option value="Mr">Mr</option>
                            <option value="Ms">Ms</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Role</label>
                        <select id="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="Senior Therapist">Senior Therapist</option>
                            <option value="Massage Therapist">Massage Therapist</option>
                            <option value="Junior Therapist">Junior Therapist</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <label class="form-label">Specialties (hold Ctrl to select multiple)</label>
                    <select id="specialties" class="form-select" multiple required>
                        @foreach($services as $service)
                            <option value="{{ $service }}">{{ $service }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row half">
                    <div>
                        <label class="form-label">Experience (years)</label>
                        <input type="number" id="experience" class="form-input" min="0" max="50" required>
                    </div>
                    <div>
                        <label class="form-label">Branch</label>
                        <select id="branch" class="form-select" required>
                            <option value="">Select Branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch }}">{{ $branch }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row half">
                    <div>
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select id="status" class="form-select" required>
                            <option value="">Select Status</option>
                            <option value="Available">Available</option>
                            <option value="In Session">In Session</option>
                            <option value="Off Duty">Off Duty</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('therapistModal')">Cancel</button>
            <button type="submit" form="therapistForm" class="btn btn-primary" id="saveBtn">Save Therapist</button>
        </div>
    </div>
</div>

<!-- View Therapist Modal -->
<div id="viewModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title">Therapist Details</h3>
            <button class="modal-close" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div id="viewContent" class="form-grid">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('viewModal')">Close</button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-dialog" style="max-width: 400px;">
        <div class="modal-header">
            <h3 class="modal-title">Confirm Delete</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to remove this therapist? This action cannot be undone.</p>
            <p><strong id="deleteTherapistName"></strong></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Remove</button>
        </div>
    </div>
</div>

<script>
    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    console.log('CSRF Token loaded:', csrfToken);
    
    let currentEditId = null;

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        bindEvents();
        setupImagePreview();
        loadTherapists(); // Load all therapists initially
    });

    // Bind all event listeners
    function bindEvents() {
        // Filter events - these work with dynamic API data
        document.getElementById('specialtyFilter').addEventListener('change', loadTherapists);
        document.getElementById('branchFilter').addEventListener('change', loadTherapists);

        // Add button
        document.getElementById('addTherapistBtn').addEventListener('click', window.addTherapist);

        // Form submission
        document.getElementById('therapistForm').addEventListener('submit', window.handleFormSubmit);

        // Delete confirmation
        document.getElementById('confirmDeleteBtn').addEventListener('click', window.deleteTherapist);
    }

    // Load therapists based on filters
    function loadTherapists() {
        const branch = document.getElementById('branchFilter').value;
        const specialty = document.getElementById('specialtyFilter').value;
        
        // Show loading state
        const container = document.getElementById('therapistsTableBody');
        container.innerHTML = '<tr><td colspan="6" class="text-center py-8"><i class="fas fa-spinner fa-spin text-2xl text-blue-500"></i><p class="mt-2 text-gray-600">Loading therapists...</p></td></tr>';
        
        // Build query parameters
        const params = new URLSearchParams();
        if (branch && branch !== 'all') params.append('branch', branch);
        if (specialty && specialty !== 'all') params.append('specialty', specialty);
        
        // Fetch filtered therapists
        fetch(`/admin/api/therapists/filtered?${params.toString()}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderTherapists(data.therapists);
            } else {
                container.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-red-600">Error loading therapists</td></tr>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            container.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-red-600">Error loading therapists</td></tr>';
        });
    }

    // Render therapists in the table
    function renderTherapists(therapists) {
        const container = document.getElementById('therapistsTableBody');
        
        if (therapists.length === 0) {
            container.innerHTML = '<tr><td colspan="6" class="text-center py-8 text-gray-500">No therapists found matching the selected filters</td></tr>';
            return;
        }
        
        container.innerHTML = therapists.map(therapist => `
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-semibold">
                                ${therapist.first_name.charAt(0).toUpperCase()}${therapist.last_name.charAt(0).toUpperCase()}
                            </div>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${therapist.first_name} ${therapist.last_name}</div>
                            <div class="text-sm text-gray-500">${therapist.role}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex flex-wrap gap-1">
                        ${therapist.specialties.map(specialty => 
                            `<span class="specialty-chip inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">${specialty}</span>`
                        ).join('')}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${therapist.experience} years</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${therapist.branch}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${therapist.status === 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        ${therapist.status}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <button onclick="window.editTherapist(${therapist.id})" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                    <button onclick="window.toggleTherapist(${therapist.id})" class="text-blue-600 hover:text-blue-900 mr-3">
                        ${therapist.status === 'Available' ? 'Deactivate' : 'Activate'}
                    </button>
                    <button onclick="window.confirmDelete(${therapist.id})" class="text-red-600 hover:text-red-900">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    // Setup image preview functionality (removed)
    function setupImagePreview() {
        // Image preview functionality removed
    }

    // Add new therapist
    window.addTherapist = function() {
        currentEditId = null;
        document.getElementById('modalTitle').textContent = 'Add New Therapist';
        document.getElementById('saveBtn').textContent = 'Save Therapist';
        resetForm();
        openModal('therapistModal');
    }

    // Edit existing therapist
    window.editTherapist = function(id) {
        fetch(`/admin/therapists/${id}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const therapist = data.therapist;
                currentEditId = id;
                document.getElementById('modalTitle').textContent = 'Edit Therapist';
                document.getElementById('saveBtn').textContent = 'Update Therapist';

                // Populate form
                document.getElementById('firstName').value = therapist.first_name;
                document.getElementById('lastName').value = therapist.last_name;
                document.getElementById('title').value = therapist.title || 'Ms';
                document.getElementById('role').value = therapist.role;
                document.getElementById('experience').value = therapist.experience;
                document.getElementById('branch').value = therapist.branch;
                document.getElementById('status').value = therapist.status;

                // Handle multiple select for specialties
                const specialtiesSelect = document.getElementById('specialties');
                Array.from(specialtiesSelect.options).forEach(option => {
                    option.selected = therapist.specialties.includes(option.value);
                });

                openModal('therapistModal');
            }
        })
        .catch(error => {
            console.error('Error loading therapist:', error);
            showNotification('Error loading therapist details', 'error');
        });
    }

    // View therapist details
    window.viewTherapist = function(id) {
        fetch(`/admin/therapists/${id}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const therapist = data.therapist;
                const viewContent = document.getElementById('viewContent');
                viewContent.innerHTML = `
                    <div class="form-row">
                        <strong>Name:</strong> ${therapist.first_name} ${therapist.last_name}
                    </div>
                    <div class="form-row">
                        <strong>Role:</strong> ${therapist.role}
                    </div>
                    <div class="form-row">
                        <strong>Specialties:</strong> ${therapist.specialties.join(', ')}
                    </div>
                    <div class="form-row">
                        <strong>Experience:</strong> ${therapist.experience} year${therapist.experience !== 1 ? 's' : ''}
                    </div>
                    <div class="form-row">
                        <strong>Branch:</strong> ${therapist.branch}
                    </div>
                    <div class="form-row">
                        <strong>Status:</strong> 
                        <span class="status-badge status-${therapist.status.toLowerCase().replace(' ', '-')}">${therapist.status}</span>
                    </div>
                    ${therapist.phone ? `<div class="form-row"><strong>Phone:</strong> ${therapist.phone}</div>` : ''}
                    ${therapist.email ? `<div class="form-row"><strong>Email:</strong> ${therapist.email}</div>` : ''}
                    ${therapist.bio ? `<div class="form-row"><strong>Bio:</strong> ${therapist.bio}</div>` : ''}
                `;
                openModal('viewModal');
            }
        })
        .catch(error => {
            console.error('Error loading therapist:', error);
            showNotification('Error loading therapist details', 'error');
        });
    }

    // Toggle therapist active status
    window.toggleTherapist = function(id) {
        console.log('Toggle therapist called for ID:', id);
        console.log('CSRF Token:', csrfToken);
        
        if (!csrfToken) {
            console.error('CSRF token not found');
            showNotification('CSRF token missing', 'error');
            return;
        }
        
        fetch(`/admin/therapists/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            // Check if response is JSON
            const contentType = response.headers.get('content-type');
            console.log('Content-Type:', contentType);
            
            if (!response.ok) {
                return response.text().then(text => {
                    console.error('Error response body:', text);
                    throw new Error(`HTTP ${response.status}: ${text}`);
                });
            }
            
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error('Non-JSON response:', text);
                    throw new Error('Server returned non-JSON response');
                });
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                showNotification(data.message, 'success');
                loadTherapists(); // Refresh the filtered therapist list
            } else {
                console.error('Server returned error:', data);
                showNotification(data.message || 'Error toggling therapist status', 'error');
            }
        })
        .catch(error => {
            console.error('Error toggling therapist:', error);
            console.error('Error details:', error.message);
            showNotification(`Error toggling therapist status: ${error.message}`, 'error');
        });
    };

    // Confirm delete therapist
    window.confirmDelete = function(id) {
        // First fetch therapist details to get the name
        fetch(`/admin/therapists/${id}`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentEditId = id;
                const therapistName = `${data.therapist.first_name} ${data.therapist.last_name}`;
                document.getElementById('deleteTherapistName').textContent = therapistName;
                openModal('deleteModal');
            } else {
                showNotification('Error loading therapist details', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading therapist:', error);
            showNotification('Error loading therapist details', 'error');
        });
    }

    // Delete therapist
    window.deleteTherapist = function() {
        if (!currentEditId) return;

        fetch(`/admin/therapists/${currentEditId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                closeModal('deleteModal');
                loadTherapists(); // Refresh the filtered therapist list
            } else {
                showNotification('Error deleting therapist', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting therapist:', error);
            showNotification('Error deleting therapist', 'error');
        });
    }

    // Handle form submission
    window.handleFormSubmit = function(e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('first_name', document.getElementById('firstName').value.trim());
        formData.append('last_name', document.getElementById('lastName').value.trim());
        formData.append('title', document.getElementById('title').value);
        formData.append('role', document.getElementById('role').value);
        formData.append('experience', document.getElementById('experience').value);
        formData.append('branch', document.getElementById('branch').value);
        formData.append('status', document.getElementById('status').value);
        
        // Handle specialties array
        const specialties = Array.from(document.getElementById('specialties').selectedOptions).map(o => o.value);
        specialties.forEach(specialty => {
            formData.append('specialties[]', specialty);
        });


        const url = currentEditId ? `/admin/therapists/${currentEditId}` : '/admin/therapists';
        const method = currentEditId ? 'PUT' : 'POST';

        // For PUT requests, we need to add _method field
        if (currentEditId) {
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST', // Always POST for FormData with files
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                closeModal('therapistModal');
                loadTherapists(); // Refresh the filtered therapist list
            } else {
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).flat().join('\n');
                    showNotification(errorMessages, 'error');
                } else {
                    showNotification('Error saving therapist', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Error saving therapist:', error);
            showNotification('Error saving therapist', 'error');
        });
    }

    // Reset form
    window.resetForm = function() {
        document.getElementById('therapistForm').reset();
        Array.from(document.getElementById('specialties').options).forEach(option => {
            option.selected = false;
        });
        // Image preview reset removed
    }

    // Modal management
    window.openModal = function(modalId) {
        document.getElementById(modalId).style.display = 'flex';
    }

    window.closeModal = function(modalId) {
        document.getElementById(modalId).style.display = 'none';
        if (modalId === 'therapistModal') {
            resetForm();
            currentEditId = null;
        }
    }

    // Show notification
    window.showNotification = function(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            z-index: 10000;
            max-width: 300px;
            word-wrap: break-word;
        `;
        
        if (type === 'success') {
            notification.style.backgroundColor = '#10b981';
        } else if (type === 'error') {
            notification.style.backgroundColor = '#ef4444';
        } else {
            notification.style.backgroundColor = '#3b82f6';
        }

        document.body.appendChild(notification);

        // Remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }

    // Close modals when clicking outside
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    // Close modals with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal[style*="flex"]');
            openModals.forEach(modal => modal.style.display = 'none');
        }
    });
</script>
@endsection