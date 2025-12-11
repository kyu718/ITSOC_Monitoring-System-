@extends('layout.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/rannouncements.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="panel panel-lg panel-1"></div>
        <div class="card-img img-1">
        <img src="{{ asset('images/itsoctamfair.jpg') }}" alt="program pubmat" class="pubmats1">
    </div>

      
    <div class="section-title announcements">Announcements

        <textarea id="announcementInput" placeholder="Write announcement here..."></textarea>
          
          <div class="buttons">
            <button id="editBtn">Edit</button>
            <button id="saveBtn">Save</button>
          </div>

          <div class="altcnct"> Alt + To + Connect </div>
          <div class="logo2"></div>

          <div class="back-container">
          <button type="submit" class="back-button">Back</button>
          </div>

    </div>
</div>

@endsection    