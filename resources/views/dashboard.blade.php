<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Freeman&family=Encode+Sans+Semi+Condensed:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Encode+Sans+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900" rel="stylesheet">
</head>
 
<body>

  <div class="dashboard">
    <div class="bg"></div>

    <div class="sidebar">

      <div class="logo"></div>
 
      <div class="title trackit">Track.IT</div>
   
      <div class="profile-box"></div>
      <div class="profile-img"></div>
      <div class="profile-name">Ansherina Mycel Balmes</div>
      <div class="profile-id">IT2023123789</div>
 
  <div class="nav-btn nav-dashboard"></div>
      <div class="navhome-label"> Dashboard </div>
      <div class="home-img"></div>

  <div class="nav-btn nav-submit"></div>
      <div class="navsub-label"> Submission </div>
      <div class="upload-img"></div>

      <div class="nav-btn nav-calendar"></div>
      <div class="navcal-label"> Calendar </div>
      <div class="calendar-img"></div>

      <div class="nav-btn nav-reports"></div>
      <div class="navrep-label"> Reports </div>
      <div class="reports-img"></div>

      <div class="nav-btn nav-settings"></div>
      <div class="navset-label"> Settings </div>
      <div class="settings-img"></div>
  
      <div class="logout-btn">LOG OUT</div>
      </div>


    <div class="title dashboard-title">Dashboard</div>
    <div class="panel panel-sm"></div>
      <div class="events-scroll">
      <img src="{{ asset('images/ITAPPDAY.jpg') }}" alt="faculty picture" class="picture">
      <img src="{{ asset('images/ITGA.jpg') }}" alt="students playing" class="picture">
      <img src="{{ asset('images/ITSALUBONG.jpg') }}" alt="student demo" class="picture">
      <img src="{{ asset('images/TAMFAIR.jpg') }}" alt="student picture" class="picture">
      <img src="{{ asset('images/ITGA1.jpg') }}" alt="student picture" class="picture">
      <img src="{{ asset('images/ITMLTRNMT.jpg') }}" alt="student picture" class="picture">
      </div>
   
 
    <div class="panel panel-lg panel-1"></div>
    <div class="panel panel-lg panel-2"></div>
    <div class="panel panel-lg panel-3"> </div>

    <div class="card-img img-1">
      <img src="{{ asset('images/itsoctamfair.jpg') }}" alt="program pubmat" class="pubmats1">
    </div>
    <div class="card-img img-2">
      <img src="{{ asset('images/itsocga.jpg') }}" alt="event pubmat" class="pubmats2">
    </div>
    <div class="card-img img-3">
      <img src="{{ asset('images/itsocsalubong.jpg') }}" alt="info pubmat" class="pubmats3">
    </div>
    
    <div class="section-title recent-events">Recent Events</div>
    <div class="section-title announcements">Announcements</div>
  </div>

  <footer class="main-footer">
  <h3>Track.IT</h3>
  <p>© 2025 Track.IT. All Rights Reserved</p>
</footer>

<script>
  document.addEventListener("DOMContentLoaded", function () {
      const sidebar = document.querySelector(".sidebar");
      const dashboard = document.querySelector(".dashboard");
      const logoBtn = document.querySelector(".logo");

      logoBtn.style.cursor = "pointer";

      logoBtn.addEventListener("click", function () {
          sidebar.classList.toggle("collapsed");
      });
  });
</script>


</body>
</html>