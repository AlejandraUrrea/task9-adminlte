@extends('adminlte::page')

{{-- Título de la pestaña --}}
@section('title', 'Dashboard | Actividad 11')

{{-- Cabecera de la página --}}
@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Dashboard - Actividad 11</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
@stop

{{-- Contenido principal --}}
@section('content')
    <div class="container-fluid">
        
        {{-- Fila de Tarjetas Informativas (Widgets) --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>11</h3>
                        <p>Actividad Actual</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>100<sup style="font-size: 20px">%</sup></h3>
                        <p>Progreso Task9</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fila de Contenido de la Actividad 11 --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i>
                            Contenido Principal de la Actividad
                        </h3>
                    </div>
                    <div class="card-body">
                        {{-- BLOQUE PARA TU CONTENIDO --}}
                        <div class="text-center py-5" style="background-color: #f4f6f9; border-radius: 10px;">
                            <h2 style="color: #6f42c1;">Bienvenida a Task9, UUusario</h2>
                            <p class="lead"> :3</p>
                            <hr class="my-4">
                            <p>Contenedor</p>
                        </div>
                        {{-- FIN DEL BLOQUE --}}
                    </div>
                </div>
            </div>
        </div>

    </div>
@stop

{{-- Estilos personalizados (Opcional) --}}
@section('css')
    <style>
        /* Puedes agregar colores de tu paleta "Minimalist Energy" aquí */
        .card-primary.card-outline {
            border-top: 3px solid #6f42c1; /* Un toque de lavanda */
        }
    </style>
@stop

{{-- Scripts personalizados (Opcional) --}}
@section('js')
    <script>
        console.log("Dashboard de la Actividad 11 cargado correctamente.");
    </script>
@stop