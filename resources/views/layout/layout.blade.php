<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  @yield('styles')
  <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Freeman&family=Encode+Sans+Semi+Condensed:wght@400;700&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Encode+Sans+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900" rel="stylesheet">
</head>
 
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebarheader">
                <div class="logo"></div>
                <div class="title trackit">Track.IT</div>
            </div>
        
            <div class="profile-box"></div>
            <div class="profile-img"></div>
            <div class="profile-name">Ansherina Mycel Balmes</div>
            <div class="profile-id">IT2023123789</div>
        
            <div class="nav-btn nav-dashboard" onclick="location.href='{{ url('dashboard') }}'">
                <div class="home-img" onclick="location.href='{{ url('dashboard') }}'"></div>
                <div class="navhome-label" onclick="location.href='{{ url('dashboard') }}'"> Dashboard </div>
            </div>
            

            <div class="nav-btn nav-submit" onclick="location.href='{{ url('submission') }}'">
                <div class="upload-img" onclick="location.href='{{ url('submission') }}'"></div>
                <div class="navsub-label" onclick="location.href='{{ url('submission') }}'"> Submission </div>
            </div>
            
            <div class="nav-btn nav-calendar">
                <div class="calendar-img"></div>
                <div class="navcal-label"> Calendar </div>
            </div>
        
            <div class="nav-btn nav-reports" onclick="location.href='{{ url('reportsadmin') }}'">
                <div class="reports-img" onclick="location.href='{{ url('reportsadmin') }}'"></div>
                <div class="navrep-label" onclick="location.href='{{ url('reportsadmin') }}'"> Reports </div>
            </div>
            

            <div class="nav-btn nav-settings"  onclick="location.href='{{ url('settingsadminmain') }}'">
                <div class="settings-img" onclick="location.href='{{ url('settingsadminmain') }}'"></div>
                <div class="navset-label" onclick="location.href='{{ url('settingsadminmain') }}'"> Settings </div>
            </div>
            
            <div class="logout-btn" onclick="location.href='{{ url('login') }}'">LOG OUT</div>
    </div>
    <div class="main-content">
        @yield('content')
    </div>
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