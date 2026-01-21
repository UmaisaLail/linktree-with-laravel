<x-layout>
    @section('title')
        {{$user->name}} 'Profile
    @endsection
    <div class="">
        <a href="{{route('profile.edit')}}" class="btn btn-info px-4">Edit</a>
    </div>
    <div class="profile-container p-5">
        <div class="container">
            <div class="profile-card mx-auto">
                <h2 class="profile-name mb-2">Link Tree Profile</h2>
                <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/img_1.png') }}"
                     alt="Profile Image"
                     class="profile-image">

                <h2 class="profile-name"> {{$user->name}} </h2>
                <p class="profile-title"> @ {{ $user->username }}</p>
                <div class="social-icons">
                    <a href=" {{ $user->facebook }} " class="social-icon facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="social-icon twitter">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="#" class="social-icon instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="social-icon linkedin">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="social-icon github">
                        <i class="bi bi-github"></i>
                    </a>
                </div>
                <h2 class="profile-name pt-3">Other Links</h2>
                <div class="d-grid gap-2">
                @forEach($user->links as $link)
                        <a href="{{$link->url}}" class="btn btn-outline-secondary" type="button">{{$link->title}}</a>
                @endforeach
                </div>

                <a href="mailto:{{ $user->email }}" class="btn btn-primary contact-btn mt-4">
                    <i class="bi bi-envelope-fill me-2"></i>Contact Me
                </a>
            </div>
        </div>
    </div>
</x-layout>
