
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
  <div class="form-group">
     {!! Form::label('category_id','Categoria') !!}
     {!! Form::select('category_id',$categories,null,["class" => "form-control"]) !!}
     @error('category_id')
     <span class="text-danger">{{$message}}</span>
 @enderror
  </div>
  <div class="form-group">
     <b>Etiquetas</b><br>

     @foreach ($tags as $tag)
   <label>
     {!! Form::checkbox('tags[]',$tag->id,null,[]) !!}  
     {{$tag->name}}  
   </label>
     @endforeach
     
     @error('tags')
     <span class="text-danger">{{$message}}</span>
 @enderror
  </div>

  <div class="row mb-3">
     <div class="col">
        @if (isset($post) && $post->image != null)
        <img id="imagenPost" src="http://localhost/laravel/blog/public{{Storage::url($post->image->url)}}" alt="" width="100%">
        @else
        <img id="imagenPost" src="https://cdn.pixabay.com/photo/2023/05/18/16/26/bridge-8002732_1280.jpg" alt="" width="100%">
        @endif
             
     </div>
     <div class="col">
         <div class="form-group">
             {!! Form::label('file','Imagen del post') !!}
             {!! Form::file('file',['class' => 'form-control-file', 'accept' => "image/*"]) !!}

             @error('file')
             <span class="text-danger">{{$message}}</span>
         @enderror

         </div>
     </div>
  </div>

  <div class="form-group">
     {!! Form::label('extract','Extracto') !!}
     {!! Form::textarea('extract',null,["class" => "form-control"]) !!}
     @error('extract')
     <span class="text-danger">{{$message}}</span>
 @enderror
  </div>

  <div class="form-group">
     {!! Form::label('body','Cuerpo del post') !!}
     {!! Form::textarea('body',null,["class" => "form-control"]) !!}
     @error('body')
     <span class="text-danger">{{$message}}</span>
 @enderror
  </div>

  <div class="form-group">
     <b>Estado</b><br>
     <label>
         {!! Form::radio('estatus',1,true) !!}
         Borrador
     </label>
     <label>
         {!! Form::radio('estatus',2,false) !!}
         Publicado
     </label>
     @error('estatus')
     <span class="text-danger">{{$message}}</span>
 @enderror
  </div>
