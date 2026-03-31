@extends('layouts.user')

@section('title', 'Edit Profile')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="h3 fw-bold mb-2">Profile Settings</h2>
        <p class="text-muted">Manage your account information and security settings</p>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> Your profile has been updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> The following errors occurred:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Profile Information Card -->
        <div class="col-lg-4">
            <div class="card border">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0">Profile Information</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4 pb-3">
                        @if ($user->profile)
                            <img src="{{ asset('storage/' . $user->profile) }}" alt="{{ $user->name }}" class="rounded" style="width: 120px; height: 120px; object-fit: cover; border: 2px solid #0d6efd;">
                        @else
                            <div style="width: 120px; height: 120px; background-color: #f5f6f7; border: 2px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <i class="bi bi-person" style="font-size: 50px; color: #6c757d;"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Full Name</label>
                        <p class="mb-0">{{ $user->name }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Email Address</label>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Account Role</label>
                        <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                    </div>

                    <hr class="my-3">

                    <div>
                        <label class="form-label small fw-semibold text-muted">Member Since</label>
                        <p class="mb-0">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Form Card -->
        <div class="col-lg-8">
            <div class="card border">
                <div class="card-header bg-white border-bottom">
                    <h6 class="fw-bold mb-0">Update Profile</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <h6 class="fw-bold text-uppercase small mb-4">Basic Information</h6>

                        <!-- Profile Picture Field -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Profile Picture</label>
                            <input 
                                type="file" 
                                class="form-control @error('profile') is-invalid @enderror" 
                                name="profile"
                                accept="image/*"
                                onchange="previewImage(this)"
                            >
                            @error('profile')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">JPG, PNG, or GIF (Max 2MB)</small>
                            @if ($user->profile)
                                <small class="text-muted d-block">Current image: <strong>{{ basename($user->profile) }}</strong></small>
                            @endif
                        </div>

                        <!-- Image Preview -->
                        <div class="mb-3" id="imagePreviewContainer" style="display: none;">
                            <label class="form-label small fw-semibold">Preview</label>
                            <div class="text-center">
                                <img id="imagePreview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e9ecef;">
                            </div>
                        </div>

                        <!-- Name Field -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                name="name" 
                                value="{{ old('name', $user->name) }}"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email Address</label>
                            <input 
                                type="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                name="email" 
                                value="{{ old('email', $user->email) }}"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        
                        <h6 class="fw-bold text-uppercase small mb-4">Security Settings</h6>

                        <!-- Current Password (Required) -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Current Password <span class="text-danger">*</span></label>
                            <input 
                                type="password" 
                                class="form-control @error('current_password') is-invalid @enderror" 
                                name="current_password" 
                                placeholder="Enter your current password"
                                required
                            >
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Required to confirm changes</small>
                        </div>

                        <!-- New Password (Optional) -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Password</label>
                            <input 
                                type="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                name="password" 
                                placeholder="Leave empty to keep current password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Confirm New Password</label>
                            <input 
                                type="password" 
                                class="form-control @error('password_confirmation') is-invalid @enderror" 
                                name="password_confirmation" 
                                placeholder="Re-enter new password"
                            >
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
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
