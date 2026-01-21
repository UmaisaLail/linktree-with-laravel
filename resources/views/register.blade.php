<x-guest>
    @section('title', 'Register')
<div class="login-container">
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-6 col-lg-6 form-col">
            <div class="form-container">
                <div class="text-center mb-3 mt-5">
                    <h1 class="fw-bolder">Join Linktree</h1>
                    <p class="text-muted">Sign up for free!</p>
                </div>
                <form action=" {{ route('registerUser') }}" method="post">
                    @csrf
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                        @error('email')
                        <span class="alert text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="username" class="form-label">User Name</label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" name="username" class="form-control" id="username" placeholder="Enter your username" required>
                        </div>
                        <small id="username-feedback" class="form-text"></small>
                        @error('username')
                        <span class="alert text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                        @error('password')
                        <span class="alert text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="confirm-password" class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" id="confirm-password" placeholder="Confirm password" required>
                        @error('password_confirmation')
                        <span class="alert text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">Sign up</button>
                    <p class="text-muted mt-2 text-center">Already have an account? <a href=" {{route('login')}}">Sign in</a></p>
                </form>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-6 image-col">
            <div class="background-container">
                <img src=" {{ asset('images/banner-register.webp') }}" alt="Background Image" class="banner-image">
            </div>
        </div>
    </div>
</div>
</div>
<script>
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
            feedback.textContent = '✓ Username is available';
            feedback.className = 'form-text text-success';
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            feedback.textContent = '✗ Username is already taken';
            feedback.className = 'form-text text-danger';
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
        }
    });
});
</script>
</x-guest>
