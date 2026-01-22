<x-layout>
    <div class="profile-edit-enhanced">
        <div class="container-fluid px-4 py-4">
            <!-- Enhanced Header -->
            <div class="enhanced-edit-header mb-4">
                <div class="header-content-wrapper">
                    <div class="header-left-section">
                        <div class="breadcrumb-nav mb-2">
                            <a href="{{route('dashboard')}}" class="breadcrumb-link">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                            <i class="bi bi-chevron-right mx-2"></i>
                            <a href="{{route('profile.admin.view')}}" class="breadcrumb-link">Profile</a>
                            <i class="bi bi-chevron-right mx-2"></i>
                            <span class="breadcrumb-current">Edit</span>
                        </div>
                        <h1 class="enhanced-edit-title">
                            <div class="title-icon-wrapper-edit">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            Edit Profile
                        </h1>
                        <p class="header-description">Update your personal information and social links</p>
                    </div>
                    <a href="{{route('profile.admin.view')}}" class="btn-back-enhanced">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Profile</span>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- Form Section -->
                <div class="col-lg-8">
                    <div class="enhanced-edit-form-card">
                        <form id="profileForm" action="{{ route('profile.save' ,$user->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Enhanced Profile Image Section -->
                            <div class="enhanced-form-section">
                                <div class="enhanced-section-header">
                                    <div class="section-icon-wrapper camera-icon">
                                        <i class="bi bi-camera-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-enhanced">Profile Picture</h3>
                                        <p class="section-subtitle">Upload a professional photo</p>
                                    </div>
                                </div>
                                <div class="enhanced-image-upload-area">
                                    <div class="enhanced-image-preview-wrapper">
                                        <div class="enhanced-image-preview" id="imagePreview">
                                            @if($user->image)
                                                <img src="{{ asset('storage/' . $user->image) }}" alt="Profile">
                                            @else
                                                <i class="bi bi-person-circle"></i>
                                            @endif
                                        </div>
                                        <div class="enhanced-upload-overlay" onclick="document.getElementById('profileImage').click()">
                                            <i class="bi bi-camera"></i>
                                            <span>Change Photo</span>
                                        </div>
                                    </div>
                                    <div class="upload-actions">
                                        <input type="file" id="profileImage" name="image" class="d-none" accept="image/*">
                                        <button type="button" class="btn-upload-enhanced" onclick="document.getElementById('profileImage').click()">
                                            <i class="bi bi-cloud-upload-fill me-2"></i>Upload Photo
                                        </button>
                                        <p class="upload-info">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Recommended: Square image, at least 400x400px (JPG, PNG)
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Enhanced Basic Information Section -->
                            <div class="enhanced-form-section">
                                <div class="enhanced-section-header">
                                    <div class="section-icon-wrapper person-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-enhanced">Basic Information</h3>
                                        <p class="section-subtitle">Your personal details</p>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            Full Name <span class="required-star">*</span>
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-person input-icon"></i>
                                            <input type="text" name="name" class="enhanced-input" placeholder="Enter your full name" value="{{ $user->name }}" required>
                                        </div>
                                        @error('name')
                                        <span class="enhanced-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            Username
                                            <span class="label-badge">Read Only</span>
                                        </label>
                                        <div class="enhanced-input-wrapper disabled-input">
                                            <i class="bi bi-at input-icon"></i>
                                            <input type="text" class="enhanced-input" value="{{ $user->username }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="enhanced-label">
                                            Email Address
                                            <span class="label-badge">Verified</span>
                                        </label>
                                        <div class="enhanced-input-wrapper disabled-input">
                                            <i class="bi bi-envelope input-icon"></i>
                                            <input type="email" class="enhanced-input" value="{{ $user->email }}" disabled>
                                            <i class="bi bi-check-circle-fill verified-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Enhanced Social Media Section -->
                            <div class="enhanced-form-section">
                                <div class="enhanced-section-header">
                                    <div class="section-icon-wrapper social-icon">
                                        <i class="bi bi-share-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="section-title-enhanced">Social Media Links</h3>
                                        <p class="section-subtitle">Connect your social profiles</p>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-facebook social-icon-label facebook-color"></i>Facebook
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="facebook" class="enhanced-input" placeholder="https://facebook.com/yourprofile" value="{{ $user->facebook }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-twitter social-icon-label twitter-color"></i>Twitter
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="twitter" class="enhanced-input" placeholder="https://twitter.com/yourprofile" value="{{ $user->twitter }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-instagram social-icon-label instagram-color"></i>Instagram
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="instagram" class="enhanced-input" placeholder="https://instagram.com/yourprofile" value="{{ $user->instagram }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-linkedin social-icon-label linkedin-color"></i>LinkedIn
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="linkedin" class="enhanced-input" placeholder="https://linkedin.com/in/yourprofile" value="{{ $user->linkedin }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-github social-icon-label github-color"></i>GitHub
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="github" class="enhanced-input" placeholder="https://github.com/yourprofile" value="{{ $user->github }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="enhanced-label">
                                            <i class="bi bi-globe social-icon-label website-color"></i>Personal Website
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-link-45deg input-icon"></i>
                                            <input type="url" name="website" class="enhanced-input" placeholder="https://yourwebsite.com" value="{{ $user->website }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="enhanced-label">
                                            <i class="bi bi-whatsapp social-icon-label whatsapp-color"></i>WhatsApp
                                        </label>
                                        <div class="enhanced-input-wrapper">
                                            <i class="bi bi-telephone-fill input-icon"></i>
                                            <input type="text" name="whatsapp" class="enhanced-input" placeholder="+1234567890" value="{{ $user->whatsapp }}">
                                        </div>
                                        <small class="input-hint">
                                            <i class="bi bi-info-circle me-1"></i>Include country code (e.g., +92)
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Enhanced Submit Section -->
                            <div class="enhanced-form-actions">
                                <button type="submit" class="btn-save-enhanced">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Save Changes
                                </button>
                                <a href="{{route('profile.admin.view')}}" class="btn-cancel-enhanced">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Enhanced Preview Section -->
                <div class="col-lg-4">
                    <div class="enhanced-preview-panel">
                        <div class="preview-panel-header">
                            <div class="header-icon-circle">
                                <i class="bi bi-eye"></i>
                            </div>
                            <div>
                                <h5 class="panel-title">Live Preview</h5>
                                <p class="panel-subtitle">Real-time changes</p>
                            </div>
                        </div>
                        <div class="enhanced-mini-preview">
                            <div class="preview-card-inner">
                                <div class="enhanced-mini-image-wrapper">
                                    <div class="mini-image-ring"></div>
                                    <div class="enhanced-mini-image" id="miniImagePreview">
                                        @if($user->image)
                                            <img src="{{ asset('storage/' . $user->image) }}" alt="Profile">
                                        @else
                                            <i class="bi bi-person-circle"></i>
                                        @endif
                                    </div>
                                </div>
                                <h6 class="enhanced-mini-name" id="previewName">{{ $user->name }}</h6>
                                <p class="enhanced-mini-username">@ {{ $user->username }}</p>
                                <div class="enhanced-mini-email">
                                    <i class="bi bi-envelope"></i>
                                    <span>{{ $user->email }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="enhanced-preview-tip">
                            <div class="tip-icon">
                                <i class="bi bi-lightbulb-fill"></i>
                            </div>
                            <div class="tip-content">
                                <p class="tip-title">Preview Mode</p>
                                <p class="tip-text">Changes appear after saving</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Preview uploaded profile image
        document.getElementById('profileImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('imagePreview');
                    const miniPreview = document.getElementById('miniImagePreview');
                    const imgHTML = `<img src="${event.target.result}" alt="Profile">`;
                    preview.innerHTML = imgHTML;
                    miniPreview.innerHTML = imgHTML;
                }
                reader.readAsDataURL(file);
            }
        });

        // Live name preview
        document.querySelector('input[name="name"]').addEventListener('input', function(e) {
            document.getElementById('previewName').textContent = e.target.value || '{{ $user->name }}';
        });
    </script>
</x-layout>
