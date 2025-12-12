@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reportstudents8.css') }}">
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
            <div class="row">
                <div class="userbox-v2">
                        <div class="row">
                            <p id="eventbut">FEEDBACK SUMMARY</p>
                        </div>
                        <div class="userbox-row2" style="margin-top:1em; font-family: Fugaz One, sans-serif;">
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                                <p class="user"> The events was very organized </p>
                        </div>
                </div>
            </div>  
        </div>
    </div>
    
</div>

@endsection

