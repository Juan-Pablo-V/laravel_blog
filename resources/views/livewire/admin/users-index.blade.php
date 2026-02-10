<div class="card">
    <div class="card-header">
        <input wire:model="search" type="text" class="form-control mt-2" placeholder="Buscar usuario">
    </div>

 @if ($users->count() > 0)
 <div class="card-body">
    <table class="table">
        <thead>
            <tr>
            <th>Id</th>
            <th>Nombre</th>
            <th>Email</th>
            <th colspan="2"></th>
        </tr>
    </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{$user->id}}</td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td width="10px"><a href="{{route('admin.users.edit',$user)}}" class="btn btn-primary btn-md">Editar</a></td>
                    <td width="10px">
                    <form action="{{route('admin.users.destroy',$user)}}" method="POST">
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
            {{$users->links()}}
        </div>
 @else
     <div class="card-body">
        No se encontraron resultados
     </div>
 @endif
</div>