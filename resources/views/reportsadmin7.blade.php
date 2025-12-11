@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reportsadmin7.css') }}">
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

    <div class="row" style="margin-top: 50px;">
        <div class="userbox">
            <div class="userbox-row2" style="justify-content:flex-start; font-family: Fugaz One, sans-serif;">
                    <div class="row" style="gap:40px; justify-content: center; align-items: center;">
                        <div class="col">
                            <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        </div>
                        <div class="col">
                            <p style="margin:0px;font-size:40px;color: #306CA7;">Eunice Queriazon</p>
                            <p style="margin:0px; font-size:30px;color: #306CA7;">202310091</p>
                        </div>
                    </div>
            </div>
            <div class="row" style="font-family: Fugaz One, sans-serif;gap:250px;color: #306CA7;">
                <h2>EVENT NAME</h2>
                <h2>STATUS</h2>
            </div>
            <div class="row" style="gap:50px;">
                <div class="events" style="margin-right:200px;">
                <p id="eventbut">ITAMS UNITE: TEAMBUILDING</p>
                <p id="eventbut">BYTE THE BULLET</p>
                <p id="eventbut">JINGLE BYTES</p>
                <p id="eventbut">PAINTED PIXELS</p>
                </div>
                <div class="events">
                    <p style="font-size:40px;">✅</p>
                    <p style="font-size:40px;">✅</p>
                </div>
            </div>
                
            
            
        </div>
    </div>
    
</div>

@endsection

