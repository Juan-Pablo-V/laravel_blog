<x-app-layout>
 <div class="container mx-auto px-2 sm:px-6 lg:px-8 py-8">
    <h1 class="text-4xl">{{$post->name}}</h1>

    <div class="text-lg text-gray-500 mb-2">{!! $post->extract !!}</div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- contenido principal -->
        <div class="lg:col-span-2">
            <figure>
                @if ($post->image )
                <img class="w-full h-72 object-cover object-center" src="http://localhost/laravel/blog/public{{Storage::url($post->image->url)}}" alt="">
                @else
                <img class="w-full h-72 object-cover object-center" src="https://cdn.pixabay.com/photo/2023/05/18/16/26/bridge-8002732_1280.jpg" alt="">
                @endif
            </figure>
            <div class="text-base text-gray-500 mt-4">
                {!! $post->body !!}
            </div>
        </div>
        <!-- contenido relacionado -->
        <aside>
            <h2 class="text-2xl mb-4 text-gray-600">Más en {{$post->category->name}}</h2>

            <ul>
                @foreach($similares as $similar)
                <li class="mb-4"><a class="flex" href="{{route('posts.show',$similar)}}">
                    
                    @if ($post->image )
                    <img class="w-36 h-20 object-cover object-center" src="http://localhost/laravel/blog/public{{Storage::url($similar->image->url)}}" alt="">
                    @else
                    <img class="w-36 h-20 object-cover object-center" src="https://cdn.pixabay.com/photo/2023/05/18/16/26/bridge-8002732_1280.jpg" alt="">
                    @endif
                    <span class="ml-2">{{$similar->name}}</span></a>
            </li>
                @endforeach
            </ul>
        </aside>
    </div>
 </div>
</x-app-layout>