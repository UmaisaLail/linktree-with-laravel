<x-layout>
    @section('title', 'Create Link')
    <div class="container dynamic-links-wrapper">
        <div class="form-container">
            <h2 class="form-title">Add Your Links</h2>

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

    <!-- Bootstrap JS Bundle with Popper -->

</x-layout>
