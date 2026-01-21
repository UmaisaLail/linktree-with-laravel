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
                        <input type="text" name="username" class="form-control" id="username" placeholder="Enter your username" required>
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
</x-guest>
