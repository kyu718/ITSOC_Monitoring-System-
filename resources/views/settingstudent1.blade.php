@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/settingstudents1.css') }}">
@endsection

@section('content')

<div class="contain">

    <div class="title3"><p>Settings</p></div>

    <div class="row">
       <div class="card">
            <div class="profile">

            </div>
            <div class="info">
                <div class="title3"><p>Settings</p></div>
                <div class="pmform">
                    <h2>CHANGE USERNAME:</h2>
                    <input type="text" placeholder="Enter new username">
                    <h2>CHANGE USERNAME:</h2>
                    <input type="text" placeholder="Enter new username">
                </div>
            </div>

        </div> 
    </div>
    
</div>

@endsection