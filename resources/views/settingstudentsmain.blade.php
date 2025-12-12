@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/settingstudents  main.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="title3"><p>Settings</p></div>
    <div class="cards">
        <div class="card1">
            <img src="{{ asset('images/1.jpg 1.png') }}" style="margin-bottom:2em;">
            <h1>Profile </h1>
            <h1>  Management</h1>
        </div>
        <div class="card2">
            <img src="{{ asset('images/1.jpg 2.png') }}" style="margin-bottom:2em;">
            <h1>Profile </h1>
            <h1>Management</h1>
        </div>
    </div>
</div>

@endsection

