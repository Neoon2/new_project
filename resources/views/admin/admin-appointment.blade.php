@extends('admin.layouts.app')

@php
$activeRoute = 'admin.appointment';
@endphp

@section('content')
<!-- Appointments Content -->
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Appointments</h2>
        <p class="text-gray-600">Manage all massage appointments</p>
    </div>

   

    <!-- Appointments Table -->
    <div class="card p-6">
        <div class="relative">
            <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0 z-10">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Customer</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Service</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Therapist</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Time</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Status</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($appointments as $appointment)
                    <tr>
                        <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                            <div class="flex items-center">
                                <div class="ml-2 sm:ml-4">
                                    <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                    <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                            <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                            <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                        <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</td>
                        <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                            @php
                                $statusClasses = [
                                    'confirmed' => 'bg-green-100 text-green-800 border-green-200',
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                                $statusClass = $statusClasses[strtolower($appointment['status'])] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $statusClass }}">
                                {{ ucfirst($appointment['status']) }}
                            </span>
                        </td>
                        <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm font-medium sm:px-6">
                            <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors">View</button>
                                <a href="{{ route('appointment.accept', ['appointment' => $appointment['id']]) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-2 py-1 rounded border border-indigo-200 transition-colors">Accept</a>
                                <a href="{{ route('appointment.cancel', ['appointment' => $appointment['id']]) }}" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-2 py-1 rounded border border-red-200 transition-colors">Cancel</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Detail Modal -->
<div id="appointmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50 flex items-center justify-center">
    <div class="relative mx-auto p-6 border max-w-4xl w-11/12 max-h-[90vh] shadow-lg rounded-lg bg-white">
        <div>
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Appointment Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
            </div>
            
            <!-- Modal Body -->
            <div class="mt-4 space-y-4 overflow-y-auto max-h-[70vh]" id="appointmentDetails">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
// Appointment data for JavaScript access
const appointments = @json($appointments);

function viewAppointment(appointmentId) {
    const appointment = appointments.find(app => app.id === appointmentId);
    if (!appointment) {
        alert('Appointment not found');
        return;
    }
    
    // Debug: Log appointment data to console
    console.log('Appointment data:', appointment);
    
    // Format the appointment time
    const appointmentDate = new Date(appointment.date + ' ' + appointment.time);
    const appointmentTime = appointmentDate.toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
    
    // Format the created date
    const createdDate = new Date(appointment.created_at).toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
    
    // Status badge styling
    const statusClasses = {
        'confirmed': 'bg-green-100 text-green-800 border-green-200',
        'pending': 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'cancelled': 'bg-red-100 text-red-800 border-red-200'
    };
    const statusClass = statusClasses[appointment.status.toLowerCase()] || 'bg-gray-100 text-gray-800 border-gray-200';
    
    // Populate modal content
    document.getElementById('appointmentDetails').innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-3">
                 <div class="bg-gray-100 p-3 rounded-lg ">
                    <h4 class="font-semibold text-gray-700 mb-2">Customer Information</h4>
                    <p><span class="font-medium">Name:</span> ${appointment.name}</p>
                    <p><span class="font-medium">Email:</span> ${appointment.email || 'N/A'}</p>
                    <p><span class="font-medium">Phone:</span> ${appointment.phone || 'N/A'}</p>
                    <p><span class="font-medium">Appointment ID:</span> A-${appointment.id}</p>
                </div>
                
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Service Details</h4>
                    <p><span class="font-medium">Service:</span> ${appointment.service}</p>
                    <p><span class="font-medium">Duration:</span> ${appointment.hours * 60} minutes</p>
                    <p><span class="font-medium">Price:</span> ₱${appointment.price ? Number(appointment.price).toFixed(2) : '0.00'}</p>
                    <p><span class="font-medium">Therapist:</span> Ms. ${appointment.therapist}</p>
                </div>
            </div>
            
            <div class="space-y-3">
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Appointment Schedule</h4>
                    <p><span class="font-medium">Date & Time:</span> ${appointmentTime}</p>
                    <p><span class="font-medium">Branch:</span> ${appointment.branch || 'Main Branch'}</p>
                    <p><span class="font-medium">Service Type:</span> ${appointment.service_type ? appointment.service_type.charAt(0).toUpperCase() + appointment.service_type.slice(1) : 'Clinic'}</p>
                </div>
                
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Status & Tracking</h4>
                    <p><span class="font-medium">Status:</span> 
                        <span class="px-2 py-1 text-xs font-semibold rounded-full border ${statusClass}">
                            ${appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1)}
                        </span>
                    </p>
                    <p><span class="font-medium">Booked On:</span> ${createdDate}</p>
                </div>
                
                ${appointment.notes ? `
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Special Notes</h4>
                    <p class="text-sm text-gray-600">${appointment.notes}</p>
                </div>
                ` : ''}
            </div>
        </div>
        
        ${appointment.address ? `
        <div class="mt-4 bg-blue-50 p-3 rounded-lg">
            <h4 class="font-semibold text-blue-700 mb-2">Service Address</h4>
            <p class="text-sm text-blue-600">${appointment.address}</p>
        </div>
        ` : ''}
    `;
    
    // Show modal
    document.getElementById('appointmentModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('appointmentModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('appointmentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>
@endsection