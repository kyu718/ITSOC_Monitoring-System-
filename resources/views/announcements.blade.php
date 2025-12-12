@extends('layout.layout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/announcements.css') }}">
@endsection

@section('content')

<div class="contain">
    <div class="title3"><p>Reports & Analytics</p></div>
    <div class="panel panel-lg panel-1">
        <div class="divimg">
            <img src="{{ asset('images/itsoctamfair.jpg') }}" class="pubmats1"/>
        </div>
            
        <div class="holder">
                <div class="alties">
                    <p class="altcnct">Alt + To + Connect </p>
                </div>
                
                <textarea id="announcementInput" placeholder="Write announcement here..."></textarea>
          
                    <div class="buttons">
                        <button id="editBtn">Edit</button>
                        <button id="saveBtn">Save</button>
                    </div>

    
                <img src="{{ asset('images/logo.png') }}" id="downlogo"/>

            <button type="submit" class="back-button">Back</button>
          
        </div>
    </div> 

      
    
 
</div>

@endsection    