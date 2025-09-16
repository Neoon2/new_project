@extends('admin.layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">User Details: {{ $user->full_name }}</h3>
                    <div>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Users
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- User Avatar and Basic Info -->
                        <div class="col-md-4">
                            <div class="text-center mb-4">
                                @if($user->image)
                                    <img src="{{ asset('storage/' . $user->image) }}" 
                                         class="rounded-circle mb-3" width="150" height="150" alt="User Avatar">
                                @else
                                    <div class="bg-secondary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                                         style="width: 150px; height: 150px;">
                                        <i class="fas fa-user fa-4x text-white"></i>
                                    </div>
                                @endif
                                
                                <h4>{{ $user->full_name }}</h4>
                                <p class="text-muted">{{ $user->email }}</p>
                                
                                <!-- Status Badges -->
                                <div class="mb-3">
                                    <span class="badge bg-{{ $user->user_type == 'admin' ? 'warning' : 'info' }} me-1">
                                        {{ ucfirst($user->user_type) }}
                                    </span>
                                    
                                    @if($user->is_blocked)
                                        <span class="badge bg-warning me-1">Blocked</span>
                                    @elseif($user->is_active)
                                        <span class="badge bg-success me-1">Active</span>
                                    @else
                                        <span class="badge bg-secondary me-1">Inactive</span>
                                    @endif
                                </div>
                                
                                <!-- Quick Actions -->
                                <div class="d-grid gap-2">
                                    @if($user->is_blocked)
                                        <form method="POST" action="{{ route('admin.users.unblock', $user) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm w-100" 
                                                    onclick="return confirm('Are you sure you want to unblock this user?')">
                                                <i class="fas fa-unlock"></i> Unblock User
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-warning btn-sm w-100" 
                                                data-bs-toggle="modal" data-bs-target="#blockModal">
                                            <i class="fas fa-lock"></i> Block User
                                        </button>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }} btn-sm w-100" 
                                                onclick="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this user?')">
                                            <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }}"></i> 
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Details -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Personal Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>First Name:</strong></td>
                                            <td>{{ $user->first_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Name:</strong></td>
                                            <td>{{ $user->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Phone:</strong></td>
                                            <td>{{ $user->phone ?? 'Not provided' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Gender:</strong></td>
                                            <td>{{ $user->gender ? ucfirst($user->gender) : 'Not specified' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5>Account Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>User ID:</strong></td>
                                            <td>{{ $user->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>User Type:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $user->user_type == 'admin' ? 'warning' : 'info' }}">
                                                    {{ ucfirst($user->user_type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                @if($user->is_blocked)
                                                    <span class="badge bg-warning">Blocked</span>
                                                @elseif($user->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Joined:</strong></td>
                                            <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Updated:</strong></td>
                                            <td>{{ $user->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if($user->is_blocked)
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        <h6><i class="fas fa-exclamation-triangle"></i> User is Blocked</h6>
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <td><strong>Blocked Date:</strong></td>
                                                <td>{{ $user->blocked_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Reason:</strong></td>
                                                <td>{{ $user->blocked_reason }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <!-- User Statistics -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h5>User Statistics</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body text-center">
                                                    <h4>{{ $user->appointments()->count() ?? 0 }}</h4>
                                                    <p class="mb-0">Total Appointments</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-success text-white">
                                                <div class="card-body text-center">
                                                    <h4>{{ $user->appointments()->where('status', 'confirmed')->count() ?? 0 }}</h4>
                                                    <p class="mb-0">Confirmed Appointments</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-info text-white">
                                                <div class="card-body text-center">
                                                    <h4>{{ $user->appointments()->where('status', 'pending')->count() ?? 0 }}</h4>
                                                    <p class="mb-0">Pending Appointments</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Block Modal -->
@if(!$user->is_blocked)
<div class="modal fade" id="blockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.block', $user) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Block User: {{ $user->full_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="blocked_reason" class="form-label">Reason for blocking</label>
                        <textarea class="form-control" id="blocked_reason" 
                                  name="blocked_reason" rows="3" required 
                                  placeholder="Please provide a reason for blocking this user..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Block User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
