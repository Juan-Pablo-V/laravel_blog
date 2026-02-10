@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Lista de categorias</h1>
@stop

@section('content')
@if (session("info"))
<div class="alert alert-info">
    <strong>{{session("info")}}</strong>
</div>
    
@endif
    <div class="card">
        <div class="card-header">
            <a href="{{route('admin.categories.create')}}" class="btn btn-primary">Nueva categoria</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead><tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th colspan="2"></th>
                </tr></thead>
                <tbody>
                    @foreach ($categories as $c)
                        <tr>
                            <td>{{$c->id}}</td>
                            <td>{{$c->name}}</td>
                            <td width="10px"><a href="{{route('admin.categories.edit',$c->id)}}" class="btn btn-primary btn-md">Editar</a></td>
                            <td width="10px">
                            <form action="{{route('admin.categories.destroy',$c->id)}}" method="POST">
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

