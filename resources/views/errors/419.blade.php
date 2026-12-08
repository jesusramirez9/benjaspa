@extends('errors.layout')

@section('title', 'Sesión expirada')
@section('code', '419')
@section('eyebrow', 'Sesión expirada')
@section('heading', 'Tu sesión expiró por seguridad')
@section('message', 'Pasó un tiempo sin actividad. Vuelve a cargar la página e inténtalo de nuevo; tus datos están a salvo.')
@section('actions')
    <a href="javascript:history.back()" class="btn btn-primary">Volver e intentar de nuevo</a>
    <a href="/" class="btn btn-outline">Ir al inicio</a>
@endsection
