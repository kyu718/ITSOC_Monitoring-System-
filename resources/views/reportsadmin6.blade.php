@extends('layout.layout')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/reportsadmin6.css') }}">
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
            <div class="userbox-row1">
                <div>
                    <p id="RA-USERBOX-HEAD">3RD</p>
                </div>
                <div class="">
                    <p id="RA-USERBOX-TOTAL">YEAR STUDENTS</p>
                </div>
            </div>
            <div class="userbox-row2">
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
                    <div class="user">
                        <h3> Eunice Queriazon </h3>
                    </div>
            </div>
        </div>
    </div>
    
</div>

@endsection

