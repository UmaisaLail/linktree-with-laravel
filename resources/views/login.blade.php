<x-guest>
    @section('title', 'Login')
    <div class="login-container">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6 form-col">
                    <div class="form-container">
                        <div class="text-center mb-3">

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <h1 class="fw-bolder">Welcome back</h1>
                            <p class="text-muted">Log in to your Linktree</p>
                        </div>
                        <form action=" {{ route('loginUser') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="login" class="form-label">Username or Email</label>
                                <input type="text" name="login" class="form-control" id="login" placeholder="Enter your username or email" required>
                            </div>
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">Login</button>
                        </form>
                        <div class="text-center text-dark">
                            OR
                            <div class="my-2">
                                <a href="{{ route('login.google') }}" ><i class="fa-brands fa-google icon"></i></a>
                                <a href="{{ route('login.github') }}" ><i class="fa-brands fa-apple icon"></i></a>
                                <a href="#" ><i class="fa-brands fa-facebook icon"></i></a>
                            </div>
                        </div>
                        <p class="text-muted mt-2 text-center"> Don't have an account? <a href="{{ route('register') }}">Sign in</a></p>

                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6 image-col">
                    <div class="background-container">
                        <img src=" {{ asset('images/img.png') }}" alt="Background Image" class="banner-image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest>
