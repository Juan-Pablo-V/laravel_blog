@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Crear categoria</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            {!! Form::open(['route' => "admin.categories.store"]) !!}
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
             {!! Form::submit('Crear categoria',['class' => 'btn  btn-primary ']) !!}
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
        console.log(slug);
        document.getElementById("slug").value = slug;
    });    
 });
</script>