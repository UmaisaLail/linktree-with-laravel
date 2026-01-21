<x-layout>
    <style>
        .link-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            flex-shrink: 0;
        }
        .link-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: all 0.2s;
        }
        .link-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        .link-info {
            flex: 1;
            min-width: 0;
        }
        .link-title {
            font-weight: 600;
            margin-bottom: 2px;
            color: #333;
        }
        .link-url {
            font-size: 13px;
            color: #6c757d;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }
        .link-url:hover {
            color: #4361ee;
        }
        .btn-action {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
    <div class="container">
        <h1 class="display-4 text-center mb-4 fw-bold">Links</h1>
        <a href="{{route('addLink')}}" class="btn btn-primary mb-4"><i class="fa-solid fa-plus me-2"></i>Create Link</a>
        <div class="row">
            <div class="col-md-8 mx-auto">
                @foreach ($links as $link)
                <div class="card link-card mb-3">
                    <div class="card-body d-flex align-items-center gap-3">
                            @php
                                $icon = $link->icon ?? 'fa-link';
                                $brandIcons = ['fa-instagram', 'fa-facebook', 'fa-twitter', 'fa-youtube', 'fa-tiktok', 'fa-linkedin', 'fa-github', 'fa-whatsapp', 'fa-telegram', 'fa-discord', 'fa-snapchat', 'fa-pinterest', 'fa-spotify', 'fa-twitch'];
                                $iconClass = in_array($icon, $brandIcons) ? "fa-brands $icon" : "fa-solid $icon";
                            @endphp
                            <div class="link-icon">
                                <i class="{{ $iconClass }}"></i>
                            </div>
                            <div class="link-info">
                                <h5 class="link-title">{{$link->title}}</h5>
                                <a href="{{$link->url}}" target="_blank" class="link-url">{{$link->url}}</a>
                            </div>
                            <div class="btn-group">
                                <a href="{{route('editLink',$link->id)}}" class="btn btn-outline-primary btn-action me-2"><i class="fa-solid fa-pen me-1"></i>Edit</a>
                                <a href="{{route('destroy.link',$link->id)}}" class="btn btn-outline-danger btn-action"><i class="fa-solid fa-trash me-1"></i>Delete</a>
                            </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layout>
