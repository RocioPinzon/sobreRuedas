
@extends('adminlte::page')

@section('title', 'Admin')

@section('content_header')
    <h1>Panel administrador de {{ Auth::user()->name }}</h1>
    
@stop

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item text-success"><a href="http://sobreruedas.test/admin">Inicio</a></li>
        </ol>
    </nav>
<!-- Background image
<div class="bg-image img-fluid d-flex justify-content-center align-items-center"
  style=" background-image: url('/images/imagen-admin-inicio.jpg');background-size: cover;
background-image: center; background-repeat:no-repeat; height: 450px; width:100%">
  <h1 class="text-white bg-success p-5">SOBRE RUEDAS | PANEL ADMIN</h1>
</div>
Background image -->

<div class="w-full p-6">
                <div class="flex">
                    <div class="col">
                        
                        <div class="text-center">
                            <img src="https://dummyimage.com/150x150/000/fff.jpg&text=avatar" class="rounded inline" alt="">
                        </div>
                                          
                        <div>
                            <p class="">
                                SUBIR img avatar!
                            </p>
                            <label for="">Subir Imagen</label>
                            <input type="file" name="" id="">
                        </div>
                    </div>
                    <div class="col">
                        <label>Datos personales</label>
                        <ul>
                            <li>Nombre: </li>
                            <li>Apellidos: </li>
                            <li>Email: </li>
                        </ul>
                    </div>
                </div>
            </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop