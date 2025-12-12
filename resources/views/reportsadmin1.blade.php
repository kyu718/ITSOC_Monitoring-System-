<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/reportsadmin2.css') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Freeman&family=Encode+Sans+Semi+Condensed:wght@400;700&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Encode+Sans+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Freeman&display=swap" rel="stylesheet">
  
</head>
 
<body>
 
  <div class="dashboard">
  <div class="container">
   
    <div class="bg"></div>
    <div class="sidebar">
 
    <div class="logo"></div>
 
    <div class="title trackit">Track.IT</div>
   
    <div class="profile-box"></div>
    <div class="profile-img"></div>
    <div class="profile-name">Ansherina Mycel Balmes</div>
    <div class="profile-id">IT2023123789</div>
 
    <div class="nav-btn nav-dashboard" onclick="location.href='{{ url('dashboard') }}'"></div>
    <div class="navhome-label"onclick="location.href='{{ url('dashboard') }}'"> Dashboard </div>
    <div class="home-img"onclick="location.href='{{ url('dashboard') }}'"></div>

    <div class="nav-btn nav-submit"onclick="location.href='{{ url('submissionadmin1') }}'"></div>
    <div class="navsub-label"onclick="location.href='{{ url('submissionadmin1') }}'"> Submission </div>
    <div class="upload-img"onclick="location.href='{{ url('submissionadmin1') }}'"></div>

    <div class="nav-btn nav-calendar"></div>
    <div class="navcal-label"> Calendar </div>
    <div class="calendar-img"></div>

    <div class="nav-btn nav-reports" onclick="location.href='{{ url('reportsadmin') }}'"></div>
    <div class="navrep-label" onclick="location.href='{{ url('reportsadmin') }}'"> Reports </div>
    <div class="reports-img" onclick="location.href='{{ url('reportsadmin') }}'"></div>

    <div class="nav-btn nav-settings" onclick="location.href='{{ url('settingsadminmain') }}'"></div>
    <div class="navset-label" onclick="location.href='{{ url('settingsadminmain') }}'"> Settings </div>
    <div class="settings-img" onclick="location.href='{{ url('settingsadminmain') }}'"></div>
 
    <div class="logout-btn" onclick="location.href='{{ url('login') }}'">LOG OUT</div>
    </div>

    <div class="panel panel-lg panel-1" onclick="location.href='{{ url('reportsadmin3') }}'">
      <p>TamFair<br>2025</p>
    </div>
    <div class="panel panel-lg panel-2" onclick="location.href='{{ url('images/ITGA.jpg') }}'">
      <p>Alt + To + Connect</p>
    </div>
    <div class="panel panel-lg panel-3" onclick="location.href='{{ url('images/ITSalubong.jpg') }}'">
      <p>TAMSalubong<br>2025</p>
    </div>
     <div class="panel panel-lg panel-4" onclick="location.href='{{ url('images/ITMLTRNMT.jpg') }}'">
      <p>Mobile Legends<br>Tournament</p>
    </div>
    <div class="panel panel-lg panel-5" onclick="location.href='{{ url('images/ITAPPDAY.jpg') }}'">
      <p>IT Faculty<br>Appreciation Day </p>
    </div>
    <div class="panel panel-lg panel-6" onclick="location.href='{{ url('images/ITUnite.jpg') }}'">
      <p>ITams Unite</p>
    </div>


   <div class="longbox longbox-lg longbox-1">
      <p>ITSOC EVENTS S.Y 2024-2025</p>
    </div>


    <div class="panel panel-lg panel-1" onclick="location.href='{{ url('reportsadmin') }}'">
      <p>Event<br>Participation Rate</p>
    </div>
    <div class="panel panel-lg panel-2" onclick="location.href='{{ url('reportsadmin3') }}'">
      <p>Attendance<br>Record</p>
    </div>
    <div class="panel panel-lg panel-3" onclick="location.href='{{ url('reportsadmin4') }}'">
      <p>Feedback<br>Summary</p>
    </div>

    
    <div class="section-title reports">Reports & Analytics</div>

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


  function goToPage() {
    window.location.href = "your-link.html";
}
</script>


</body>


</html>