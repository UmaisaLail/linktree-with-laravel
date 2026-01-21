<x-layout>
    <div class="col-md-4 mx-5 my-3 px-3 py-3 rounded" style="background-color: #e4e6f2">
        <span>🔥 Your Linktree is live:</span> <a href="{{route('profile.view', $user->username)}}" class="" style="text-decoration: none">127.0.0.1/{{$user->username}}</a>
    </div>
</x-layout>
