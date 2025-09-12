@extends('admin.layouts.app')

@php
$activeRoute = 'admin.service';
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
        padding: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #e1e8ed;
        min-height: 280px;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 100%;
    }

    .service-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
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

    /* Hidden service state - blurred instead of vanished */
    .service-card.hidden {
        filter: blur(2px);
        opacity: 0.5;
        background-color: #f8f9fa;
        pointer-events: none;
        position: relative;
    }

    .service-card.hidden::before {
        content: "HIDDEN";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(220, 53, 69, 0.9);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 12px;
        z-index: 10;
        letter-spacing: 1px;
    }

    .service-card.hidden .service-content h3 {
        text-decoration: line-through;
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
            <!-- Deep Tissue Massage -->
            <div class="service-card" data-service-id="1">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(1)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(1)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge high">High</span>
                </div>

                <div class="service-content">
                    <h3>Deep Tissue Massage</h3>
                    <p>Therapeutic massage targeting deep muscle tissue</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>156 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.8 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(1, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(1, false)">Hide</button>
                </div>
            </div>

            <!-- Combination Massage -->
            <div class="service-card" data-service-id="2">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(2)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(2)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge high">High</span>
                </div>

                <div class="service-content">
                    <h3>Combination Massage</h3>
                    <p>Mainly deep tissue massage, combining stretching and pressure techniques to relieve tension and improve flexibility.</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>124 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.7 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(2, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(2, false)">Hide</button>
                </div>
            </div>

            <!-- Swedish Massage -->
            <div class="service-card" data-service-id="3">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(3)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(3)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge medium">Medium</span>
                </div>

                <div class="service-content">
                    <h3>Swedish Massage</h3>
                    <p>Classic relaxation massage with gentle strokes</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>124 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.7 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(3, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(3, false)">Hide</button>
                </div>
            </div>

            <!-- Shiatsu Massage -->
            <div class="service-card" data-service-id="4">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(4)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(4)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge medium">Medium</span>
                </div>

                <div class="service-content">
                    <h3>Shiatsu Massage</h3>
                    <p>Shiatsu massage uses gentle pressure to balance energy without using oil.</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>98 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.8 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(4, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(4, false)">Hide</button>
                </div>
            </div>

            <!-- Thai Massage -->
            <div class="service-card" data-service-id="5">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(5)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(5)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge medium">Medium</span>
                </div>

                <div class="service-content">
                    <h3>Thai Massage</h3>
                    <p>Combines acupressure, assisted yoga poses</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>98 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.9 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(5, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(5, false)">Hide</button>
                </div>
            </div>

            <!-- Aromatherapy Massage -->
            <div class="service-card" data-service-id="6">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(6)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(6)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge low">Low</span>
                </div>

                <div class="service-content">
                    <h3>Aromatherapy Massage</h3>
                    <p>Massage with essential oils for relaxation</p>

                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>90 min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱1000</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>67 bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>4.6 rating</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(6, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(6, false)">Hide</button>
                </div>
            </div>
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
        <form id="serviceForm">
            <div class="form-group">
                <label for="serviceName">Service Name:</label>
                <input type="text" id="serviceName" required>
            </div>
            <div class="form-group">
                <label for="serviceDescription">Description:</label>
                <textarea id="serviceDescription" required></textarea>
            </div>
            <div class="form-group">
                <label for="serviceDuration">Duration (minutes):</label>
                <input type="number" id="serviceDuration" required>
            </div>
            <div class="form-group">
                <label for="servicePrice">Price (₱):</label>
                <input type="number" id="servicePrice" required>
            </div>
            <div class="form-group">
                <label for="serviceDifficulty">Difficulty:</label>
                <select id="serviceDifficulty" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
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
    // Services data storage with localStorage persistence
    const defaultServices = [{
            id: 1,
            name: "Couple Massage",
            description: "Therapeutic massage targeting deep muscle tissue",
            duration: 120,
            price: 1000,
            bookings: 156,
            rating: 4.8,
            difficulty: "high",
            visible: true
        },
        {
            id: 2,
            name: "Combination Massage",
            description: "Mainly deep tissue massage, combining stretching and pressure techniques to relieve tension and improve flexibility.",
            duration: 120,
            price: 1000,
            bookings: 15,
            rating: 4.7,
            difficulty: "high",
            visible: true
        },
        {
            id: 3,
            name: "Swedish Massage",
            description: "Classic relaxation massage with gentle strokes",
            duration: 120,
            price: 1000,
            bookings: 24,
            rating: 4.7,
            difficulty: "medium",
            visible: true
        },
        {
            id: 4,
            name: "Shiatsu Massage",
            description: "Shiatsu massage uses gentle pressure to balance energy without using oil.",
            duration: 120,
            price: 1000,
            bookings: 19,
            rating: 4.8,
            difficulty: "medium",
            visible: true
        },
        {
            id: 5,
            name: "Thai Massage",
            description: "Combines acupressure, assisted yoga poses",
            duration: 120,
            price: 1000,
            bookings: 21,
            rating: 4.9,
            difficulty: "medium",
            visible: true
        },
        {
            id: 6,
            name: " J4win Signatured Massage",
            description: "Massage with essential oils for relaxation",
            duration: 120,
            price: 1000,
            bookings: 23,
            rating: 4.6,
            difficulty: "low",
            visible: true
        }
    ];

    // Load services from localStorage or use defaults
    let services = loadServicesFromStorage();

    let currentEditingId = null;

    // Storage functions
    function saveServicesToStorage() {
        try {
            localStorage.setItem('mamamo_services', JSON.stringify(services));
        } catch (error) {
            console.error('Error saving services to localStorage:', error);
        }
    }

    function loadServicesFromStorage() {
        try {
            const stored = localStorage.getItem('mamamo_services');
            if (stored) {
                return JSON.parse(stored);
            }
        } catch (error) {
            console.error('Error loading services from localStorage:', error);
        }
        return [...defaultServices];
    }

    // Add New Service functionality
    function addNewService() {
        currentEditingId = null;
        document.getElementById('modalTitle').textContent = 'Add New Service';
        document.getElementById('serviceForm').reset();
        document.getElementById('serviceModal').style.display = 'block';
    }

    // Edit Service functionality
    function editService(serviceId) {
        currentEditingId = serviceId;
        const service = services.find(s => s.id === serviceId);

        if (service) {
            document.getElementById('modalTitle').textContent = 'Edit Service';
            document.getElementById('serviceName').value = service.name;
            document.getElementById('serviceDescription').value = service.description;
            document.getElementById('serviceDuration').value = service.duration;
            document.getElementById('servicePrice').value = service.price;
            document.getElementById('serviceDifficulty').value = service.difficulty;
            document.getElementById('serviceModal').style.display = 'block';
        }
    }

    // Delete Service functionality
    function deleteService(serviceId) {
        const service = services.find(s => s.id === serviceId);
        if (service) {
            showDeleteConfirmation(serviceId, service.name);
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
        services = services.filter(s => s.id !== serviceId);
        saveServicesToStorage();
        renderServices();
        showNotification('Service deleted successfully!', 'success');
        closeDeleteConfirmation();
    }

    // Close delete confirmation popup
    function closeDeleteConfirmation() {
        const deleteModal = document.getElementById('deleteConfirmationModal');
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('show');
        deleteModal.style.display = 'none';
    }

    // Toggle Visibility functionality
    function toggleVisibility(serviceId, visible) {
        const service = services.find(s => s.id === serviceId);
        if (service) {
            service.visible = visible;
            saveServicesToStorage();
            updateServiceCard(serviceId);
            const action = visible ? 'unhidden' : 'hidden';
            showNotification(`Service ${action} successfully!`, 'info');
        }
    }

    // Close Modal
    function closeModal() {
        document.getElementById('serviceModal').style.display = 'none';
        currentEditingId = null;
    }

    // Handle form submission
    document.getElementById('serviceForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = {
            name: document.getElementById('serviceName').value,
            description: document.getElementById('serviceDescription').value,
            duration: parseInt(document.getElementById('serviceDuration').value),
            price: parseInt(document.getElementById('servicePrice').value),
            difficulty: document.getElementById('serviceDifficulty').value
        };

        if (currentEditingId) {
            // Edit existing service
            const service = services.find(s => s.id === currentEditingId);
            if (service) {
                Object.assign(service, formData);
                saveServicesToStorage();
                updateServiceCard(currentEditingId);
                showNotification('Service updated successfully!', 'success');
            }
        } else {
            // Add new service
            const newService = {
                id: Math.max(...services.map(s => s.id)) + 1,
                ...formData,
                bookings: 0,
                rating: 0,
                visible: true
            };
            services.unshift(newService);
            saveServicesToStorage();
            renderServices();
            showNotification('Service added successfully!', 'success');
        }

        closeModal();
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
                card.style.display = 'block';
            } else {
                card.classList.add('hidden');
                card.style.display = 'block'; // Keep visible but blurred
            }
        }
    }

    // Render all services (for adding new services)
    function renderServices() {
        const grid = document.querySelector('.services-grid');
        grid.innerHTML = '';

        services.forEach(service => {
            const cardHTML = `
            <div class="service-card ${!service.visible ? 'hidden' : ''}" data-service-id="${service.id}" style="display: block;">
                <div class="card-header">
                    <div class="card-actions">
                        <button class="edit-btn" onclick="editService(${service.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-btn" onclick="deleteService(${service.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <span class="difficulty-badge ${service.difficulty}">${service.difficulty.charAt(0).toUpperCase() + service.difficulty.slice(1)}</span>
                </div>
                
                <div class="service-content">
                    <h3>${service.name}</h3>
                    <p>${service.description}</p>
                    
                    <div class="service-details">
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>${service.duration} min</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-peso-sign"></i>
                            <span>₱${service.price}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-users"></i>
                            <span>${service.bookings} bookings</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-star"></i>
                            <span>${service.rating} rating</span>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button class="unhide-btn" onclick="toggleVisibility(${service.id}, true)">Unhide</button>
                    <button class="hide-btn" onclick="toggleVisibility(${service.id}, false)">Hide</button>
                </div>
            </div>
        `;
            grid.innerHTML += cardHTML;
        });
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
                card.style.display = 'block';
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
        // Load and render services from storage
        renderServices();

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