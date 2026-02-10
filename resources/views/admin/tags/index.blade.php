@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Lista de Tags</h1>
@stop

@section('content')
@if (session("info"))
<div class="alert alert-info">
    <strong>{{session("info")}}</strong>
</div>
    
@endif
    <div class="card">
        <div class="card-header">
            <a href="{{route('admin.tags.create')}}" class="btn btn-primary">Agregar Tag</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead><tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th colspan="2"></th>
                </tr></thead>
                <tbody>
                    @foreach ($tags as $tag)
                        <tr>
                            <td>{{$tag->id}}</td>
                            <td>{{$tag->name}}</td>
                            <td width="10px"><a href="{{route('admin.tags.edit',$tag)}}" class="btn btn-primary btn-md">Editar</a></td>
                            <td width="10px">
                            <form action="{{route('admin.tags.destroy',$tag)}}" method="POST">
                            @method('delete')
                            @csrf
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

