<div class="card">
    <div class="card-header">
        <a href="{{route('admin.posts.create')}}" class="btn btn-primary">Agregar post</a>
        <br>
        <input wire:model="search" type="text" class="form-control mt-2" placeholder="Buscar post">
    </div>

 @if ($posts->count() > 0)
 <div class="card-body">
    <table class="table">
        <thead>
            <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th colspan="2"></th>
        </tr>
    </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <td>{{$post->id}}</td>
                    <td>{{$post->name}}</td>
                    <td width="10px"><a href="{{route('admin.posts.edit',$post)}}" class="btn btn-primary btn-md">Editar</a></td>
                    <td width="10px">
                    <form action="{{route('admin.posts.destroy',$post)}}" method="POST">
                    @method('delete')
                    @csrf
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form></td>
                </tr>
            @endforeach
        </tbody>
    </table>
        </div>
    
        <div class="card-footer">
            {{$posts->links()}}
        </div>
 @else
     <div class="card-body">
        No se encontraron resultados
     </div>
 @endif
</div>