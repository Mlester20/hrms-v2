@extends('layouts.master')

@section('title', 'Admin Profile Settings - HRMS')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Admin Profile Settings</h2>
            <p class="text-muted">Manage your account information and security settings</p>
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bx bx-check-circle me-2"></i>
                    <strong>Success!</strong> Your profile has been updated successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex">
                        <i class="bx bx-error-circle me-2 mt-1"></i>
                        <div>
                            <strong>Oops!</strong> The following errors occurred:
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Admin Info Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bx bx-shield-alt me-2"></i>Admin Profile
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4 text-center pb-3">
                        @if ($user->profile)
                            <img src="{{ asset('storage/' . $user->profile) }}" alt="{{ $user->name }}" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #667eea;">
                        @else
                            <div class="avatar-circle mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem;">
                                <i class="bx bx-user"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-4">
                        <small class="text-muted d-block mb-1">Administrator Name</small>
                        <p class="fw-semibold mb-0 fs-6">{{ $user->name }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <small class="text-muted d-block mb-1">Email Address</small>
                        <p class="fw-semibold mb-0 fs-6">{{ $user->email }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <small class="text-muted d-block mb-1">Account Role</small>
                        <p class="fw-semibold mb-0">
                            <span class="badge bg-danger">
                                <i class="bx bx-shield-quarter me-1"></i>{{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted">Member Since</small>
                        <p class="fw-semibold mb-0 fs-6">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Update Form -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="bx bx-edit me-2"></i>Update Profile Information
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <h6 class="text-secondary mb-3 fw-semibold">
                            <i class="bx bx-info-circle me-2"></i>Basic Information
                        </h6>

                        <!-- Profile Picture Field -->
                        <div class="mb-4">
                            <label for="profile" class="form-label fw-medium">Profile Picture</label>
                            <div class="input-group">
                                <input 
                                    type="file" 
                                    class="form-control @error('profile') is-invalid @enderror" 
                                    id="profile" 
                                    name="profile"
                                    accept="image/*"
                                    onchange="previewImage(this)"
                                >
                                <label class="input-group-text" for="profile">
                                    <i class="bx bx-image me-2"></i>Choose File
                                </label>
                            </div>
                            @error('profile')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">JPG, PNG, or GIF (Max 2MB)</small>
                            @if ($user->profile)
                                <small class="text-muted d-block">Current image: <strong>{{ basename($user->profile) }}</strong></small>
                            @endif
                        </div>

                        <!-- Image Preview -->
                        <div class="mb-4" id="imagePreviewContainer" style="display: none;">
                            <label class="form-label fw-medium">Preview</label>
                            <div class="text-center">
                                <img id="imagePreview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e9ecef;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Full Name</label>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-medium">Email Address</label>
                            <input 
                                type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                id="email" 
                                name="email" 
                                value="{{ old('email', $user->email) }}"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="text-secondary mb-3 fw-semibold">
                            <i class="bx bx-lock-alt me-2"></i>Security Settings
                        </h6>

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-medium text-danger">
                                Current Password <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="password" 
                                class="form-control @error('current_password') is-invalid @enderror" 
                                id="current_password" 
                                name="current_password" 
                                placeholder="Enter your current password to confirm changes"
                                required
                            >
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium">New Password</label>
                            <input 
                                type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                id="password" 
                                name="password" 
                                placeholder="Leave blank to keep current password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-medium">Confirm New Password</label>
                            <input 
                                type="password" 
                                class="form-control @error('password_confirmation') is-invalid @enderror" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                placeholder="Re-type new password"
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 pt-3">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bx bx-save me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-4">
                                <i class="bx bx-arrow-back me-2"></i>Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const previewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            imagePreview.src = e.target.result;
            previewContainer.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection