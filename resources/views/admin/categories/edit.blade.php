@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Editar categoria</h1>
@stop


@section('content')
@if (session("info"))
<div class="alert alert-info">
    <strong>{{session("info")}}</strong>
</div>
@endif

    <div class="card">
        <div class="card-body">
            {!! Form::model($category, ['route' => ["admin.categories.update", $category->id], 'method' => 'PUT']) !!}
            <div class="form-group">
               {!! Form::label('name','Nombre') !!}
               {!! Form::text('name',null,['class' => 'form-control']) !!}
               @error('name')
                   <span class="text-danger">{{$message}}</span>
               @enderror
            </div>
            <div class="form-group">
                {!! Form::label('slug','Slug') !!}
                {!! Form::text('slug',null,['class' => 'form-control','readonly']) !!}
                @error('slug')
                <span class="text-danger">{{$message}}</span>
            @enderror
             </div>
             {!! Form::submit('Actualizar categoria',['class' => 'btn  btn-primary ']) !!}
            {!! Form::close() !!}
        </div>
    </div>
@stop

<script>
 document.addEventListener("DOMContentLoaded",function(e){

    document.getElementById("name").addEventListener("input",function(e){
        let slug = e.target.value;
        slug = slug.toLowerCase();
        slug = slug.replaceAll(" ","-");
    
        document.getElementById("slug").value = slug;
    });    
 });
</script>