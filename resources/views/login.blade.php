<x-guest>
    @section('title', 'Login')
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-row">
                <!-- Image Section -->
                <div class="auth-image-section">
                    <div class="image-overlay"></div>
                    <img src="{{ asset('images/img.png') }}" alt="Linktree" class="auth-image">
                    <div class="image-content">
                        <h2>Welcome to Linktree</h2>
                        <p>Connect your audience to all of your content with just one link</p>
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
                            <h1>Welcome back</h1>
                            <p>Log in to your Linktree account</p>
                        </div>

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('loginUser') }}" method="post" class="auth-form">
                            @csrf
                            <div class="form-group">
                                <label for="login" class="form-label">
                                    <i class="fas fa-user"></i> Username or Email
                                </label>
                                <input type="text" name="login" class="form-control" id="login" placeholder="Enter your username or email" required>
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn-auth-submit">
                                <span>Login</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </form>

                        <div class="auth-divider">
                            <span>or continue with</span>
                        </div>

                        <div class="social-auth">
                            <a href="{{ route('login.google') }}" class="social-btn google">
                                <i class="fab fa-google"></i>
                            </a>
                            <a href="{{ route('login.github') }}" class="social-btn github">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="#" class="social-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </div>

                        <p class="auth-footer">
                            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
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
    </script>
</x-guest>
