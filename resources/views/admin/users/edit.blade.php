@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Asignar un rol</h1>
@stop


@section('content')
@if (session("info"))
<div class="alert alert-info">
    <strong>{{session("info")}}</strong>
</div>
@endif

    <div class="card">
        <div class="card-body">
            <h4>Nombre: {{$user->name}}</h4>
            {!! Form::model($user, ['route' => ["admin.users.update", $user], 'method' => 'PUT']) !!}

            <div class="form-group">
                <h5>Roles</h5>
           
                @foreach ($roles as $role)
              <label>
                {!! Form::checkbox('roles[]',$role->id,null,["class" => "mr-1"]) !!}  
                {{$role->name}}  
              </label>
                @endforeach
                
                @error('roles')
                <span class="text-danger">{{$message}}</span>
            @enderror
             </div>

             {!! Form::submit('Actualizar usuario',['class' => 'btn  btn-primary ']) !!}
            {!! Form::close() !!}
        </div>
    </div>
@stop

<script>
 document.addEventListener("DOMContentLoaded",function(e){

   
 });
</script>