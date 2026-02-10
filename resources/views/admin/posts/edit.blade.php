@extends('adminlte::page')
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Editar post</h1>
@stop


@section('content')
@if (session("info"))
<div class="alert alert-info">
    <strong>{{session("info")}}</strong>
</div>
@endif

    <div class="card">
        <div class="card-body">
            {!! Form::model($post, ['route' => ["admin.posts.update", $post], "autocomplete" => "off", "files" => true, "method" => "PUT"]) !!}

            @include('admin.posts.partials.form')

             {!! Form::submit('Modificar post',['class' => 'btn  btn-primary ']) !!}
            {!! Form::close() !!}
        </div>
    </div>
@stop

<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
 document.addEventListener("DOMContentLoaded",function(e){

    document.getElementById("name").addEventListener("input",function(e){
        let slug = e.target.value;
        slug = slug.toLowerCase();
        slug = slug.replaceAll(" ","-");
    
        document.getElementById("slug").value = slug;
    });    

    ClassicEditor
        .create( document.querySelector( '#extract' ) )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#body' ) )
        .catch( error => {
            console.error( error );
        } );

        document.getElementById("file").addEventListener('change', cambiarImagen);
 });

 function cambiarImagen(event){
            var file = event.target.files[0];
            var reader = new FileReader();
            reader.onload = (event) => {
                document.getElementById("imagenPost").setAttribute('src', event.target.result);
            };
            reader.readAsDataURL(file);
           }
</script>