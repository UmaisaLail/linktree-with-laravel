<x-guest>
    @section('title')
        {{$user->name}} Profile
    @endsection

    @php
        $template = $user->template ?? 'default';
    @endphp

    <style>
        /* Base Styles */
        .profile-wrapper {
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-box {
            max-width: 420px;
            width: 100%;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .profile-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .profile-username {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .social-row {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s;
            text-decoration: none;
        }
        .links-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .link-btn {
            padding: 14px 20px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .contact-button {
            margin-top: 25px;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        /* Default Template */
        .template-default .profile-wrapper {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
        }
        .template-default .profile-box {
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .template-default .profile-name { color: #333; }
        .template-default .profile-username { color: #666; }
        .template-default .social-btn {
            background: #f0f0f0;
            color: #333;
        }
        .template-default .social-btn:hover {
            background: #4361ee;
            color: #fff;
        }
        .template-default .link-btn {
            background: #fff;
            border: 1px solid #ddd;
            color: #333;
        }
        .template-default .link-btn:hover {
            background: #4361ee;
            border-color: #4361ee;
            color: #fff;
        }
        .template-default .contact-button {
            background: #4361ee;
            color: #fff;
        }
        .template-default .contact-button:hover {
            background: #3451de;
        }

        /* Gradient Template */
        .template-gradient .profile-wrapper {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .template-gradient .profile-box {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
        }
        .template-gradient .profile-avatar {
            border: 3px solid rgba(255,255,255,0.5);
        }
        .template-gradient .profile-name { color: #fff; }
        .template-gradient .profile-username { color: rgba(255,255,255,0.8); }
        .template-gradient .social-btn {
            background: rgba(255,255,255,0.2);
            color: #fff;
        }
        .template-gradient .social-btn:hover {
            background: rgba(255,255,255,0.4);
        }
        .template-gradient .link-btn {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .template-gradient .link-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        .template-gradient .contact-button {
            background: #fff;
            color: #764ba2;
        }
        .template-gradient .contact-button:hover {
            background: rgba(255,255,255,0.9);
        }

        /* Dark Template */
        .template-dark .profile-wrapper {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }
        .template-dark .profile-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .template-dark .profile-avatar {
            border: 3px solid #4361ee;
        }
        .template-dark .profile-name { color: #fff; }
        .template-dark .profile-username { color: #888; }
        .template-dark .social-btn {
            background: #2d2d44;
            color: #fff;
        }
        .template-dark .social-btn:hover {
            background: #4361ee;
        }
        .template-dark .link-btn {
            background: #2d2d44;
            color: #fff;
            border: 1px solid #3d3d5c;
        }
        .template-dark .link-btn:hover {
            background: #4361ee;
            border-color: #4361ee;
        }
        .template-dark .contact-button {
            background: #4361ee;
            color: #fff;
        }
        .template-dark .contact-button:hover {
            background: #3451de;
        }

        /* Minimal Template */
        .template-minimal .profile-wrapper {
            background: #fff;
        }
        .template-minimal .profile-box {
            background: transparent;
        }
        .template-minimal .profile-avatar {
            border: 2px solid #000;
        }
        .template-minimal .profile-name { color: #000; }
        .template-minimal .profile-username { color: #666; }
        .template-minimal .social-btn {
            background: transparent;
            border: 2px solid #000;
            color: #000;
        }
        .template-minimal .social-btn:hover {
            background: #000;
            color: #fff;
        }
        .template-minimal .link-btn {
            background: transparent;
            border: 2px solid #000;
            color: #000;
        }
        .template-minimal .link-btn:hover {
            background: #000;
            color: #fff;
        }
        .template-minimal .contact-button {
            background: #000;
            color: #fff;
        }
        .template-minimal .contact-button:hover {
            background: #333;
        }

        /* Neon Template */
        .template-neon .profile-wrapper {
            background: #0a0a0a;
        }
        .template-neon .profile-box {
            background: rgba(0,240,255,0.05);
            border: 1px solid rgba(0,240,255,0.2);
            box-shadow: 0 0 30px rgba(0,240,255,0.1);
        }
        .template-neon .profile-avatar {
            border: 3px solid #00f0ff;
            box-shadow: 0 0 20px rgba(0,240,255,0.5);
        }
        .template-neon .profile-name {
            color: #fff;
            text-shadow: 0 0 10px #00f0ff, 0 0 20px #00f0ff;
        }
        .template-neon .profile-username { color: #00f0ff; }
        .template-neon .social-btn {
            background: transparent;
            border: 2px solid #00f0ff;
            color: #00f0ff;
            box-shadow: 0 0 10px rgba(0,240,255,0.3);
        }
        .template-neon .social-btn:hover {
            background: #00f0ff;
            color: #0a0a0a;
            box-shadow: 0 0 20px rgba(0,240,255,0.6);
        }
        .template-neon .link-btn {
            background: transparent;
            border: 2px solid #00f0ff;
            color: #00f0ff;
            box-shadow: 0 0 15px rgba(0,240,255,0.2), inset 0 0 15px rgba(0,240,255,0.05);
        }
        .template-neon .link-btn:hover {
            background: rgba(0,240,255,0.1);
            box-shadow: 0 0 25px rgba(0,240,255,0.4), inset 0 0 20px rgba(0,240,255,0.1);
        }
        .template-neon .contact-button {
            background: #00f0ff;
            color: #0a0a0a;
            box-shadow: 0 0 20px rgba(0,240,255,0.5);
        }
        .template-neon .contact-button:hover {
            box-shadow: 0 0 30px rgba(0,240,255,0.7);
        }

        /* Glassmorphism Template */
        .template-glassmorphism .profile-wrapper {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #4facfe 100%);
        }
        .template-glassmorphism .profile-box {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        .template-glassmorphism .profile-avatar {
            border: 3px solid rgba(255,255,255,0.5);
        }
        .template-glassmorphism .profile-name { color: #fff; }
        .template-glassmorphism .profile-username { color: rgba(255,255,255,0.9); }
        .template-glassmorphism .social-btn {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .template-glassmorphism .social-btn:hover {
            background: rgba(255,255,255,0.4);
        }
        .template-glassmorphism .link-btn {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 15px;
        }
        .template-glassmorphism .link-btn:hover {
            background: rgba(255,255,255,0.4);
        }
        .template-glassmorphism .contact-button {
            background: rgba(255,255,255,0.9);
            color: #f5576c;
        }
        .template-glassmorphism .contact-button:hover {
            background: #fff;
        }
    </style>

    <div class="template-{{ $template }}">
        <div class="profile-wrapper">
            <div class="profile-box">
                <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/img_1.png') }}"
                     alt="{{ $user->name }}"
                     class="profile-avatar">

                <h1 class="profile-name">{{ $user->name }}</h1>
                <p class="profile-username">@ {{ $user->username }}</p>

                <div class="social-row">
                    @if($user->facebook)
                        <a href="{{ $user->facebook }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    @endif
                    @if($user->twitter)
                        <a href="{{ $user->twitter }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                    @endif
                    @if($user->instagram)
                        <a href="{{ $user->instagram }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    @endif
                    @if($user->linkedin)
                        <a href="{{ $user->linkedin }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    @endif
                    @if($user->github)
                        <a href="{{ $user->github }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-github"></i>
                        </a>
                    @endif
                    @if($user->website)
                        <a href="{{ $user->website }}" class="social-btn" target="_blank">
                            <i class="fa-solid fa-globe"></i>
                        </a>
                    @endif
                    @if($user->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->whatsapp) }}" class="social-btn" target="_blank">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    @endif
                </div>

                @if($user->links->count() > 0)
                    <div class="links-section">
                        @foreach($user->links as $link)
                            @php
                                $icon = $link->icon ?? 'fa-link';
                                $brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
                                $iconClass = in_array($icon, $brandIcons) ? "fa-brands $icon" : "fa-solid $icon";
                            @endphp
                            <a href="{{ $link->url }}" class="link-btn" target="_blank">
                                <i class="{{ $iconClass }}"></i>
                                <span>{{ $link->title }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif

                <a href="mailto:{{ $user->email }}" class="contact-button">
                    <i class="fa-solid fa-envelope"></i>
                    Contact Me
                </a>
            </div>
        </div>
    </div>
</x-guest>
