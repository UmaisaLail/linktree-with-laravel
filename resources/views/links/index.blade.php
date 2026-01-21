<x-layout>
    <div class="container">
        <h1 class="display-4 text-center mb-4 fw-bold">Links</h1>
        <a href="{{route('addLink')}}" class="btn btn-primary mb-4">Create Link</a>
        <div class="row">
            <div class="col-md-8 mx-auto">
                @foreach ($links as $link)
                <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">{{$link->title}}</h5>
                                <a href="{{$link->url}}" target="_blank" class="card-link">{{$link->url}}</a>
                            </div>
                            <div class="btn-group ">
                                <a href="{{route('editLink',$link->id)}}" class="btn btn-info mx-2">Edit</a>
                                <a href="{{route('destroy.link',$link->id)}}" class="btn btn-danger">Delete</a>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
