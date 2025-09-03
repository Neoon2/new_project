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
        background: var(--brand);
        color: rgba(238, 109, 4, 1);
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
        background: var(--brand-700);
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

    .rating-display {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stars {
        color: #ffc107;
        font-size: 14px;
    }

    .rating-number {
        font-weight: 600;
        color: var(--text);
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
        background: #3b82f6;
        color: white;
        border: 2px solid #3b82f6;
        font-weight: 700;
        box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-primary:hover {
        background: #2563eb;
        border-color: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.4);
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
            </select>
            <select id="branchFilter" class="filter-select">
                <option value="">All Branches</option>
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
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="therapistsTableBody">
                <!-- Therapist rows will be rendered here -->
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
                <div class="form-row">
                    <label class="form-label">Role</label>
                    <select id="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="Senior Therapist">Senior Therapist</option>
                        <option value="Massage Therapist">Massage Therapist</option>
                        <option value="Junior Therapist">Junior Therapist</option>
                    </select>
                </div>
                <div class="form-row">
                    <label class="form-label">Specialties (hold Ctrl to select multiple)</label>
                    <select id="specialties" class="form-select" multiple required>
                        <option value="Deep Tissue">Deep Tissue</option>
                        <option value="Hot Stone">Hot Stone</option>
                        <option value="Aromatherapy">Aromatherapy</option>
                        <option value="Swedish">Swedish</option>
                        <option value="Combination">Combination</option>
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
                            <option value="Pampanga">Pampanga</option>
                            <option value="La Union">La Union</option>
                            <option value="Baliuag">Baliuag</option>
                            <option value="Baguio City">Baguio City</option>
                        </select>
                    </div>
                </div>
                <div class="form-row half">
                    <div>
                        <label class="form-label">Rating (0-5)</label>
                        <input type="number" id="rating" class="form-input" min="0" max="5" step="0.1" required>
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
</main>
</div>

<script>
    // Therapists data management
    class TherapistManager {
        constructor() {
            this.therapists = this.loadTherapists();
            this.currentEditId = null;
            this.init();
        }

        init() {
            this.seedInitialData();
            this.populateFilters();
            this.renderTable();
            this.bindEvents();
        }

        seedInitialData() {
            if (this.therapists.length === 0) {
                this.therapists = [{
                        id: 1,
                        firstName: 'Juana',
                        lastName: 'Dela Cruz',
                        role: 'Senior Therapist',
                        specialties: ['Deep Tissue', 'Hot Stone', 'Aromatherapy'],
                        experience: 6,
                        branch: 'Pampanga',
                        rating: 5.0,
                        status: 'Available'
                    },
                    {
                        id: 2,
                        firstName: 'Rico',
                        lastName: 'Mendoza',
                        role: 'Massage Therapist',
                        specialties: ['Swedish', 'Deep Tissue', 'Combination'],
                        experience: 5,
                        branch: 'La Union',
                        rating: 4.8,
                        status: 'In Session'
                    },
                    {
                        id: 3,
                        firstName: 'Maria',
                        lastName: 'Torres',
                        role: 'Massage Therapist',
                        specialties: ['Swedish', 'Aromatherapy', 'Hot Stone'],
                        experience: 3,
                        branch: 'Baliuag',
                        rating: 4.7,
                        status: 'Available'
                    },
                    {
                        id: 4,
                        firstName: 'Paolo',
                        lastName: 'Lim',
                        role: 'Junior Therapist',
                        specialties: ['Swedish', 'Combination'],
                        experience: 1,
                        branch: 'Baguio City',
                        rating: 4.3,
                        status: 'Off Duty'
                    }
                ];
                this.saveTherapists();
            }
        }

        loadTherapists() {
            const stored = localStorage.getItem('therapists');
            return stored ? JSON.parse(stored) : [];
        }

        saveTherapists() {
            localStorage.setItem('therapists', JSON.stringify(this.therapists));
        }

        getFilteredTherapists() {
            const specialtyFilter = document.getElementById('specialtyFilter').value;
            const branchFilter = document.getElementById('branchFilter').value;

            return this.therapists.filter(therapist => {
                const matchesSpecialty = !specialtyFilter || therapist.specialties.includes(specialtyFilter);
                const matchesBranch = !branchFilter || therapist.branch === branchFilter;
                return matchesSpecialty && matchesBranch;
            });
        }

        populateFilters() {
            const specialtyFilter = document.getElementById('specialtyFilter');
            const branchFilter = document.getElementById('branchFilter');

            // Get unique specialties and branches
            const allSpecialties = [...new Set(this.therapists.flatMap(t => t.specialties))];
            const allBranches = [...new Set(this.therapists.map(t => t.branch))];

            // Populate specialty filter
            specialtyFilter.innerHTML = '<option value="">All Specialties</option>';
            allSpecialties.forEach(specialty => {
                specialtyFilter.innerHTML += `<option value="${specialty}">${specialty}</option>`;
            });

            // Populate branch filter
            branchFilter.innerHTML = '<option value="">All Branches</option>';
            allBranches.forEach(branch => {
                branchFilter.innerHTML += `<option value="${branch}">${branch}</option>`;
            });
        }

        renderTable() {
            const tbody = document.getElementById('therapistsTableBody');
            const filteredTherapists = this.getFilteredTherapists();

            tbody.innerHTML = filteredTherapists.map(therapist => `
                    <tr>
                        <td>
                            <div class="therapist-info">
                                <div class="therapist-avatar">${this.getInitials(therapist.firstName, therapist.lastName)}</div>
                                <div class="therapist-details">
                                    <h4>${therapist.firstName} ${therapist.lastName}</h4>
                                    <div class="therapist-role">${therapist.role}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="specialty-chips">
                                ${therapist.specialties.map(s => `<span class="specialty-chip">${s}</span>`).join('')}
                            </div>
                        </td>
                        <td>${therapist.experience} year${therapist.experience !== 1 ? 's' : ''}</td>
                        <td>${therapist.branch}</td>
                        <td>
                            <div class="rating-display">
                                <div class="stars">${this.renderStars(therapist.rating)}</div>
                                <span class="rating-number">${therapist.rating}</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge ${this.getStatusClass(therapist.status)}">${therapist.status}</span>
                        </td>
                        <td>
                            <div class="actions-buttons">
                                <button class="action-btn view" onclick="therapistManager.viewTherapist(${therapist.id})" title="View">View</button>
                                <button class="action-btn edit" onclick="therapistManager.editTherapist(${therapist.id})" title="Edit">Edit</button>
                                <button class="action-btn remove" onclick="therapistManager.confirmDelete(${therapist.id})" title="Remove">Remove</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
        }

        getInitials(firstName, lastName) {
            return (firstName.charAt(0) + lastName.charAt(0)).toUpperCase();
        }

        renderStars(rating) {
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);

            let stars = '';
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fa-solid fa-star"></i>';
            }
            if (hasHalfStar) {
                stars += '<i class="fa-solid fa-star-half-stroke"></i>';
            }
            for (let i = 0; i < emptyStars; i++) {
                stars += '<i class="fa-regular fa-star"></i>';
            }
            return stars;
        }

        getStatusClass(status) {
            switch (status) {
                case 'Available':
                    return 'status-available';
                case 'In Session':
                    return 'status-session';
                case 'Off Duty':
                    return 'status-off';
                default:
                    return '';
            }
        }

        bindEvents() {
            // Filter events
            document.getElementById('specialtyFilter').addEventListener('change', () => this.renderTable());
            document.getElementById('branchFilter').addEventListener('change', () => this.renderTable());

            // Add button
            document.getElementById('addTherapistBtn').addEventListener('click', () => this.addTherapist());

            // Form submission
            document.getElementById('therapistForm').addEventListener('submit', (e) => this.handleFormSubmit(e));

            // Delete confirmation
            document.getElementById('confirmDeleteBtn').addEventListener('click', () => this.deleteTherapist());
        }

        addTherapist() {
            this.currentEditId = null;
            document.getElementById('modalTitle').textContent = 'Add New Therapist';
            document.getElementById('saveBtn').textContent = 'Save Therapist';
            this.resetForm();
            this.openModal('therapistModal');
        }

        editTherapist(id) {
            const therapist = this.therapists.find(t => t.id === id);
            if (!therapist) return;

            this.currentEditId = id;
            document.getElementById('modalTitle').textContent = 'Edit Therapist';
            document.getElementById('saveBtn').textContent = 'Update Therapist';

            // Populate form
            document.getElementById('firstName').value = therapist.firstName;
            document.getElementById('lastName').value = therapist.lastName;
            document.getElementById('role').value = therapist.role;
            document.getElementById('experience').value = therapist.experience;
            document.getElementById('branch').value = therapist.branch;
            document.getElementById('rating').value = therapist.rating;
            document.getElementById('status').value = therapist.status;

            // Handle multiple select for specialties
            const specialtiesSelect = document.getElementById('specialties');
            Array.from(specialtiesSelect.options).forEach(option => {
                option.selected = therapist.specialties.includes(option.value);
            });

            this.openModal('therapistModal');
        }

        viewTherapist(id) {
            const therapist = this.therapists.find(t => t.id === id);
            if (!therapist) return;

            const viewContent = document.getElementById('viewContent');
            viewContent.innerHTML = `
                    <div class="form-row">
                        <strong>Name:</strong> ${therapist.firstName} ${therapist.lastName}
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
                        <strong>Rating:</strong> 
                        <div class="rating-display">
                            <div class="stars">${this.renderStars(therapist.rating)}</div>
                            <span class="rating-number">${therapist.rating}</span>
                        </div>
                    </div>
                    <div class="form-row">
                        <strong>Status:</strong> 
                        <span class="status-badge ${this.getStatusClass(therapist.status)}">${therapist.status}</span>
                    </div>
                `;
            this.openModal('viewModal');
        }

        confirmDelete(id) {
            const therapist = this.therapists.find(t => t.id === id);
            if (!therapist) return;

            this.currentEditId = id;
            document.getElementById('deleteTherapistName').textContent = `${therapist.firstName} ${therapist.lastName}`;
            this.openModal('deleteModal');
        }

        deleteTherapist() {
            if (this.currentEditId) {
                this.therapists = this.therapists.filter(t => t.id !== this.currentEditId);
                this.saveTherapists();
                this.populateFilters();
                this.renderTable();
                this.closeModal('deleteModal');
                this.currentEditId = null;
            }
        }

        handleFormSubmit(e) {
            e.preventDefault();

            const formData = {
                firstName: document.getElementById('firstName').value.trim(),
                lastName: document.getElementById('lastName').value.trim(),
                role: document.getElementById('role').value,
                specialties: Array.from(document.getElementById('specialties').selectedOptions).map(o => o.value),
                experience: parseInt(document.getElementById('experience').value),
                branch: document.getElementById('branch').value,
                rating: parseFloat(document.getElementById('rating').value),
                status: document.getElementById('status').value
            };

            if (this.currentEditId) {
                // Update existing therapist
                const index = this.therapists.findIndex(t => t.id === this.currentEditId);
                if (index !== -1) {
                    this.therapists[index] = {
                        ...this.therapists[index],
                        ...formData
                    };
                }
            } else {
                // Add new therapist
                const newId = Math.max(...this.therapists.map(t => t.id), 0) + 1;
                this.therapists.unshift({
                    id: newId,
                    ...formData
                });
            }

            this.saveTherapists();
            this.populateFilters();
            this.renderTable();
            this.closeModal('therapistModal');
            this.resetForm();
        }

        resetForm() {
            document.getElementById('therapistForm').reset();
            Array.from(document.getElementById('specialties').options).forEach(option => {
                option.selected = false;
            });
        }

        openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            if (modalId === 'therapistModal') {
                this.resetForm();
                this.currentEditId = null;
            }
        }
    }

    // Global functions for modal management
    function closeModal(modalId) {
        therapistManager.closeModal(modalId);
    }

    // Initialize the application
    const therapistManager = new TherapistManager();

    // Close modals when clicking outside
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    // Close modals with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal[style*="block"]');
            openModals.forEach(modal => modal.style.display = 'none');
        }
    });
</script>
@endsection