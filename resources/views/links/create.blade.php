<x-layout>
    @section('title', 'Create Link')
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
                    <input type="text" class="form-control" id="title${linkCounter}" name="titles[${linkCounter}]" placeholder="Enter link title" required>
                    <div class="invalid-feedback">Please enter a title for your link.</div>
                </div>

                <div class="mb-2">
                    <label for="link${linkCounter}" class="form-label">Link URL</label>
                    <input type="url" class="form-control" id="url${linkCounter}" name="urls[${linkCounter}]" placeholder="https://example.com" required>
                    <div class="invalid-feedback">Please enter a valid URL (include https://).</div>
                </div>

                <div class="link-preview" id="preview${linkCounter}"></div>
            `;

                linksContainer.appendChild(linkGroup);

                // Add event listener for the new URL input
                const newLinkInput = document.getElementById(`link${linkCounter}`);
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
