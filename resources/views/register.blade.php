<x-guest>
    @section('title', 'Register')
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-row">
                <!-- Image Section -->
                <div class="auth-image-section">
                    <div class="image-overlay"></div>
                    <img src="{{ asset('images/banner-register.webp') }}" alt="Linktree" class="auth-image">
                    <div class="image-content">
                        <h2>Join Linktree Today</h2>
                        <p>Create your profile and share everything you create in one simple link</p>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="auth-form-section">
                    <div class="auth-form-wrapper">
                        <div class="auth-logo">
                            <div class="logo-icon">
                                <i class="fas fa-link"></i>
                            </div>
                            <span class="logo-text">Linktree</span>
                        </div>

                        <div class="auth-header">
                            <h1>Create Account</h1>
                            <p>Sign up for free and get started</p>
                        </div>

                        <form action="{{ route('registerUser') }}" method="post" class="auth-form">
                            @csrf
                            <div class="form-group">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                                @error('email')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="username" class="form-label">
                                    <i class="fas fa-at"></i> Username
                                </label>
                                <div class="username-wrapper">
                                    <span class="username-prefix">@</span>
                                    <input type="text" name="username" class="form-control with-prefix" id="username" placeholder="Choose a username" required>
                                </div>
                                <small id="username-feedback" class="form-text"></small>
                                @error('username')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Create a password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                                        <i class="fas fa-eye" id="toggleIcon1"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="confirm-password" class="form-label">
                                    <i class="fas fa-lock"></i> Confirm Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" name="password_confirmation" class="form-control" id="confirm-password" placeholder="Confirm your password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('confirm-password', 'toggleIcon2')">
                                        <i class="fas fa-eye" id="toggleIcon2"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn-auth-submit">
                                <span>Create Account</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </form>

                        <p class="auth-footer">
                            Already have an account? <a href="{{ route('login') }}">Sign in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const password = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.getElementById('username').addEventListener('input', function(e) {
            let username = e.target.value;
            const feedback = document.getElementById('username-feedback');
            const input = e.target;

            // Remove spaces
            username = username.replace(/\s/g, '');
            e.target.value = username;

            // Check for invalid characters
            if (username && !/^[a-zA-Z0-9_-]+$/.test(username)) {
                feedback.textContent = 'Only letters, numbers, dashes and underscores allowed';
                feedback.className = 'form-text text-danger';
                input.classList.add('is-invalid');
                input.classList.remove('is-valid');
                return;
            }

            if (username.length < 3) {
                feedback.textContent = '';
                input.classList.remove('is-valid', 'is-invalid');
                return;
            }

            // Check availability
            fetch('{{ route("check.username") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ username: username })
            })
            .then(response => response.json())
            .then(data => {
                if (data.available) {
                    feedback.textContent = 'Username is available';
                    feedback.className = 'form-text text-success';
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    feedback.textContent = 'Username is already taken';
                    feedback.className = 'form-text text-danger';
                    input.classList.add('is-invalid');
                    input.classList.remove('is-valid');
                }
            });
        });
    </script>
</x-guest>
