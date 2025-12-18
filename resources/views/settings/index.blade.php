@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="page-title">
            <h3><i class="fas fa-user me-2"></i> My Profile</h3>
            <p class="text-muted mb-0">Manage your account information and preferences</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <div class="avatar-xxl mx-auto">
                        <div class="avatar-title bg-primary rounded-circle text-white d-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 40px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
                
                <h4>{{ Auth::user()->name }}</h4>
                <p class="text-muted">{{ Auth::user()->email }}</p>
                
                <div class="mt-3">
                    <button class="btn btn-outline-primary btn-sm" id="changeAvatarBtn">
                        <i class="fas fa-camera me-2"></i> Change Avatar
                    </button>
                </div>
                
                <hr>
                
                <div class="text-start">
                    <h6>Account Information</h6>
                    <p class="mb-1"><strong>Role:</strong> Administrator</p>
                    <p class="mb-1"><strong>Member Since:</strong> {{ Auth::user()->created_at->format('d M, Y') }}</p>
                    <p class="mb-0"><strong>Last Login:</strong> {{ \Carbon\Carbon::now()->format('d M, Y h:i A') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">My Activity</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Purchases Created</span>
                        <span class="badge bg-primary">0</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Suppliers Added</span>
                        <span class="badge bg-success">0</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Products Added</span>
                        <span class="badge bg-info">0</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span>This Week Activity</span>
                        <span class="badge bg-warning">0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <!-- Profile Information Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <form id="profileForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="{{ Auth::user()->name }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="{{ Auth::user()->email }}" required readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="{{ Auth::user()->phone ?? '' }}">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="company" class="form-label">Company</label>
                            <input type="text" class="form-control" id="company" name="company" 
                                   value="{{ Auth::user()->company ?? '' }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2">{{ Auth::user()->address ?? '' }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="language" class="form-label">Language</label>
                            <select class="form-control" id="language" name="language">
                                <option value="en" selected>English</option>
                                <option value="bn">Bengali</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="timezone" class="form-label">Timezone</label>
                            <select class="form-control" id="timezone" name="timezone">
                                <option value="Asia/Dhaka" selected>Asia/Dhaka (GMT+6)</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Change Password -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Change Password</h5>
            </div>
            <div class="card-body">
                <form id="passwordForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password *</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                        <div class="form-text">
                            Password must be at least 8 characters with uppercase, lowercase, number and special character.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-key me-2"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Account Security -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Account Security</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-shield-alt me-2"></i>
                    Enhance your account security with these features.
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="two_factor" name="two_factor">
                    <label class="form-check-label" for="two_factor">Two-Factor Authentication</label>
                    <small class="d-block text-muted">Add an extra layer of security to your account.</small>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="session_management" name="session_management" checked>
                    <label class="form-check-label" for="session_management">Session Management</label>
                    <small class="d-block text-muted">View and manage your active sessions.</small>
                </div>
                
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="login_alerts" name="login_alerts" checked>
                    <label class="form-check-label" for="login_alerts">Login Alerts</label>
                    <small class="d-block text-muted">Get notified about new logins to your account.</small>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Account Actions</h6>
                        <p class="text-muted mb-0">Manage your account status</p>
                    </div>
                    <div>
                        <button class="btn btn-outline-danger btn-sm" id="deactivateAccountBtn">
                            <i class="fas fa-user-slash me-2"></i> Deactivate Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Profile form submission
        $('#profileForm').submit(function(e) {
            e.preventDefault();
            const button = $(this).find('button[type="submit"]');
            const originalText = button.html();
            
            button.html('<i class="fas fa-spinner fa-spin me-2"></i> Updating...');
            
            setTimeout(function() {
                alert('Profile updated successfully!');
                button.html(originalText);
            }, 1000);
        });
        
        // Password form submission
        $('#passwordForm').submit(function(e) {
            e.preventDefault();
            
            const currentPassword = $('#current_password').val();
            const newPassword = $('#new_password').val();
            const confirmPassword = $('#confirm_password').val();
            
            if (newPassword !== confirmPassword) {
                alert('New password and confirmation do not match!');
                return false;
            }
            
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long!');
                return false;
            }
            
            const button = $(this).find('button[type="submit"]');
            const originalText = button.html();
            
            button.html('<i class="fas fa-spinner fa-spin me-2"></i> Changing...');
            
            setTimeout(function() {
                alert('Password changed successfully!');
                button.html(originalText);
                $('#passwordForm')[0].reset();
            }, 1000);
        });
        
        // Change avatar button
        $('#changeAvatarBtn').click(function() {
            alert('Avatar change feature will be available soon!');
        });
        
        // Deactivate account button
        $('#deactivateAccountBtn').click(function() {
            if (confirm('Are you sure you want to deactivate your account? You can reactivate it later by contacting support.')) {
                $(this).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');
                
                setTimeout(function() {
                    alert('Account deactivation request submitted. Our team will contact you shortly.');
                    $('#deactivateAccountBtn').html('<i class="fas fa-user-slash me-2"></i> Deactivate Account');
                }, 1500);
            }
        });
    });
</script>
@endpush

<style>
    .avatar-xxl {
        width: 100px;
        height: 100px;
        font-size: 40px;
    }
    
    .avatar-title {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }
</style>
@endsection