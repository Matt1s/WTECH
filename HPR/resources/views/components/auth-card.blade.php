@extends('layout')
@section('content')

<link rel="stylesheet" href="./css/login-register.css"/>

<x-header />
<div class="container-fluid my-1 my-md-5 d-flex justify-content-center">
    <div class="d-flex justify-content-center m-5 login-box">
        {{ $slot }}
    </div>
</div>

@endsection
