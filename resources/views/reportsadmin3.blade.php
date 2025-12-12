@extends('layout.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reportsadmin3.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="title3"><p>Reports & Analytics</p></div>

    <div class="row">
        <div class="mainbox mainbox-lg box-1" onclick="location.href='{{ url('reportsadmin') }}'">
      <p>Event Participation Rate</p>
    </div>
    <div class="mainbox mainbox-lg box-2" onclick="location.href='{{ url('reportsadmin3') }}'">
      <p>Attendance Record</p>
    </div>
    <div class="mainbox mainbox-lg box-3" onclick="location.href='{{ url('reportsadmin4') }}'">
      <p>Feedback Summary</p>
    </div>  
    </div>

    <div class="row">
       <div class="longbox longbox-lg longbox-1">
        <p>ITSOC EVENTS S.Y 2024-2025</p>
        </div> 
    
    </div>

    <div class="row">
        <div class="userbox">
            <div class="userbox-row1">
                <div>
                    <h1 id="RA-USERBOX-HEAD">ITAMS UNITE: TEAMBUILDING</h4>
                </div>
                <div class="">
                    <h3 id="RA-USERBOX-TOTAL">TOTAL ATTENDEES: 150</h3>
                </div>
            </div>
            
            <div class="userbox-row2">
                
                    <div class="user">
                        <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        <h3> Eunice Queriazon </h3>
                        <h3> 07/18/25 </h3>
                        <h3> PRESENT </h3>
                    </div>
                    <div class="user">
                        <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        <h3> Eunice Queriazon </h3>
                        <h3> 07/18/25 </h3>
                        <h3> PRESENT </h3>
                    </div>
                    <div class="user">
                        <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        <h3> Eunice Queriazon </h3>
                        <h3> 07/18/25 </h3>
                        <h3> PRESENT </h3>
                    </div>
                    <div class="user">
                        <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        <h3> Eunice Queriazon </h3>
                        <h3> 07/18/25 </h3>
                        <h3> PRESENT </h3>
                    </div>
                    <div class="user">
                        <img src="{{ asset('images/profile-placeholder.png') }}"/>
                        <h3> Eunice Queriazon </h3>
                        <h3> 07/18/25 </h3>
                        <h3> PRESENT </h3>
                    </div>
                
            </div>
        </div>
    </div>
        
</div>

@endsection