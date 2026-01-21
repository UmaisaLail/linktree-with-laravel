<x-layout>
    <div class="profile-form">
        <div class="container ">
            <div class="form-container">
                <h1 class="form-title">Create Your Profile</h1>
                <p class="form-subtitle">Fill in your information to create a Tree Link page</p>

                <form id="profileForm" action="{{ route('profile.save' ,$user->id) }}" method="POST" enctype="multipart/form-data"  >
                    @csrf
                    @method('PUT')
                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <h3 class="section-title">Basic Information</h3>

                        <div class="profile-upload">
                            <div class="profile-preview">
                                <i class="bi bi-person"></i>
                            </div>
                            <input type="file" id="profileImage" name="image" class="form-control d-none" accept="image/*">
                            <button type="button" class="upload-btn" onclick="document.getElementById('profileImage').click()">
                                <i class="bi bi-camera me-2"></i>Upload Profile Picture
                            </button>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="Full Name" class="form-label required-field">Full Name</label>
                                <input type="text" name="name" class="form-control" id="firstName" placeholder="Enter your full name" value="{{ $user->name }}" >
                                @error('name')
                                <span class="alert text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="User" class="form-label required-field">User Name</label>
                                <input type="text" name="username" class="form-control" id="lastName" placeholder="@ {{ $user->username }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label required-field">Email Address</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="{{ $user->email }}" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Section -->
                    <div class="form-section">
                        <h3 class="section-title">Social Media Links</h3>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="facebook" class="form-label">Facebook</label>
                                <div class="social-input">
                                    <i class="bi bi-facebook social-icon facebook-icon"></i>
                                    <input type="url" name="facebook" class="form-control" id="facebook" placeholder="Facebook profile URL" value="{{ $user->facebook }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="twitter" class="form-label">Twitter</label>
                                <div class="social-input">
                                    <i class="bi bi-twitter social-icon twitter-icon"></i>
                                    <input type="url" name="twitter" class="form-control" id="twitter" placeholder="Twitter profile URL" value="{{ $user->twitter }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="instagram" class="form-label">Instagram</label>
                                <div class="social-input">
                                    <i class="bi bi-instagram social-icon instagram-icon"></i>
                                    <input type="url" name="instagram" class="form-control" id="instagram" placeholder="Instagram profile URL" value="{{ $user->instagram }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">LinkedIn</label>
                                <div class="social-input">
                                    <i class="bi bi-linkedin social-icon linkedin-icon"></i>
                                    <input type="url" name="linkedin" class="form-control" id="linkedin" placeholder="LinkedIn profile URL" value="{{ $user->linkedin }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="github" class="form-label">GitHub</label>
                                <div class="social-input">
                                    <i class="bi bi-github social-icon github-icon"></i>
                                    <input type="url" name="github" class="form-control" id="github" placeholder="GitHub profile URL" value="{{ $user->github }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="website" class="form-label">Personal Website</label>
                                <div class="social-input">
                                    <i class="bi bi-globe social-icon"></i>
                                    <input type="url" name="website" class="form-control" id="website" placeholder="Your website URL" value="{{ $user->website }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp</label>
                                <div class="social-input">
                                    <i class="bi bi-whatsapp social-icon" style="color: #25D366;"></i>
                                    <input type="text" name="whatsapp" class="form-control" id="whatsapp" placeholder="WhatsApp number (e.g., +1234567890)" value="{{ $user->whatsapp }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary submit-btn">
                            <i class="bi bi-check-circle me-2"></i>Create My Profile
                        </button>
                    </div>
                </form>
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
                    const preview = document.querySelector('.profile-preview');
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.borderRadius = '50%';
                    img.style.objectFit = 'cover';
                    preview.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-layout>
