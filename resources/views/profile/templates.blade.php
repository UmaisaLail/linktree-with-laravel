<x-layout>
    @section('title', 'Choose Template')
    <style>
        .templates-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .template-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }
        .template-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        .template-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .template-card.selected {
            border: 3px solid #4361ee;
        }
        .template-card.selected::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 15px;
            right: 15px;
            background: #4361ee;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .template-preview {
            height: 380px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .template-info {
            padding: 15px 20px;
            background: #fff;
            border-top: 1px solid #eee;
        }
        .template-name {
            font-weight: 600;
            font-size: 16px;
            margin: 0;
        }
        .template-desc {
            font-size: 13px;
            color: #6c757d;
            margin: 5px 0 0;
        }
        .preview-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .preview-name {
            font-weight: 600;
            font-size: 16px;
            margin: 5px 0;
        }
        .preview-username {
            font-size: 13px;
            margin-bottom: 15px;
        }
        .preview-links {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .preview-link {
            padding: 12px 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Default Template */
        .template-default .template-preview {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
        }
        .template-default .preview-name { color: #333; }
        .template-default .preview-username { color: #666; }
        .template-default .preview-link {
            background: #fff;
            border: 1px solid #ddd;
            color: #333;
        }

        /* Gradient Template */
        .template-gradient .template-preview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .template-gradient .preview-name { color: #fff; }
        .template-gradient .preview-username { color: rgba(255,255,255,0.8); }
        .template-gradient .preview-link {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
        }

        /* Dark Template */
        .template-dark .template-preview {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }
        .template-dark .preview-name { color: #fff; }
        .template-dark .preview-username { color: #888; }
        .template-dark .preview-link {
            background: #2d2d44;
            color: #fff;
            border: 1px solid #3d3d5c;
        }

        /* Minimal Template */
        .template-minimal .template-preview {
            background: #fff;
        }
        .template-minimal .preview-name { color: #000; }
        .template-minimal .preview-username { color: #888; }
        .template-minimal .preview-link {
            background: transparent;
            border: 2px solid #000;
            color: #000;
        }

        /* Neon Template */
        .template-neon .template-preview {
            background: #0a0a0a;
        }
        .template-neon .preview-name {
            color: #fff;
            text-shadow: 0 0 10px #00f0ff;
        }
        .template-neon .preview-username { color: #00f0ff; }
        .template-neon .preview-link {
            background: transparent;
            border: 2px solid #00f0ff;
            color: #00f0ff;
            box-shadow: 0 0 15px rgba(0,240,255,0.3), inset 0 0 15px rgba(0,240,255,0.1);
        }

        /* Glassmorphism Template */
        .template-glassmorphism .template-preview {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #4facfe 100%);
        }
        .template-glassmorphism .preview-name { color: #fff; }
        .template-glassmorphism .preview-username { color: rgba(255,255,255,0.9); }
        .template-glassmorphism .preview-link {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 12px;
        }
    </style>

    <div class="templates-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1">Choose Your Template</h1>
                <p class="text-muted mb-0">Select a template for your public profile</p>
            </div>
            <a href="{{ route('profile.view', auth()->user()->username) }}" target="_blank" class="btn btn-outline-primary">
                <i class="fa-solid fa-eye me-2"></i>Preview Profile
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('template.update') }}" method="POST" id="templateForm">
            @csrf
            <input type="hidden" name="template" id="templateInput" value="{{ $user->template ?? 'default' }}">

            <div class="template-grid">
                <!-- Default Template -->
                <div class="template-card template-default {{ ($user->template ?? 'default') == 'default' ? 'selected' : '' }}" data-template="default" onclick="selectTemplate('default')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Default</h5>
                        <p class="template-desc">Clean and professional look</p>
                    </div>
                </div>

                <!-- Gradient Template -->
                <div class="template-card template-gradient {{ ($user->template ?? 'default') == 'gradient' ? 'selected' : '' }}" data-template="gradient" onclick="selectTemplate('gradient')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Gradient</h5>
                        <p class="template-desc">Beautiful purple gradient</p>
                    </div>
                </div>

                <!-- Dark Template -->
                <div class="template-card template-dark {{ ($user->template ?? 'default') == 'dark' ? 'selected' : '' }}" data-template="dark" onclick="selectTemplate('dark')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Dark</h5>
                        <p class="template-desc">Sleek dark theme</p>
                    </div>
                </div>

                <!-- Minimal Template -->
                <div class="template-card template-minimal {{ ($user->template ?? 'default') == 'minimal' ? 'selected' : '' }}" data-template="minimal" onclick="selectTemplate('minimal')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Minimal</h5>
                        <p class="template-desc">Simple and elegant</p>
                    </div>
                </div>

                <!-- Neon Template -->
                <div class="template-card template-neon {{ ($user->template ?? 'default') == 'neon' ? 'selected' : '' }}" data-template="neon" onclick="selectTemplate('neon')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Neon</h5>
                        <p class="template-desc">Cyberpunk neon glow</p>
                    </div>
                </div>

                <!-- Glassmorphism Template -->
                <div class="template-card template-glassmorphism {{ ($user->template ?? 'default') == 'glassmorphism' ? 'selected' : '' }}" data-template="glassmorphism" onclick="selectTemplate('glassmorphism')">
                    <div class="template-preview">
                        <img src="{{ asset('images/img_1.png') }}" alt="Avatar" class="preview-avatar">
                        <div class="preview-name">John Doe</div>
                        <div class="preview-username">@johndoe</div>
                        <div class="preview-links">
                            <div class="preview-link"><i class="fa-brands fa-instagram"></i> Instagram</div>
                            <div class="preview-link"><i class="fa-brands fa-youtube"></i> YouTube</div>
                            <div class="preview-link"><i class="fa-solid fa-globe"></i> Website</div>
                        </div>
                    </div>
                    <div class="template-info">
                        <h5 class="template-name">Glassmorphism</h5>
                        <p class="template-desc">Modern frosted glass effect</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                    <i class="fa-solid fa-check me-2"></i>Save Template
                </button>
            </div>
        </form>
    </div>

    <script>
        function selectTemplate(template) {
            document.querySelectorAll('.template-card').forEach(card => {
                card.classList.remove('selected');
            });
            document.querySelector(`[data-template="${template}"]`).classList.add('selected');
            document.getElementById('templateInput').value = template;
        }
    </script>
</x-layout>
