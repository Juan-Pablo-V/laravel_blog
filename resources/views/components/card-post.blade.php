@props(['post'])
<article class="mb-8 bg-white shadow-lg rounded overflow-hidden my-2">
    @if ($post->image )
    <img class="w-full h-72 object-cover object-center" src="http://localhost/laravel/blog/public{{Storage::url($post->image->url)}}" alt="">
    @else
    <img class="w-full h-72 object-cover object-center" src="https://cdn.pixabay.com/photo/2023/05/18/16/26/bridge-8002732_1280.jpg" alt="">
    @endif
    

    <div class="px-6 py-4">
        <h2 class="font-bold text-xl mb-2">
            <a href="{{route('posts.show',$post->id)}}">{{$post->name}}</a>
        </h2>

        <p>{{$post->extract}}</p>
    </div>
    <div class="px-6 pt-4 pb-2">
    @foreach($post->tags as $tag)
    <a class="inline-block bg-gray-400 px-3 py-1 mr-2 text-white rounded-full" href="{{route('posts.tag', $tag->id)}}">{{$tag->name}}</a>
    @endforeach
    </div>
</article>