@extends('layout.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="title dashboard-title">Dashboard</div>
    <div class="section-title recent-events">Recent Events</div>
    <div class="section-title announcements">Announcements</div>


    <div class="panel panel-sm">
      <div class="events-scroll">
      <img src="{{ asset('images/ITAPPDAY.jpg') }}" alt="faculty picture" class="picture">
      <img src="{{ asset('images/ITGA.jpg') }}" alt="students playing" class="picture">
      <img src="{{ asset('images/ITSALUBONG.jpg') }}" alt="student demo" class="picture">
      <img src="{{ asset('images/TAMFAIR.jpg') }}" alt="student picture" class="picture">
      <img src="{{ asset('images/ITGA1.jpg') }}" alt="student picture" class="picture">
      <img src="{{ asset('images/ITMLTRNMT.jpg') }}" alt="student picture" class="picture">
      <img src="{{ asset('images/ITUNITE.jpg') }}" alt="student picture" class="picture">
      </div>
    </div>
 
    <div class="panel panel-lg panel-1">
        <div class="card-img img-1">
        <img src="{{ asset('images/itsoctamfair.jpg') }}" alt="program pubmat" class="pubmats1" >
        </div>
    </div>

    <div class="panel panel-lg panel-2">
        <div class="card-img img-2">
        <img src="{{ asset('images/itsocga.jpg') }}" alt="event pubmat" class="pubmats2">
        </div>
    </div>

    <div class="panel panel-lg panel-3">
        <div class="card-img img-3">
        <img src="{{ asset('images/itsocsalubong.jpg') }}" alt="info pubmat" class="pubmats3">
        </div> 
    </div>
    
</div>

@endsection