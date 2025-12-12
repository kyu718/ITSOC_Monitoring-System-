@extends('layout.layout')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/announcepost.css') }}">
@endsection
@section('content')
<div class="contain">
    <div class="title3"><p>Reports & Analyticse</p></div>
    <div class="panel panel-lg panel-1">
        <div class="divimg">
            <img src="{{ asset('images/itsoctamfair.jpg') }}" class="pubmats1"/>
        </div>
            
        <div class="holder">
                <div class="alties">
                    <p class="altcnct">Alt + To + Connect </p>
                </div>
                
                <p> The FEU Cavite Information Technology Society (ITSoc) proudly invites all IT students to our much-awaited General Assembly! <br> 
                  This is your chance to meet fellow Tamaraws, discover upcoming projects, and <br>
                  start the year strong with new connections and opportunities.<br><br>

                  Date: August 28, 2025<br>
                  Venue: FEU Cavite HED Library<br>
                  Time: 9:00 AM – 12:00 PM<br><br>

                  Let’s press Alt TO CONNECT and unite as one IT community.<br><br>  

                  See you there, IT fam!<br>
                </p>  
    
                <img src="{{ asset('images/logo.png') }}" id="downlogo"/>

            <button type="submit" class="back-button">Back</button>
          
        </div>
    </div> 

</div>
@endsection