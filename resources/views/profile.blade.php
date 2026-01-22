<x-layout>
    @section('title')
        {{$user->name}} Profile Preview
    @endsection

    <div class="admin-profile-view-enhanced">
        <div class="container-fluid px-4 py-4">
            <!-- Enhanced Header Section -->
            <div class="enhanced-profile-header mb-4">
                <div class="header-content">
                    <div class="header-info">
                        <div class="breadcrumb-nav mb-2">
                            <a href="{{route('dashboard')}}" class="breadcrumb-link">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                            <i class="bi bi-chevron-right mx-2"></i>
                            <span class="breadcrumb-current">Profile</span>
                        </div>
                        <h1 class="enhanced-page-title">
                            <div class="title-icon-wrapper">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            Profile Dashboard
                        </h1>
                        <p class="header-subtitle">Manage and preview your public profile</p>
                    </div>
                    <div class="header-actions-group">
                        <a href="{{route('profile.view', $user->username)}}" target="_blank" class="btn-action btn-action-outline">
                            <i class="bi bi-box-arrow-up-right"></i>
                            <span>View Live</span>
                        </a>
                        <a href="{{route('profile.edit')}}" class="btn-action btn-action-primary">
                            <i class="bi bi-pencil-square"></i>
                            <span>Edit Profile</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column - Enhanced Profile Preview -->
                <div class="col-lg-8">
                    <div class="enhanced-preview-card">
                        <div class="preview-card-header">
                            <div class="header-left">
                                <div class="header-icon">
                                    <i class="bi bi-eye"></i>
                                </div>
                                <div>
                                    <h5 class="card-header-title">Profile Preview</h5>
                                    <p class="card-header-subtitle">How visitors see your page</p>
                                </div>
                            </div>
                            <div class="preview-badge">
                                <span class="badge-dot"></span>
                                Live Preview
                            </div>
                        </div>

                        <div class="enhanced-profile-container">
                            <div class="enhanced-profile-card">
                                <!-- Enhanced Profile Image -->
                                <div class="enhanced-profile-image-wrapper">
                                    <div class="image-ring"></div>
                                    <img src="{{ $user->image ? asset('storage/' . $user->image) : asset('images/img_1.png') }}"
                                         alt="Profile Image"
                                         class="enhanced-profile-image">
                                    <div class="status-indicator" title="Profile Active">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </div>
                                </div>

                                <!-- Enhanced Name & Username -->
                                <h2 class="enhanced-profile-name">{{$user->name}}</h2>
                                <div class="enhanced-username-badge">
                                    <i class="bi bi-at"></i>{{ $user->username }}
                                </div>

                                <!-- Enhanced Email Badge -->
                                <div class="enhanced-email-section">
                                    <div class="email-icon-wrapper">
                                        <i class="bi bi-envelope-fill"></i>
                                    </div>
                                    <span class="email-text">{{ $user->email }}</span>
                                </div>

                                <!-- Enhanced Social Icons -->
                                @if($user->facebook || $user->twitter || $user->instagram || $user->linkedin || $user->github || $user->website || $user->whatsapp)
                                <div class="enhanced-social-section">
                                    <div class="section-divider"></div>
                                    <h6 class="section-title">
                                        <i class="bi bi-share me-2"></i>Social Channels
                                    </h6>
                                    <div class="enhanced-social-grid">
                                        @if($user->facebook)
                                        <a href="{{ $user->facebook }}" class="enhanced-social-icon facebook" target="_blank" data-tooltip="Facebook">
                                            <i class="bi bi-facebook"></i>
                                        </a>
                                        @endif
                                        @if($user->twitter)
                                        <a href="{{ $user->twitter }}" class="enhanced-social-icon twitter" target="_blank" data-tooltip="Twitter">
                                            <i class="bi bi-twitter"></i>
                                        </a>
                                        @endif
                                        @if($user->instagram)
                                        <a href="{{ $user->instagram }}" class="enhanced-social-icon instagram" target="_blank" data-tooltip="Instagram">
                                            <i class="bi bi-instagram"></i>
                                        </a>
                                        @endif
                                        @if($user->linkedin)
                                        <a href="{{ $user->linkedin }}" class="enhanced-social-icon linkedin" target="_blank" data-tooltip="LinkedIn">
                                            <i class="bi bi-linkedin"></i>
                                        </a>
                                        @endif
                                        @if($user->github)
                                        <a href="{{ $user->github }}" class="enhanced-social-icon github" target="_blank" data-tooltip="GitHub">
                                            <i class="bi bi-github"></i>
                                        </a>
                                        @endif
                                        @if($user->website)
                                        <a href="{{ $user->website }}" class="enhanced-social-icon website" target="_blank" data-tooltip="Website">
                                            <i class="bi bi-globe"></i>
                                        </a>
                                        @endif
                                        @if($user->whatsapp)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->whatsapp) }}" class="enhanced-social-icon whatsapp" target="_blank" data-tooltip="WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                <!-- Enhanced Links Section -->
                                @if($user->links->count() > 0)
                                <div class="enhanced-links-section">
                                    <div class="section-divider"></div>
                                    <h6 class="section-title">
                                        <i class="bi bi-link-45deg me-2"></i>My Links
                                    </h6>
                                    <div class="enhanced-links-grid">
                                        @foreach($user->links as $link)
                                        <a href="{{$link->url}}" class="enhanced-link-item" target="_blank">
                                            <div class="link-icon-wrapper">
                                                @if($link->icon)
                                                <i class="{{$link->icon}}"></i>
                                                @else
                                                <i class="bi bi-link-45deg"></i>
                                                @endif
                                            </div>
                                            <span class="link-title">{{$link->title}}</span>
                                            <i class="bi bi-arrow-right link-arrow"></i>
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Enhanced Contact Button -->
                                <div class="section-divider mt-4"></div>
                                <a href="mailto:{{ $user->email }}" class="enhanced-contact-btn">
                                    <i class="bi bi-envelope-fill me-2"></i>
                                    Get In Touch
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Enhanced Stats & Actions -->
                <div class="col-lg-4">
                    <!-- Enhanced Profile Stats Card -->
                    <div class="enhanced-stats-card mb-4">
                        <div class="stats-card-header">
                            <i class="bi bi-graph-up-arrow"></i>
                            <h5>Analytics Overview</h5>
                        </div>
                        <div class="stats-grid">
                            <div class="stat-item-enhanced">
                                <div class="stat-icon-bg links-stat">
                                    <i class="bi bi-link-45deg"></i>
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-value">{{$user->links->count()}}</h3>
                                    <p class="stat-label">Active Links</p>
                                    <div class="stat-progress">
                                        <div class="progress-bar links-progress"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="stat-item-enhanced">
                                <div class="stat-icon-bg social-stat">
                                    <i class="bi bi-share-fill"></i>
                                </div>
                                <div class="stat-content">
                                    <h3 class="stat-value">{{collect([$user->facebook, $user->twitter, $user->instagram, $user->linkedin, $user->github, $user->website, $user->whatsapp])->filter()->count()}}</h3>
                                    <p class="stat-label">Social Channels</p>
                                    <div class="stat-progress">
                                        <div class="progress-bar social-progress"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Quick Actions Card -->
                    <div class="enhanced-quick-actions mb-4">
                        <div class="quick-actions-header">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <h5>Quick Actions</h5>
                        </div>
                        <div class="actions-list">
                            <a href="{{route('profile.edit')}}" class="action-item-enhanced">
                                <div class="action-icon edit-icon">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Edit Profile</span>
                                    <span class="action-desc">Update your information</span>
                                </div>
                                <i class="bi bi-chevron-right action-arrow"></i>
                            </a>
                            <a href="{{route('links')}}" class="action-item-enhanced">
                                <div class="action-icon links-icon">
                                    <i class="bi bi-link-45deg"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Manage Links</span>
                                    <span class="action-desc">Add or edit your links</span>
                                </div>
                                <i class="bi bi-chevron-right action-arrow"></i>
                            </a>
                            <a href="{{route('templates')}}" class="action-item-enhanced">
                                <div class="action-icon template-icon">
                                    <i class="bi bi-palette-fill"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">Templates</span>
                                    <span class="action-desc">Change your theme</span>
                                </div>
                                <i class="bi bi-chevron-right action-arrow"></i>
                            </a>
                            <a href="{{route('profile.view', $user->username)}}" target="_blank" class="action-item-enhanced">
                                <div class="action-icon view-icon">
                                    <i class="bi bi-eye-fill"></i>
                                </div>
                                <div class="action-content">
                                    <span class="action-title">View Live Page</span>
                                    <span class="action-desc">See your public profile</span>
                                </div>
                                <i class="bi bi-chevron-right action-arrow"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Enhanced Profile URL Card -->
                    <div class="enhanced-url-card">
                        <div class="url-card-header">
                            <i class="bi bi-link-45deg"></i>
                            <h5>Share Your Profile</h5>
                        </div>
                        <div class="url-input-wrapper">
                            <input type="text" value="{{ url('/' . $user->username) }}" id="profileUrl" readonly class="enhanced-url-input">
                            <button onclick="copyUrl()" class="enhanced-copy-btn" title="Copy URL">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>
                        <p class="url-hint">
                            <i class="bi bi-info-circle me-1"></i>
                            Share this link with your audience
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyUrl() {
            const urlInput = document.getElementById('profileUrl');
            urlInput.select();
            document.execCommand('copy');

            const copyBtn = document.querySelector('.copy-btn');
            const originalHTML = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="bi bi-check"></i>';
            copyBtn.classList.add('copied');

            setTimeout(() => {
                copyBtn.innerHTML = originalHTML;
                copyBtn.classList.remove('copied');
            }, 2000);
        }
    </script>
</x-layout>
