@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reportsadmin5.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="title3"><p>Reports & Analytics</p></div>

    <div class="row">
        <div class="mainbox mainbox-lg box-1" onclick="goToPage()">
        <p>Event Attendees Count</p>
        </div>
        <div class="mainbox mainbox-lg box-2" onclick="goToPage()">
            <p>Attendance Record</p>
        </div>
        <div class="mainbox mainbox-lg box-3" onclick="goToPage()">
            <p>Feedback Summary</p>
        </div>  
    </div>

    <div class="row">
       <div class="longbox longbox-lg longbox-1">
        <p>ATTENDANCE RECORD</p>
        </div> 
    </div>

    <div class="row" style="margin-top: 40px; display: flex; justify-content: center; flex-direction:column;">
        <div class="row">
            <div class="tile-yr">
                <p id="tile-num">1st</p>
                <p id="tile-let">YEAR</p>
            </div>
            <div class="tile-yr">
                <p id="tile-num">2nd</p>
                <p id="tile-let">YEAR</p>
            </div>
        </div>
        <div class="row">
            <div class="tile-yr">
                <p id="tile-num">3rd</p>
                <p id="tile-let">YEAR</p>
            </div>
            <div class="tile-yr">
                <p id="tile-num">4th</p>
                <p id="tile-let">YEAR</p>
            </div>
        </div>
    </div>
</div>

@endsection

