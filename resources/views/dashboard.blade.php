<x-layout>
    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px 35px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
        }
        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .welcome-banner::after {
            content: '';
            position: absolute;
            bottom: -30%;
            right: 10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .welcome-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .welcome-subtitle {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        .profile-link-box {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 15px 20px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        .profile-link-box i {
            font-size: 20px;
        }
        .profile-link-box a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }
        .profile-link-box a:hover {
            text-decoration: underline;
        }
        .copy-btn {
            background: rgba(255,255,255,0.3);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            transition: all 0.2s;
        }
        .copy-btn:hover {
            background: rgba(255,255,255,0.4);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }
        .stat-icon.blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: #fff;
        }
        .stat-icon.green {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: #fff;
        }
        .stat-icon.orange {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #fff;
        }
        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: #333;
        }
        .stat-info p {
            font-size: 14px;
            color: #888;
            margin: 5px 0 0;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }
        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        .card-section {
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .card-header-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }
        .view-all-btn {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .view-all-btn:hover {
            text-decoration: underline;
        }

        .link-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 12px;
            background: #f8f9fa;
            margin-bottom: 12px;
            transition: all 0.2s;
        }
        .link-item:hover {
            background: #f0f1f3;
        }
        .link-item:last-child {
            margin-bottom: 0;
        }
        .link-icon-box {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
        }
        .link-details {
            flex: 1;
            min-width: 0;
        }
        .link-details h4 {
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 3px;
            color: #333;
        }
        .link-details p {
            font-size: 13px;
            color: #888;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .link-action {
            color: #888;
            font-size: 18px;
            cursor: pointer;
            transition: color 0.2s;
        }
        .link-action:hover {
            color: #667eea;
        }

        .quick-action {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px;
            border-radius: 12px;
            background: #f8f9fa;
            margin-bottom: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.2s;
        }
        .quick-action:hover {
            background: #667eea;
            color: #fff;
        }
        .quick-action:hover .action-icon {
            background: rgba(255,255,255,0.2);
            color: #fff;
        }
        .quick-action:last-child {
            margin-bottom: 0;
        }
        .action-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: #e8e9f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #667eea;
            transition: all 0.2s;
        }
        .action-text h4 {
            font-size: 15px;
            font-weight: 600;
            margin: 0 0 3px;
        }
        .action-text p {
            font-size: 13px;
            opacity: 0.7;
            margin: 0;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }
        .empty-state i {
            font-size: 50px;
            color: #ddd;
            margin-bottom: 15px;
        }
        .empty-state h4 {
            color: #888;
            font-size: 16px;
            margin-bottom: 15px;
        }
        .empty-state .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            color: #fff;
            font-weight: 500;
        }

        .profile-preview {
            text-align: center;
            padding: 20px;
        }
        .profile-preview-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #667eea;
        }
        .profile-preview h4 {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px;
            color: #333;
        }
        .profile-preview p {
            font-size: 14px;
            color: #888;
            margin: 0 0 15px;
        }
        .template-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
    </style>

    <div class="dashboard-container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <h1 class="welcome-title">Welcome back, {{ $user->name }}! 👋</h1>
            <p class="welcome-subtitle">Your Linktree is live and ready to share with the world</p>
            <div class="profile-link-box">
                <i class="fa-solid fa-link"></i>
                <a href="{{ route('profile.view', $user->username) }}" target="_blank">
                    {{ request()->getHost() }}/{{ $user->username }}
                </a>
                <button class="copy-btn" onclick="copyLink()" title="Copy Link">
                    <i class="fa-solid fa-copy"></i>
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-link"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalLinks }}</h3>
                    <p>Total Links</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <div class="stat-info">
                    <h3 style="font-size: 20px; text-transform: capitalize;">{{ $user->template ?? 'Default' }}</h3>
                    <p>Active Template</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $user->facebook || $user->instagram || $user->twitter ? '✓' : '—' }}</h3>
                    <p>Social Connected</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $user->created_at->format('M d') }}</h3>
                    <p>Member Since</p>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Recent Links -->
            <div class="card-section">
                <div class="card-header-custom">
                    <h3 class="card-title"><i class="fa-solid fa-link me-2"></i>Recent Links</h3>
                    <a href="{{ route('links') }}" class="view-all-btn">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>

                @if($user->links->count() > 0)
                    @foreach($user->links->take(5) as $link)
                        @php
                            $icon = $link->icon ?? 'fa-link';
                            $brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
                            $iconClass = in_array($icon, $brandIcons) ? "fa-brands $icon" : "fa-solid $icon";
                        @endphp
                        <div class="link-item">
                            <div class="link-icon-box">
                                <i class="{{ $iconClass }}"></i>
                            </div>
                            <div class="link-details">
                                <h4>{{ $link->title }}</h4>
                                <p>{{ $link->url }}</p>
                            </div>
                            <a href="{{ route('editLink', $link->id) }}" class="link-action">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-link-slash"></i>
                        <h4>No links yet</h4>
                        <a href="{{ route('addLink') }}" class="btn">
                            <i class="fa-solid fa-plus me-2"></i>Add Your First Link
                        </a>
                    </div>
                @endif
            </div>

            <!-- Right Sidebar -->
            <div>
                <!-- Profile Preview -->
                <div class="card-section mb-4">
                    <div class="card-header-custom">
                        <h3 class="card-title"><i class="fa-solid fa-user me-2"></i>Profile</h3>
                    </div>
                    <div class="profile-preview">
                        <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/img_1.png') }}"
                             alt="{{ $user->name }}"
                             class="profile-preview-img">
                        <h4>{{ $user->name }}</h4>
                        <p>@ {{ $user->username }}</p>
                        <span class="template-badge">{{ $user->template ?? 'default' }} theme</span>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card-section">
                    <div class="card-header-custom">
                        <h3 class="card-title"><i class="fa-solid fa-bolt me-2"></i>Quick Actions</h3>
                    </div>
                    <a href="{{ route('addLink') }}" class="quick-action">
                        <div class="action-icon">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                        <div class="action-text">
                            <h4>Add New Link</h4>
                            <p>Create a new link</p>
                        </div>
                    </a>
                    <a href="{{ route('templates') }}" class="quick-action">
                        <div class="action-icon">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <div class="action-text">
                            <h4>Change Template</h4>
                            <p>Customize your look</p>
                        </div>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="quick-action">
                        <div class="action-icon">
                            <i class="fa-solid fa-pen"></i>
                        </div>
                        <div class="action-text">
                            <h4>Edit Profile</h4>
                            <p>Update your info</p>
                        </div>
                    </a>
                    <a href="{{ route('profile.view', $user->username) }}" target="_blank" class="quick-action">
                        <div class="action-icon">
                            <i class="fa-solid fa-eye"></i>
                        </div>
                        <div class="action-text">
                            <h4>View Public Profile</h4>
                            <p>See how others see you</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyLink() {
            const link = '{{ url('/') }}/{{ $user->username }}';
            navigator.clipboard.writeText(link).then(() => {
                const btn = document.querySelector('.copy-btn');
                btn.innerHTML = '<i class="fa-solid fa-check"></i>';
                setTimeout(() => {
                    btn.innerHTML = '<i class="fa-solid fa-copy"></i>';
                }, 2000);
            });
        }
    </script>
</x-layout>
