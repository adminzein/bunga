@extends('layout.master')
@section('title','master')
@section('title','modernize')
@section('konten')
    <h1>Hello, {{$firstname}}</h1>
    <h1>Hello, {{$lastname}}</h1>
        <h1>Hello, {{$gender}}</h1>
        <h1>Hello, {{$bio}}</h1>
    <br>
 
    <h3><a href="{{ route('home') }}">Back home</a></h3>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
@endsection