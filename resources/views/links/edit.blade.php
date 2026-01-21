<x-layout>
    @section('title', 'Edit Link')
    <style>
        .icon-picker-container {
            position: relative;
        }
        .icon-picker-btn {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .icon-picker-btn:hover {
            border-color: #4361ee;
        }
        .icon-picker-btn i {
            font-size: 20px;
            color: #4361ee;
        }
        .icon-picker-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            z-index: 1000;
            max-height: 250px;
            overflow-y: auto;
            display: none;
            padding: 10px;
        }
        .icon-picker-dropdown.show {
            display: block;
        }
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
        }
        .icon-option {
            padding: 12px;
            border: 2px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s;
            background: #f8f9fa;
        }
        .icon-option:hover {
            background: #e9ecef;
            border-color: #4361ee;
        }
        .icon-option.selected {
            background: #4361ee;
            color: #fff;
            border-color: #4361ee;
        }
        .icon-option i {
            font-size: 22px;
        }
        .selected-icon-preview {
            font-size: 24px;
            min-width: 30px;
            text-align: center;
        }
    </style>
    <div class="container dynamic-links-wrapper">
        <div class="form-container">
            <h2 class="form-title">Edit Link</h2>

            <form action="{{ route('updateLink',$link->id) }}" id="linksForm"  method="POST">
                @csrf
                @method('PUT')
                <div id="linksContainer">
                    <!-- Initial link group -->
                    <div class="link-group" data-index="1">
                        <div class="mb-3">
                            <label for="title1" class="form-label">Title</label>
                            <input type="text"  class="form-control" id="title1" name="title" placeholder="Enter link title" value="{{$link->title}}" required >
                            <div class="invalid-feedback">Please enter a title for your link.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <div class="icon-picker-container">
                                <input type="hidden" name="icon" id="icon1" value="{{ $link->icon ?? 'fa-link' }}">
                                <button type="button" class="icon-picker-btn" onclick="toggleIconPicker(this)">
                                    <span class="selected-icon-preview">
                                        @php
                                            $icon = $link->icon ?? 'fa-link';
                                            $brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
                                            $iconClass = in_array($icon, $brandIcons) ? "fa-brands $icon" : "fa-solid $icon";
                                        @endphp
                                        <i class="{{ $iconClass }}"></i>
                                    </span>
                                    <span>Select Icon</span>
                                </button>
                                <div class="icon-picker-dropdown">
                                    <div class="icon-grid">
                                        <div class="icon-option {{ ($link->icon ?? 'fa-link') == 'fa-link' ? 'selected' : '' }}" data-icon="fa-link" onclick="selectIcon(this)"><i class="fa-solid fa-link"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-globe' ? 'selected' : '' }}" data-icon="fa-globe" onclick="selectIcon(this)"><i class="fa-solid fa-globe"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-instagram' ? 'selected' : '' }}" data-icon="fa-instagram" onclick="selectIcon(this)"><i class="fa-brands fa-instagram"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-facebook' ? 'selected' : '' }}" data-icon="fa-facebook" onclick="selectIcon(this)"><i class="fa-brands fa-facebook"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-twitter' ? 'selected' : '' }}" data-icon="fa-twitter" onclick="selectIcon(this)"><i class="fa-brands fa-twitter"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-youtube' ? 'selected' : '' }}" data-icon="fa-youtube" onclick="selectIcon(this)"><i class="fa-brands fa-youtube"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-tiktok' ? 'selected' : '' }}" data-icon="fa-tiktok" onclick="selectIcon(this)"><i class="fa-brands fa-tiktok"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-linkedin' ? 'selected' : '' }}" data-icon="fa-linkedin" onclick="selectIcon(this)"><i class="fa-brands fa-linkedin"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-github' ? 'selected' : '' }}" data-icon="fa-github" onclick="selectIcon(this)"><i class="fa-brands fa-github"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-whatsapp' ? 'selected' : '' }}" data-icon="fa-whatsapp" onclick="selectIcon(this)"><i class="fa-brands fa-whatsapp"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-telegram' ? 'selected' : '' }}" data-icon="fa-telegram" onclick="selectIcon(this)"><i class="fa-brands fa-telegram"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-discord' ? 'selected' : '' }}" data-icon="fa-discord" onclick="selectIcon(this)"><i class="fa-brands fa-discord"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-snapchat' ? 'selected' : '' }}" data-icon="fa-snapchat" onclick="selectIcon(this)"><i class="fa-brands fa-snapchat"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-pinterest' ? 'selected' : '' }}" data-icon="fa-pinterest" onclick="selectIcon(this)"><i class="fa-brands fa-pinterest"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-spotify' ? 'selected' : '' }}" data-icon="fa-spotify" onclick="selectIcon(this)"><i class="fa-brands fa-spotify"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-twitch' ? 'selected' : '' }}" data-icon="fa-twitch" onclick="selectIcon(this)"><i class="fa-brands fa-twitch"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-envelope' ? 'selected' : '' }}" data-icon="fa-envelope" onclick="selectIcon(this)"><i class="fa-solid fa-envelope"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-phone' ? 'selected' : '' }}" data-icon="fa-phone" onclick="selectIcon(this)"><i class="fa-solid fa-phone"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-shopping-cart' ? 'selected' : '' }}" data-icon="fa-shopping-cart" onclick="selectIcon(this)"><i class="fa-solid fa-shopping-cart"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-store' ? 'selected' : '' }}" data-icon="fa-store" onclick="selectIcon(this)"><i class="fa-solid fa-store"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-blog' ? 'selected' : '' }}" data-icon="fa-blog" onclick="selectIcon(this)"><i class="fa-solid fa-blog"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-music' ? 'selected' : '' }}" data-icon="fa-music" onclick="selectIcon(this)"><i class="fa-solid fa-music"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-video' ? 'selected' : '' }}" data-icon="fa-video" onclick="selectIcon(this)"><i class="fa-solid fa-video"></i></div>
                                        <div class="icon-option {{ $link->icon == 'fa-camera' ? 'selected' : '' }}" data-icon="fa-camera" onclick="selectIcon(this)"><i class="fa-solid fa-camera"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="link1" class="form-label">Link URL</label>
                            <input type="url" class="form-control" id="url1" name="url" placeholder="https://example.com" value="{{$link->url}}" required>
                            <div class="invalid-feedback">Please enter a valid URL (include https://).</div>
                        </div>

                        <div class="link-preview" id="preview1"></div>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary submit-btn">
                        <i class="bi bi-check-circle me-2"></i>Update Link
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleIconPicker(btn) {
            const dropdown = btn.nextElementSibling;
            document.querySelectorAll('.icon-picker-dropdown').forEach(d => {
                if (d !== dropdown) d.classList.remove('show');
            });
            dropdown.classList.toggle('show');
        }

        function selectIcon(option) {
            const container = option.closest('.icon-picker-container');
            const hiddenInput = container.querySelector('input[type="hidden"]');
            const preview = container.querySelector('.selected-icon-preview');
            const icon = option.dataset.icon;

            hiddenInput.value = icon;

            const brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
            const iconClass = brandIcons.includes(icon) ? `fa-brands ${icon}` : `fa-solid ${icon}`;
            preview.innerHTML = `<i class="${iconClass}"></i>`;

            container.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');

            container.querySelector('.icon-picker-dropdown').classList.remove('show');
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.icon-picker-container')) {
                document.querySelectorAll('.icon-picker-dropdown').forEach(d => d.classList.remove('show'));
            }
        });
    </script>
</x-layout>
