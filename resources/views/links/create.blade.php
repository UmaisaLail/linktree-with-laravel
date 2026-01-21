<x-layout>
    @section('title', 'Create Link')
    <style>
        .create-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px 35px;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
        }
        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            right: 15%;
            width: 150px;
            height: 150px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }
        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        .page-header p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
        }
        .form-card {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .link-group {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
            position: relative;
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        .link-group:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
        }
        .link-counter {
            position: absolute;
            top: -12px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .remove-link-btn {
            position: absolute;
            top: -10px;
            right: 15px;
            background: #ff4757;
            border: none;
            color: #fff;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }
        .remove-link-btn:hover {
            background: #ff3344;
            transform: scale(1.1);
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 15px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }
        .form-control::placeholder {
            color: #adb5bd;
        }

        /* Icon Picker Styles */
        .icon-picker-container {
            position: relative;
        }
        .icon-picker-btn {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }
        .icon-picker-btn:hover {
            border-color: #667eea;
        }
        .icon-picker-btn i {
            font-size: 22px;
            color: #667eea;
        }
        .icon-picker-btn span:last-child {
            color: #6c757d;
            font-size: 15px;
        }
        .icon-picker-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: #fff;
            border: 2px solid #e9ecef;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            z-index: 1000;
            max-height: 280px;
            overflow-y: auto;
            display: none;
            padding: 15px;
        }
        .icon-picker-dropdown.show {
            display: block;
            animation: dropdownFadeIn 0.2s ease;
        }
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
        }
        .icon-option {
            padding: 14px;
            border: 2px solid transparent;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s;
            background: #f8f9fa;
        }
        .icon-option:hover {
            background: #e8e9f5;
            border-color: #667eea;
            transform: scale(1.05);
        }
        .icon-option.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-color: transparent;
        }
        .icon-option i {
            font-size: 24px;
        }
        .selected-icon-preview {
            font-size: 24px;
            min-width: 35px;
            text-align: center;
        }

        /* Add Link Button */
        .add-link-btn {
            width: 100%;
            padding: 18px;
            border: 2px dashed #667eea;
            border-radius: 16px;
            background: rgba(102, 126, 234, 0.05);
            color: #667eea;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        .add-link-btn:hover {
            background: rgba(102, 126, 234, 0.1);
            border-style: solid;
        }
        .add-link-btn i {
            font-size: 20px;
        }

        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            color: #fff;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        }

        /* Link Preview */
        .link-preview {
            margin-top: 10px;
            padding: 10px 15px;
            background: #e8f4f8;
            border-radius: 8px;
            font-size: 13px;
            display: none;
        }
        .link-preview.show {
            display: block;
        }
        .link-preview a {
            color: #667eea;
            text-decoration: none;
            word-break: break-all;
        }
        .link-preview a:hover {
            text-decoration: underline;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 15px;
            transition: all 0.2s;
        }
        .back-btn:hover {
            color: #fff;
        }

        /* Tips Section */
        .tips-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 16px;
            padding: 20px;
            margin-top: 25px;
        }
        .tips-card h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tips-card h4 i {
            color: #667eea;
        }
        .tips-card ul {
            margin: 0;
            padding-left: 20px;
            color: #6c757d;
            font-size: 14px;
        }
        .tips-card ul li {
            margin-bottom: 6px;
        }
    </style>

    <div class="create-container">
        <!-- Page Header -->
        <div class="page-header">
            <a href="{{ route('links') }}" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> Back to Links
            </a>
            <h1><i class="fa-solid fa-plus me-2"></i>Add New Links</h1>
            <p>Create links to share with your audience</p>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <form action="{{ route('storeLink') }}" id="linksForm" method="POST">
                @csrf
                <div id="linksContainer">
                    <!-- Initial link group -->
                    <div class="link-group" data-index="1">
                        <span class="link-counter">1</span>

                        <div class="mb-3">
                            <label for="title1" class="form-label">
                                <i class="fa-solid fa-heading me-1"></i> Link Title
                            </label>
                            <input type="text" class="form-control" id="title1" name="titles[]" placeholder="e.g., My YouTube Channel" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fa-solid fa-icons me-1"></i> Icon
                            </label>
                            <div class="icon-picker-container">
                                <input type="hidden" name="icons[]" id="icon1" value="fa-link">
                                <button type="button" class="icon-picker-btn" onclick="toggleIconPicker(this)">
                                    <span class="selected-icon-preview"><i class="fa-solid fa-link"></i></span>
                                    <span>Select an icon</span>
                                </button>
                                <div class="icon-picker-dropdown">
                                    <div class="icon-grid">
                                        <div class="icon-option selected" data-icon="fa-link" onclick="selectIcon(this)"><i class="fa-solid fa-link"></i></div>
                                        <div class="icon-option" data-icon="fa-globe" onclick="selectIcon(this)"><i class="fa-solid fa-globe"></i></div>
                                        <div class="icon-option" data-icon="fa-instagram" onclick="selectIcon(this)"><i class="fa-brands fa-instagram"></i></div>
                                        <div class="icon-option" data-icon="fa-facebook" onclick="selectIcon(this)"><i class="fa-brands fa-facebook"></i></div>
                                        <div class="icon-option" data-icon="fa-twitter" onclick="selectIcon(this)"><i class="fa-brands fa-twitter"></i></div>
                                        <div class="icon-option" data-icon="fa-youtube" onclick="selectIcon(this)"><i class="fa-brands fa-youtube"></i></div>
                                        <div class="icon-option" data-icon="fa-tiktok" onclick="selectIcon(this)"><i class="fa-brands fa-tiktok"></i></div>
                                        <div class="icon-option" data-icon="fa-linkedin" onclick="selectIcon(this)"><i class="fa-brands fa-linkedin"></i></div>
                                        <div class="icon-option" data-icon="fa-github" onclick="selectIcon(this)"><i class="fa-brands fa-github"></i></div>
                                        <div class="icon-option" data-icon="fa-whatsapp" onclick="selectIcon(this)"><i class="fa-brands fa-whatsapp"></i></div>
                                        <div class="icon-option" data-icon="fa-telegram" onclick="selectIcon(this)"><i class="fa-brands fa-telegram"></i></div>
                                        <div class="icon-option" data-icon="fa-discord" onclick="selectIcon(this)"><i class="fa-brands fa-discord"></i></div>
                                        <div class="icon-option" data-icon="fa-snapchat" onclick="selectIcon(this)"><i class="fa-brands fa-snapchat"></i></div>
                                        <div class="icon-option" data-icon="fa-pinterest" onclick="selectIcon(this)"><i class="fa-brands fa-pinterest"></i></div>
                                        <div class="icon-option" data-icon="fa-spotify" onclick="selectIcon(this)"><i class="fa-brands fa-spotify"></i></div>
                                        <div class="icon-option" data-icon="fa-twitch" onclick="selectIcon(this)"><i class="fa-brands fa-twitch"></i></div>
                                        <div class="icon-option" data-icon="fa-envelope" onclick="selectIcon(this)"><i class="fa-solid fa-envelope"></i></div>
                                        <div class="icon-option" data-icon="fa-phone" onclick="selectIcon(this)"><i class="fa-solid fa-phone"></i></div>
                                        <div class="icon-option" data-icon="fa-shopping-cart" onclick="selectIcon(this)"><i class="fa-solid fa-shopping-cart"></i></div>
                                        <div class="icon-option" data-icon="fa-store" onclick="selectIcon(this)"><i class="fa-solid fa-store"></i></div>
                                        <div class="icon-option" data-icon="fa-blog" onclick="selectIcon(this)"><i class="fa-solid fa-blog"></i></div>
                                        <div class="icon-option" data-icon="fa-music" onclick="selectIcon(this)"><i class="fa-solid fa-music"></i></div>
                                        <div class="icon-option" data-icon="fa-video" onclick="selectIcon(this)"><i class="fa-solid fa-video"></i></div>
                                        <div class="icon-option" data-icon="fa-camera" onclick="selectIcon(this)"><i class="fa-solid fa-camera"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="url1" class="form-label">
                                <i class="fa-solid fa-link me-1"></i> URL
                            </label>
                            <input type="url" class="form-control" id="url1" name="urls[]" placeholder="https://example.com" required>
                        </div>

                        <div class="link-preview" id="preview1"></div>
                    </div>
                </div>

                <button type="button" class="add-link-btn" id="addLinkBtn">
                    <i class="fa-solid fa-plus-circle"></i> Add Another Link
                </button>

                <div class="text-center">
                    <button type="submit" class="btn submit-btn">
                        <i class="fa-solid fa-check me-2"></i>Save All Links
                    </button>
                </div>
            </form>

            <!-- Tips Section -->
            <div class="tips-card">
                <h4><i class="fa-solid fa-lightbulb"></i> Pro Tips</h4>
                <ul>
                    <li>Use clear, descriptive titles for better engagement</li>
                    <li>Choose icons that match your link content</li>
                    <li>Add your most important links first</li>
                    <li>You can add multiple links at once</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Icon picker functions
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

            const iconClass = getIconClass(icon);
            preview.innerHTML = `<i class="${iconClass}"></i>`;

            container.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');

            container.querySelector('.icon-picker-dropdown').classList.remove('show');
        }

        function getIconClass(icon) {
            const brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
            return brandIcons.includes(icon) ? `fa-brands ${icon}` : `fa-solid ${icon}`;
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.icon-picker-container')) {
                document.querySelectorAll('.icon-picker-dropdown').forEach(d => d.classList.remove('show'));
            }
        });

        function getIconPickerHTML(counter) {
            return `
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-icons me-1"></i> Icon
                    </label>
                    <div class="icon-picker-container">
                        <input type="hidden" name="icons[]" id="icon${counter}" value="fa-link">
                        <button type="button" class="icon-picker-btn" onclick="toggleIconPicker(this)">
                            <span class="selected-icon-preview"><i class="fa-solid fa-link"></i></span>
                            <span>Select an icon</span>
                        </button>
                        <div class="icon-picker-dropdown">
                            <div class="icon-grid">
                                <div class="icon-option selected" data-icon="fa-link" onclick="selectIcon(this)"><i class="fa-solid fa-link"></i></div>
                                <div class="icon-option" data-icon="fa-globe" onclick="selectIcon(this)"><i class="fa-solid fa-globe"></i></div>
                                <div class="icon-option" data-icon="fa-instagram" onclick="selectIcon(this)"><i class="fa-brands fa-instagram"></i></div>
                                <div class="icon-option" data-icon="fa-facebook" onclick="selectIcon(this)"><i class="fa-brands fa-facebook"></i></div>
                                <div class="icon-option" data-icon="fa-twitter" onclick="selectIcon(this)"><i class="fa-brands fa-twitter"></i></div>
                                <div class="icon-option" data-icon="fa-youtube" onclick="selectIcon(this)"><i class="fa-brands fa-youtube"></i></div>
                                <div class="icon-option" data-icon="fa-tiktok" onclick="selectIcon(this)"><i class="fa-brands fa-tiktok"></i></div>
                                <div class="icon-option" data-icon="fa-linkedin" onclick="selectIcon(this)"><i class="fa-brands fa-linkedin"></i></div>
                                <div class="icon-option" data-icon="fa-github" onclick="selectIcon(this)"><i class="fa-brands fa-github"></i></div>
                                <div class="icon-option" data-icon="fa-whatsapp" onclick="selectIcon(this)"><i class="fa-brands fa-whatsapp"></i></div>
                                <div class="icon-option" data-icon="fa-telegram" onclick="selectIcon(this)"><i class="fa-brands fa-telegram"></i></div>
                                <div class="icon-option" data-icon="fa-discord" onclick="selectIcon(this)"><i class="fa-brands fa-discord"></i></div>
                                <div class="icon-option" data-icon="fa-snapchat" onclick="selectIcon(this)"><i class="fa-brands fa-snapchat"></i></div>
                                <div class="icon-option" data-icon="fa-pinterest" onclick="selectIcon(this)"><i class="fa-brands fa-pinterest"></i></div>
                                <div class="icon-option" data-icon="fa-spotify" onclick="selectIcon(this)"><i class="fa-brands fa-spotify"></i></div>
                                <div class="icon-option" data-icon="fa-twitch" onclick="selectIcon(this)"><i class="fa-brands fa-twitch"></i></div>
                                <div class="icon-option" data-icon="fa-envelope" onclick="selectIcon(this)"><i class="fa-solid fa-envelope"></i></div>
                                <div class="icon-option" data-icon="fa-phone" onclick="selectIcon(this)"><i class="fa-solid fa-phone"></i></div>
                                <div class="icon-option" data-icon="fa-shopping-cart" onclick="selectIcon(this)"><i class="fa-solid fa-shopping-cart"></i></div>
                                <div class="icon-option" data-icon="fa-store" onclick="selectIcon(this)"><i class="fa-solid fa-store"></i></div>
                                <div class="icon-option" data-icon="fa-blog" onclick="selectIcon(this)"><i class="fa-solid fa-blog"></i></div>
                                <div class="icon-option" data-icon="fa-music" onclick="selectIcon(this)"><i class="fa-solid fa-music"></i></div>
                                <div class="icon-option" data-icon="fa-video" onclick="selectIcon(this)"><i class="fa-solid fa-video"></i></div>
                                <div class="icon-option" data-icon="fa-camera" onclick="selectIcon(this)"><i class="fa-solid fa-camera"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const linksContainer = document.getElementById('linksContainer');
            const addLinkBtn = document.getElementById('addLinkBtn');
            let linkCounter = 1;

            function addLinkFields() {
                linkCounter++;

                const linkGroup = document.createElement('div');
                linkGroup.className = 'link-group';
                linkGroup.dataset.index = linkCounter;

                linkGroup.innerHTML = `
                    <span class="link-counter">${linkCounter}</span>
                    <button type="button" class="remove-link-btn" onclick="removeLink(this)">
                        <i class="fa-solid fa-times"></i>
                    </button>

                    <div class="mb-3">
                        <label for="title${linkCounter}" class="form-label">
                            <i class="fa-solid fa-heading me-1"></i> Link Title
                        </label>
                        <input type="text" class="form-control" id="title${linkCounter}" name="titles[]" placeholder="e.g., My YouTube Channel" required>
                    </div>

                    ${getIconPickerHTML(linkCounter)}

                    <div class="mb-2">
                        <label for="url${linkCounter}" class="form-label">
                            <i class="fa-solid fa-link me-1"></i> URL
                        </label>
                        <input type="url" class="form-control" id="url${linkCounter}" name="urls[]" placeholder="https://example.com" required>
                    </div>

                    <div class="link-preview" id="preview${linkCounter}"></div>
                `;

                linksContainer.appendChild(linkGroup);

                const newLinkInput = document.getElementById(`url${linkCounter}`);
                newLinkInput.addEventListener('input', function () {
                    updateLinkPreview(this);
                });

                document.getElementById(`title${linkCounter}`).focus();
            }

            window.removeLink = function (button) {
                const linkGroup = button.closest('.link-group');
                linkGroup.remove();

                const linkGroups = document.querySelectorAll('.link-group');
                linkGroups.forEach((group, index) => {
                    group.querySelector('.link-counter').textContent = index + 1;
                    group.dataset.index = index + 1;
                });

                linkCounter = linkGroups.length;
            };

            function updateLinkPreview(input) {
                const previewElement = input.closest('.link-group').querySelector('.link-preview');
                const url = input.value.trim();
                if (url.startsWith('https://') || url.startsWith('http://')) {
                    previewElement.innerHTML = `<i class="fa-solid fa-external-link me-2"></i><a href="${url}" target="_blank">${url}</a>`;
                    previewElement.classList.add('show');
                } else {
                    previewElement.innerHTML = '';
                    previewElement.classList.remove('show');
                }
            }

            document.querySelectorAll('.link-group input[type="url"]').forEach(linkInput => {
                linkInput.addEventListener('input', function () {
                    updateLinkPreview(this);
                });
            });

            addLinkBtn.addEventListener('click', addLinkFields);
        });
    </script>
</x-layout>
