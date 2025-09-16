@extends('admin.layouts.app')

@php
$activeRoute = 'admin.services';
@endphp

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        overflow-x: hidden;
    }

    .admin-container {
        max-width: 100%;
        width: 100%;
        height: 100%;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .header h1 {
        color: #ff8c42;
        font-size: 2rem;
        font-weight: 600;
    }

    .add-service-btn {
        background: linear-gradient(135deg, #ff8c42, #ff6b1a);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(255, 140, 66, 0.3);
    }

    .add-service-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 140, 66, 0.4);
    }

    .char-counter {
        display: block;
        font-size: 12px;
        color: #666;
        margin-top: 4px;
        text-align: right;
    }

    .char-counter.warning {
        color: #ff8c42;
    }

    .char-counter.danger {
        color: #dc3545;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        padding: 0;
        width: 100%;
        max-height: calc(100vh - 200px);
        overflow-y: auto;
        overflow-x: hidden;
    }

    .service-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        border: 1px solid #e9ecef;
        min-height: 320px;
        max-width: 100%;
        display: flex !important;
        flex-direction: column;
        padding: 16px;
        margin-bottom: 16px;
        visibility: visible !important;
        opacity: 1 !important;
    }

    .service-image {
        width: 100%;
        height: 120px;
        margin-bottom: 12px;
        border-radius: 8px;
        overflow: hidden;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .service-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        transition: transform 0.2s ease;
    }

    .service-img:hover {
        transform: scale(1.05);
    }

    .service-card:not(:has(.service-image)) {
        min-height: 280px;
    }

    .service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .service-card.inactive-service {
        opacity: 0.6;
        background: #f5f5f5;
        display: flex !important;
        visibility: visible !important;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-actions {
        display: flex;
        gap: 8px;
    }

    .edit-btn,
    .delete-btn {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .edit-btn {
        background-color: #f8f9fa;
        color: #6c757d;
    }

    .edit-btn:hover {
        background-color: #007bff;
        color: white;
    }

    .delete-btn {
        background-color: #f8f9fa;
        color: #6c757d;
    }

    .delete-btn:hover {
        background-color: #dc3545;
        color: white;
    }

    .difficulty-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .difficulty-badge.high {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .difficulty-badge.medium {
        background-color: #e8f5e8;
        color: #388e3c;
    }

    .difficulty-badge.low {
        background-color: #fff3e0;
        color: #f57c00;
    }

    .service-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .service-content h3 {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #2c3e50;
    }

    .service-content p {
        color: #6c757d;
        font-size: 14px;
        line-height: 1.5;
        margin-bottom: 20px;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        white-space: pre-wrap;
        max-width: 100%;
        text-align: justify;
    }

    .service-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 20px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #495057;
    }

    .detail-item i {
        width: 16px;
        color: #6c757d;
    }

    .card-footer {
        display: flex;
        gap: 10px;
        border-top: 1px solid #e9ecef;
        padding-top: 15px;
        margin-top: auto;
    }

    .unhide-btn,
    .hide-btn {
        flex: 1;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .unhide-btn {
        background-color: #e8f5e8;
        color: #388e3c;
    }

    .unhide-btn:hover {
        background-color: #388e3c;
        color: white;
    }

    .hide-btn {
        background-color: #ffebee;
        color: #d32f2f;
    }

    .hide-btn:hover {
        background-color: #d32f2f;
        color: white;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(2px);
        padding: 20px 0;
    }

    .modal.hidden {
        display: none !important;
    }

    .modal.show {
        display: block !important;
    }

    .modal-content {
        background-color: white;
        margin: 0 auto;
        padding: 0;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: calc(100vh - 40px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        animation: slideIn 0.3s ease;
        position: relative;
        top: 50%;
        transform: translateY(-50%);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #e9ecef;
    }

    .modal-header h2 {
        color: #2c3e50;
        font-size: 1.3rem;
        font-weight: 600;
    }

    .close {
        color: #aaa;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
    }

    .close:hover {
        color: #000;
    }

    #serviceForm {
        padding: 24px;
        flex: 1;
        overflow-y: auto;
        max-height: calc(100vh - 140px);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #2c3e50;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #e9ecef;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #ff8c42;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .form-actions button {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .form-actions button[type="button"] {
        background-color: #6c757d;
        color: white;
    }

    .form-actions button[type="button"]:hover {
        background-color: #5a6268;
    }

    .form-actions button[type="submit"] {
        background: linear-gradient(135deg, #ff8c42, #ff6b1a);
        color: white;
    }

    .form-actions button[type="submit"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 140, 66, 0.3);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile Navigation */
    #mobileMenuBtn {
        z-index: 60;
    }

    #mobileSidebar.show {
        display: block;
    }

    #mobileSidebar.show #mobileSidebarContent {
        transform: translateX(0);
    }

    /* Scrollbar Styling */
    .services-grid::-webkit-scrollbar {
        width: 8px;
    }

    .services-grid::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .services-grid::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }

    .services-grid::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .services-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        .service-card {
            padding: 14px;
            min-height: 260px;
        }
    }

    @media (max-width: 768px) {
        .admin-container {
            padding: 10px;
        }

        .header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 1.5rem;
        }

        .services-grid {
            grid-template-columns: 1fr;
            gap: 12px;
            max-height: calc(100vh - 180px);
            padding-right: 4px;
        }

        .service-card {
            padding: 12px;
            min-height: auto;
        }

        .service-details {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .modal {
            padding: 10px 0;
        }

        .modal-content {
            width: 95%;
            max-width: 95vw;
            max-height: calc(100vh - 20px);
            top: 50%;
            transform: translateY(-50%);
        }

        #serviceForm {
            padding: 16px;
            max-height: calc(100vh - 120px);
        }

        .modal-header {
            padding: 16px 20px;
        }

        .add-service-btn {
            padding: 10px 16px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .modal {
            padding: 5px 0;
        }

        .modal-content {
            width: 98%;
            max-height: calc(100vh - 10px);
            border-radius: 8px;
            top: 50%;
            transform: translateY(-50%);
        }

        #serviceForm {
            padding: 12px;
            max-height: calc(100vh - 100px);
        }

        .modal-header {
            padding: 12px 16px;
        }

        .modal-header h2 {
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 8px 10px;
            font-size: 14px;
        }

        .form-actions {
            margin-top: 20px;
            gap: 8px;
        }

        .form-actions button {
            padding: 8px 16px;
            font-size: 13px;
        }

        .services-grid {
            max-height: calc(100vh - 160px);
        }

        .service-card {
            padding: 10px;
        }

        .card-header {
            margin-bottom: 10px;
        }

        .service-content h3 {
            font-size: 1rem;
        }

        .service-content p {
            font-size: 12px;
            margin-bottom: 15px;
        }

        .detail-item {
            font-size: 12px;
        }

        .card-footer {
            gap: 6px;
            padding-top: 10px;
        }

        .unhide-btn,
        .hide-btn {
            padding: 6px 12px;
            font-size: 10px;
        }

        .edit-btn,
        .delete-btn {
            width: 28px;
            height: 28px;
        }

        .difficulty-badge {
            padding: 2px 8px;
            font-size: 10px;
        }
    }

    @media (max-width: 360px) {
        .modal {
            padding: 2px 0;
        }

        .modal-content {
            width: 99%;
            max-height: calc(100vh - 4px);
            border-radius: 6px;
        }

        #serviceForm {
            padding: 10px;
            max-height: calc(100vh - 80px);
        }

        .modal-header {
            padding: 10px 12px;
        }

        .modal-header h2 {
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 6px 8px;
            font-size: 13px;
        }

        .form-actions {
            margin-top: 16px;
        }

        .form-actions button {
            padding: 6px 12px;
            font-size: 12px;
        }

        .admin-container {
            padding: 8px;
        }

        .header {
            margin-bottom: 15px;
        }

        .services-grid {
            gap: 8px;
            max-height: calc(100vh - 140px);
        }

        .service-card {
            padding: 8px;
        }
    }

    /* Landscape orientation adjustments */
    @media (max-height: 600px) and (orientation: landscape) {
        .modal {
            padding: 5px 0;
        }

        .modal-content {
            max-height: calc(100vh - 10px);
            top: 50%;
            transform: translateY(-50%);
        }

        #serviceForm {
            padding: 12px;
            max-height: calc(100vh - 80px);
        }

        .modal-header {
            padding: 12px 16px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .services-grid {
            max-height: calc(100vh - 120px);
        }

        .header {
            margin-bottom: 15px;
        }
    }

    /* High DPI displays */
    @media (-webkit-min-device-pixel-ratio: 2),
    (min-resolution: 192dpi) {
        .service-card {
            border-width: 0.5px;
        }
    }

    /* Hidden service state - visible but marked as hidden */
    .service-card.hidden {
        opacity: 0.7;
        background-color: #f8f9fa;
        border: 2px dashed #dc3545;
        position: relative;
        display: flex !important;
        visibility: visible !important;
    }

    .service-card.hidden::before {
        content: "HIDDEN FROM USERS";
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(220, 53, 69, 0.9);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 10px;
        z-index: 10;
        letter-spacing: 0.5px;
    }

    .service-card.hidden .service-content h3 {
        color: #6c757d;
    }

    .service-card.hidden .card-footer {
        pointer-events: all;
    }
