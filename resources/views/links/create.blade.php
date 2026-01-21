<x-layout>
    @section('title', 'Create Link')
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
            <h2 class="form-title">Add Your Links</h2>

            <form action="{{ route('storeLink') }}" id="linksForm"  method="POST">
                @csrf
                <div id="linksContainer">
                    <!-- Initial link group -->
                    <div class="link-group" data-index="1">
                        <span class="link-counter">1</span>

                        <div class="mb-3">
                            <label for="title1" class="form-label">Title</label>
                            <input type="text"  class="form-control" id="title1" name="titles[]" placeholder="Enter link title" required>
                            <div class="invalid-feedback">Please enter a title for your link.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Icon</label>
                            <div class="icon-picker-container">
                                <input type="hidden" name="icons[]" id="icon1" value="fa-link">
                                <button type="button" class="icon-picker-btn" onclick="toggleIconPicker(this)">
                                    <span class="selected-icon-preview"><i class="fa-solid fa-link"></i></span>
                                    <span>Select Icon</span>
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
                            <label for="link1" class="form-label">Link URL</label>
                            <input type="url" class="form-control" id="url1" name="urls[]" placeholder="https://example.com" required>
                            <div class="invalid-feedback">Please enter a valid URL (include https://).</div>
                        </div>

                        <div class="link-preview" id="preview1"></div>
                    </div>
                </div>

                <button type="button" class="add-link-btn" id="addLinkBtn">
                    <i class="bi bi-plus-circle"></i> Add Another Link
                </button>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary submit-btn">
                        <i class="bi bi-check-circle me-2"></i>Save Links
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->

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

            // Update hidden input
            hiddenInput.value = icon;

            // Update preview
            const iconClass = getIconClass(icon);
            preview.innerHTML = `<i class="${iconClass}"></i>`;

            // Update selected state
            container.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');

            // Close dropdown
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
                    <label class="form-label">Icon</label>
                    <div class="icon-picker-container">
                        <input type="hidden" name="icons[]" id="icon${counter}" value="fa-link">
                        <button type="button" class="icon-picker-btn" onclick="toggleIconPicker(this)">
                            <span class="selected-icon-preview"><i class="fa-solid fa-link"></i></span>
                            <span>Select Icon</span>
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
            const form = document.getElementById('linksForm');
            let linkCounter = 1;

            // Function to add new link fields
            function addLinkFields() {
                linkCounter++;

                const linkGroup = document.createElement('div');
                linkGroup.className = 'link-group';
                linkGroup.dataset.index = linkCounter;

                linkGroup.innerHTML = `
                <span class="link-counter">${linkCounter}</span>
                <button type="button" class="remove-link-btn" onclick="removeLink(this)">
                    <i class="bi bi-x-circle"></i>
                </button>

                <div class="mb-3">
                    <label for="title${linkCounter}" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title${linkCounter}" name="titles[]" placeholder="Enter link title" required>
                    <div class="invalid-feedback">Please enter a title for your link.</div>
                </div>

                ${getIconPickerHTML(linkCounter)}

                <div class="mb-2">
                    <label for="link${linkCounter}" class="form-label">Link URL</label>
                    <input type="url" class="form-control" id="url${linkCounter}" name="urls[]" placeholder="https://example.com" required>
                    <div class="invalid-feedback">Please enter a valid URL (include https://).</div>
                </div>

                <div class="link-preview" id="preview${linkCounter}"></div>
            `;

                linksContainer.appendChild(linkGroup);

                // Add event listener for the new URL input
                const newLinkInput = document.getElementById(`url${linkCounter}`);
                newLinkInput.addEventListener('input', function () {
                    updateLinkPreview(this);
                });

                // Focus on the new title input
                document.getElementById(`title${linkCounter}`).focus();
            }

            // Function to remove link fields
            window.removeLink = function (button) {
                const linkGroup = button.closest('.link-group');
                linkGroup.remove();

                // Update the counters
                const linkGroups = document.querySelectorAll('.link-group');
                linkGroups.forEach((group, index) => {
                    group.querySelector('.link-counter').textContent = index + 1;
                    group.dataset.index = index + 1;
                });

                // Update the overall link counter
                linkCounter = linkGroups.length;
            };

            // Function to update link preview
            function updateLinkPreview(input) {
                const previewElement = input.closest('.link-group').querySelector('.link-preview');
                const url = input.value.trim();
                if (url.startsWith('https://') || url.startsWith('http://')) {
                    previewElement.innerHTML = `<a href="${url}" target="_blank">${url}</a>`;
                } else {
                    previewElement.innerHTML = '';
                }
            }

            // Initial link preview setup
            document.querySelectorAll('.link-group input[type="url"]').forEach(linkInput => {
                linkInput.addEventListener('input', function () {
                    updateLinkPreview(this);
                });
            });

            // Add new link on button click
            addLinkBtn.addEventListener('click', addLinkFields);


        });
    </script>


</x-layout>