</style>
<!-- Services Content -->
<div class="flex-1 overflow-auto p-4">
    <div class="admin-container">
        <div class="header">
            <h1>Services</h1>
            <button class="add-service-btn" onclick="addNewService()">
                <i class="fas fa-plus"></i> Add New Service
            </button>
        </div>

        <div class="services-grid">
            @forelse($services as $service)
            <div class="service-card {{ !$service->is_active ? 'hidden' : '' }}" data-service-id="{{ $service->id }}" style="display: flex !important;">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService({{ $service->id }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService({{ $service->id }})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge {{ $service->difficulty }}">{{ ucfirst($service->difficulty) }}</span>
                </div>

                @if($service->image_url)
                <div class="service-image">
                    <img src="{{ asset('storage/app/public/' . $service->image_url) }}" alt="{{ $service->name }}" class="service-img">
                </div>
                @endif

                <div class="service-content">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description }}</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $service->duration }} min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>{{ $service->formatted_price }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-chart-line"></i>
                            <span>{{ $service->booking_count }} bookings</span>
                        </div>
                        @if($service->image_url)
                        <div class="detail-item">
                            <i class="fas fa-image"></i>
                            <span>Custom Image</span>
                        </div>
                        @else
                        <div class="detail-item">
                            <i class="fas fa-image text-gray-400"></i>
                            <span class="text-gray-400">No Image</span>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility({{ $service->id }}, true)" {{ $service->is_active ? 'style=display:none' : '' }}>Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility({{ $service->id }}, false)" {{ !$service->is_active ? 'style=display:none' : '' }}>Hide</button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-8">
                <i class="fas fa-spa text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-600">No services found. Click "Add New Service" to get started.</p>
            </div>
            @endforelse
        </div>
    </div>
    </main>
</div>

<!-- Modal for Add/Edit Service -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 id="modalTitle">Add New Service</h2>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="serviceForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="serviceId" name="service_id">
            <div class="form-group">
                <label for="serviceName">Service Name:</label>
                <input type="text" id="serviceName" name="name" required>
            </div>
            <div class="form-group">
                <label for="serviceDescription">Description:</label>
                <textarea id="serviceDescription" name="description" maxlength="255" required 
                    style="word-wrap: break-word; word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; hyphens: auto; resize: vertical; min-height: 80px; line-height: 1.5;"
                    placeholder="Enter service description."
                    oninput="updateCharCounter(this); autoBreakText(this)"
                    onpaste="setTimeout(() => autoBreakText(this), 10)"></textarea>
                <small class="char-counter">0/255 characters</small>
                <small class="text-helper" style="display: block; color: #6b7280; font-size: 12px; margin-top: 4px;"></small>
            </div>
            <div class="form-group">
                <label for="serviceDuration">Duration (minutes):</label>
                <select id="serviceDuration" name="duration" required>
                    <option value="60">60 minutes (1 hour)</option>
                    <option value="120" selected>120 minutes (2 hours)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="servicePrice">Price (₱):</label>
                <input type="number" id="servicePrice" name="price" min="500" max="1000" step="1" required>
                <small style="display: block; color: #6c757d; font-size: 12px; margin-top: 4px;">Price range: ₱500 - ₱1,000</small>
            </div>
            <div class="form-group">
                <label for="serviceDifficulty">Difficulty:</label>
                <select id="serviceDifficulty" name="difficulty" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div class="form-group">
                <label for="serviceImage">Service Image (optional):</label>
                <input type="file" id="serviceImage" name="image" accept="image/*" onchange="previewImage(this)">
                <small class="text-gray-600">Max size: 2MB. Formats: JPEG, PNG, JPG, GIF</small>
                <div id="imagePreview" class="image-preview" style="display: none;">
                    <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 150px; margin-top: 10px; border-radius: 8px; border: 1px solid #ddd;">
                    <button type="button" onclick="removeImagePreview()" style="display: block; margin-top: 5px; padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 4px; font-size: 12px; cursor: pointer;">Remove Image</button>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" onclick="closeModal()">Cancel</button>
                <button type="submit">Save Service</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="modal hidden">
    <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 8px; width: 450px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); padding: 0;">
        <div style="padding: 24px 24px 20px 24px;">
            <div style="display: flex; align-items: center; margin-bottom: 16px;">
                <div style="width: 40px; height: 40px; background: #fee2e2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                    <span style="color: #dc2626; font-size: 20px; font-weight: bold;">⚠</span>
                </div>
                <h2 style="margin: 0; font-size: 18px; font-weight: 600; color: #111827;">Delete Service</h2>
            </div>
            <p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px; line-height: 1.5;">
                Are you sure you want to delete this service? This action cannot be undone and will permanently remove the service from the system.
            </p>
            <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px; margin-bottom: 24px;">
                <span style="color: #374151; font-size: 14px; font-style: italic;" id="deleteServiceName"></span>
            </div>
            <div style="display: flex; gap: 12px; justify-content: flex-end;">
                <button onclick="closeDeleteConfirmation()" style="padding: 8px 16px; background: #f9fafb; color: #374151; border: 1px solid #d1d5db; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500;">Cancel</button>
                <button id="confirmDeleteBtn" style="padding: 8px 16px; background: #dc2626; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500;">Delete Service</button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentEditingId = null;

    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value;

    // Notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(n => n.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease-out;
        `;

        // Set background color based on type
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            info: '#3b82f6',
            warning: '#f59e0b'
        };
        notification.style.backgroundColor = colors[type] || colors.info;

        notification.textContent = message;
        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-in';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Add CSS for notification animations and character counter styling
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        .char-counter.warning {
            color: #f59e0b !important;
            font-weight: 600;
        }
        .char-counter.danger {
            color: #ef4444 !important;
            font-weight: 600;
        }
        .text-helper {
            font-style: italic;
        }
    `;
    document.head.appendChild(style);

    // Auto text breaking function
    function autoBreakText(textarea) {
        if (!textarea) return;
        
        let text = textarea.value;
        const maxLineLength = 50; // Approximate characters per line
        
        // Split text into words
        const words = text.split(' ');
        let processedText = '';
        let currentLine = '';
        
        words.forEach((word, index) => {
            // Check if adding this word would exceed line length
            if (currentLine.length + word.length + 1 > maxLineLength && currentLine.length > 0) {
                processedText += currentLine.trim() + '\n';
                currentLine = word + ' ';
            } else {
                currentLine += word + ' ';
            }
            
            // If it's the last word, add the remaining line
            if (index === words.length - 1) {
                processedText += currentLine.trim();
            }
        });
        
        // Only update if the text has changed to avoid cursor jumping
        if (textarea.value !== processedText) {
            const cursorPosition = textarea.selectionStart;
            textarea.value = processedText;
            
            // Restore cursor position (approximately)
            const newCursorPosition = Math.min(cursorPosition, processedText.length);
            textarea.setSelectionRange(newCursorPosition, newCursorPosition);
        }
    }

    // Character counter function
    function updateCharCounter(textarea) {
        if (!textarea) return;
        
        const charCounter = document.querySelector('.char-counter');
        if (!charCounter) return;
        
        const currentLength = textarea.value.length;
        const maxLength = 255;
        
        charCounter.textContent = `${currentLength}/${maxLength} characters`;
        
        // Add warning/danger classes based on character count
        charCounter.classList.remove('warning', 'danger');
        if (currentLength > maxLength * 0.8) {
            charCounter.classList.add('warning');
        }
        if (currentLength >= maxLength) {
            charCounter.classList.add('danger');
        }
    }

    // Add New Service functionality
    function addNewService() {
        currentEditingId = null;
        document.getElementById('modalTitle').textContent = 'Add New Service';
        document.getElementById('serviceForm').reset();
        removeImagePreview();
        document.getElementById('serviceModal').style.display = 'block';
    }

    // Edit Service functionality
    function editService(serviceId) {
        currentEditingId = serviceId;
        
        // Find service data from the DOM
        const serviceCard = document.querySelector(`[data-service-id="${serviceId}"]`);
        if (serviceCard) {
            const name = serviceCard.querySelector('h3').textContent;
            const description = serviceCard.querySelector('p').textContent;
            const duration = serviceCard.querySelector('.detail-item:nth-child(1) span').textContent.replace(' min', '');
            const price = serviceCard.querySelector('.detail-item:nth-child(2) span').textContent.replace('₱', '').replace(',', '');
            const difficulty = serviceCard.querySelector('.difficulty-badge').textContent.toLowerCase();
            const existingImage = serviceCard.querySelector('.service-img');

            document.getElementById('modalTitle').textContent = 'Edit Service';
            document.getElementById('serviceId').value = serviceId;
            document.getElementById('serviceName').value = name;
            document.getElementById('serviceDescription').value = description;
            document.getElementById('serviceDuration').value = duration;
            document.getElementById('servicePrice').value = price;
            document.getElementById('serviceDifficulty').value = difficulty;
            
            // Show existing image if available
            if (existingImage) {
                document.getElementById('previewImg').src = existingImage.src;
                document.getElementById('imagePreview').style.display = 'block';
            } else {
                removeImagePreview();
            }
            
            document.getElementById('serviceModal').style.display = 'block';
        }
    }

    // Delete Service functionality
    function deleteService(serviceId) {
        const serviceCard = document.querySelector(`[data-service-id="${serviceId}"]`);
        if (serviceCard) {
            const serviceName = serviceCard.querySelector('h3').textContent;
            showDeleteConfirmation(serviceId, serviceName);
        }
    }

    // Show delete confirmation popup
    function showDeleteConfirmation(serviceId, serviceName) {
        const deleteModal = document.getElementById('deleteConfirmationModal');
        const serviceNameSpan = document.getElementById('deleteServiceName');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        
        serviceNameSpan.textContent = serviceName;
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('show');
        deleteModal.style.display = 'block';
        
        // Remove any existing event listeners
        const newConfirmBtn = confirmDeleteBtn.cloneNode(true);
        confirmDeleteBtn.parentNode.replaceChild(newConfirmBtn, confirmDeleteBtn);
        
        // Add new event listener for this specific service
        newConfirmBtn.addEventListener('click', function() {
            performServiceDeletion(serviceId);
        });
    }

    // Perform actual service deletion
    function performServiceDeletion(serviceId) {
        fetch(`/admin/services/${serviceId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the service card from DOM
                const serviceCard = document.querySelector(`[data-service-id="${serviceId}"]`);
                if (serviceCard) {
                    serviceCard.remove();
                }
                showNotification(data.message, 'success');
                closeDeleteConfirmation();
            } else {
                showNotification(data.message || 'Failed to delete service', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while deleting the service', 'error');
        });
    }

    // Close delete confirmation popup
    function closeDeleteConfirmation() {
        const deleteModal = document.getElementById('deleteConfirmationModal');
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('show');
        deleteModal.style.display = 'none';
    }

    // Toggle service visibility
    function toggleVisibility(serviceId, makeVisible) {
        fetch(`/admin/services/${serviceId}/toggle`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the toggle buttons
                const serviceCard = document.querySelector(`[data-service-id="${serviceId}"]`);
                const hideBtn = serviceCard.querySelector('.hide-btn');
                const unhideBtn = serviceCard.querySelector('.unhide-btn');
                
                if (data.is_active) {
                    hideBtn.style.display = 'inline-block';
                    unhideBtn.style.display = 'none';
                    serviceCard.classList.remove('hidden');
                    serviceCard.style.display = 'flex';
                } else {
                    hideBtn.style.display = 'none';
                    unhideBtn.style.display = 'inline-block';
                    serviceCard.classList.add('hidden');
                    serviceCard.style.display = 'flex'; // Keep visible but marked as hidden
                }
                
                const action = data.is_active ? 'shown' : 'hidden';
                showNotification(`Service ${action} successfully!`, 'success');
            } else {
                showNotification(data.message || 'Failed to toggle service visibility', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while toggling service visibility', 'error');
        });
    }


    // Image preview functionality
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImagePreview() {
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('previewImg').src = '';
        document.getElementById('serviceImage').value = '';
    }

    // Close Modal
    function closeModal() {
        document.getElementById('serviceModal').style.display = 'none';
        removeImagePreview();
        currentEditingId = null;
    }

    // Save Service functionality
    function saveService() {
        const form = document.getElementById('serviceForm');
        const formData = new FormData(form);
        
        const name = formData.get('name').trim();
        const description = formData.get('description').trim();
        const duration = parseInt(formData.get('duration'));
        const price = parseFloat(formData.get('price'));
        const difficulty = formData.get('difficulty');

        // Validation
        if (!name || !description || !duration || !price || !difficulty) {
            showNotification('Please fill in all fields', 'error');
            return;
        }

        if (duration <= 0 || duration > 300) {
            showNotification('Duration must be between 1 and 300 minutes', 'error');
            return;
        }

        if (price <= 0) {
            showNotification('Price must be greater than 0', 'error');
            return;
        }

        // Prepare form data for submission
        const submitFormData = new FormData();
        submitFormData.append('name', name);
        submitFormData.append('description', description);
        submitFormData.append('duration', duration);
        submitFormData.append('price', price);
        submitFormData.append('difficulty', difficulty);
        submitFormData.append('_token', csrfToken);
        
        // Add image if selected
        const imageFile = formData.get('image');
        if (imageFile && imageFile.size > 0) {
            submitFormData.append('image', imageFile);
        }

        let url = '/admin/services';
        let method = 'POST';
        
        if (currentEditingId) {
            url = `/admin/services/${currentEditingId}`;
            method = 'POST';
            submitFormData.append('_method', 'PUT');
        }

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            body: submitFormData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(data.message, 'success');
                closeModal();
                // Reload the page to show updated services
                window.location.reload();
            } else {
                showNotification(data.message || 'Failed to save service', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred while saving the service', 'error');
        });
    }

    // Handle form submission
    document.getElementById('serviceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveService();
    });

    // Update individual service card
    function updateServiceCard(serviceId) {
        const service = services.find(s => s.id === serviceId);
        const card = document.querySelector(`[data-service-id="${serviceId}"]`);

        if (service && card) {
            // Update card content
            card.querySelector('h3').textContent = service.name;
            card.querySelector('p').textContent = service.description;
            card.querySelector('.detail-item:nth-child(1) span').textContent = `${service.duration} min`;
            card.querySelector('.detail-item:nth-child(2) span').textContent = `₱${service.price}`;
            card.querySelector('.detail-item:nth-child(3) span').textContent = `${service.bookings} bookings`;
            card.querySelector('.detail-item:nth-child(4) span').textContent = `${service.rating} rating`;

            // Update difficulty badge
            const badge = card.querySelector('.difficulty-badge');
            badge.className = `difficulty-badge ${service.difficulty}`;
            badge.textContent = service.difficulty.charAt(0).toUpperCase() + service.difficulty.slice(1);

            // Update visibility state
            if (service.visible) {
                card.classList.remove('hidden');
                card.style.display = 'flex';
            } else {
                card.classList.add('hidden');
                card.style.display = 'flex'; // Keep visible but marked as hidden
            }
        }
    }

    // This function is no longer needed as we use server-side rendering
    function renderServices() {
        // Services are now rendered server-side via Blade template
        // This function is kept for compatibility but does nothing
        console.log('Services rendered via server-side Blade template');
    }

    // Show notification
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
        <span>${message}</span>
    `;

        // Add notification styles if not already added
        if (!document.querySelector('#notification-styles')) {
            const styles = document.createElement('style');
            styles.id = 'notification-styles';
            styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 12px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 600;
                z-index: 10000;
                display: flex;
                align-items: center;
                gap: 10px;
                animation: slideInRight 0.3s ease, fadeOut 0.3s ease 2.7s;
                animation-fill-mode: forwards;
            }
            .notification.success { background-color: #28a745; }
            .notification.error { background-color: #dc3545; }
            .notification.info { background-color: #17a2b8; }
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
        `;
            document.head.appendChild(styles);
        }

        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const serviceModal = document.getElementById('serviceModal');
        const deleteModal = document.getElementById('deleteConfirmationModal');
        
        if (event.target === serviceModal) {
            closeModal();
        }
        
        if (event.target === deleteModal) {
            closeDeleteConfirmation();
        }
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Escape key to close modals
        if (e.key === 'Escape') {
            const deleteModal = document.getElementById('deleteConfirmationModal');
            const serviceModal = document.getElementById('serviceModal');
            
            if (deleteModal && !deleteModal.classList.contains('hidden')) {
                closeDeleteConfirmation();
            } else if (serviceModal && serviceModal.style.display === 'block') {
                closeModal();
            }
        }

        // Ctrl+N to add new service
        if (e.ctrlKey && e.key === 'n') {
            e.preventDefault();
            addNewService();
        }
    });

    // Search functionality (bonus feature)
    function addSearchFunctionality() {
        const header = document.querySelector('.header');
        const searchHTML = `
        <div class="search-container">
            <input type="text" id="searchServices" placeholder="Search services..." onkeyup="searchServices()">
            <i class="fas fa-search"></i>
        </div>
    `;

        // Add search styles
        const searchStyles = `
        .search-container {
            position: relative;
            margin-left: 20px;
        }
        .search-container input {
            padding: 10px 40px 10px 12px;
            border: 2px solid #e9ecef;
            border-radius: 6px;
            font-size: 14px;
            width: 250px;
        }
        .search-container input:focus {
            outline: none;
            border-color: #ff8c42;
        }
        .search-container i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
    `;

        if (!document.querySelector('#search-styles')) {
            const styles = document.createElement('style');
            styles.id = 'search-styles';
            styles.textContent = searchStyles;
            document.head.appendChild(styles);
        }

        header.insertAdjacentHTML('beforeend', searchHTML);
    }

    // Search services function
    function searchServices() {
        const searchTerm = document.getElementById('searchServices').value.toLowerCase();
        const cards = document.querySelectorAll('.service-card');

        cards.forEach(card => {
            const serviceName = card.querySelector('h3').textContent.toLowerCase();
            const serviceDescription = card.querySelector('p').textContent.toLowerCase();

            if (serviceName.includes(searchTerm) || serviceDescription.includes(searchTerm)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Mobile navigation functionality
    function toggleMobileSidebar() {
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarContent = document.getElementById('mobileSidebarContent');

        if (mobileSidebar.classList.contains('show')) {
            closeMobileSidebar();
        } else {
            mobileSidebar.classList.remove('hidden');
            mobileSidebar.classList.add('show');
            setTimeout(() => {
                mobileSidebarContent.style.transform = 'translateX(0)';
            }, 10);
        }
    }

    function closeMobileSidebar() {
        const mobileSidebar = document.getElementById('mobileSidebar');
        const mobileSidebarContent = document.getElementById('mobileSidebarContent');

        mobileSidebarContent.style.transform = 'translateX(-100%)';
        setTimeout(() => {
            mobileSidebar.classList.remove('show');
            mobileSidebar.classList.add('hidden');
        }, 300);
    }

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure all service cards are visible
        const serviceCards = document.querySelectorAll('.service-card');
        serviceCards.forEach(card => {
            card.style.display = 'flex';
            card.style.visibility = 'visible';
        });

        // Add mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileSidebar);
        }

        // Add search functionality
        addSearchFunctionality();

        // Handle window resize for responsive behavior
        window.addEventListener('resize', function() {
            const mobileSidebar = document.getElementById('mobileSidebar');
            if (window.innerWidth >= 768 && mobileSidebar.classList.contains('show')) {
                closeMobileSidebar();
            }
        });
        
        // Add character counter functionality for description textarea
        const descriptionTextarea = document.getElementById('serviceDescription');
        const charCounter = document.querySelector('.char-counter');
        
        if (descriptionTextarea && charCounter) {
            // Update counter on input
            descriptionTextarea.addEventListener('input', function() {
                updateCharCounter(this);
                autoBreakText(this);
            });
            
            // Initialize counter
            updateCharCounter(descriptionTextarea);
        }
    });

    // Export/Import functionality (bonus feature)
    function exportServices() {
        const dataStr = JSON.stringify(services, null, 2);
        const dataBlob = new Blob([dataStr], {
            type: 'application/json'
        });
        const url = URL.createObjectURL(dataBlob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'services-backup.json';
        link.click();
        URL.revokeObjectURL(url);
        showNotification('Services exported successfully!', 'success');
    }

    function importServices(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const importedServices = JSON.parse(e.target.result);
                    services = importedServices;
                    saveServicesToStorage();
                    renderServices();
                    showNotification('Services imported successfully!', 'success');
                } catch (error) {
                    showNotification('Error importing services. Please check the file format.', 'error');
                }
            };
            reader.readAsText(file);
        }
    }
</script>
@endsection