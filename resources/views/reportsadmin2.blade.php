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

  <div class="panel panel-lg panel-1" onclick="goToPage()">
      <p>TamFair<br>2025</p>
    </div>
    <div class="panel panel-lg panel-2" onclick="goToPage()">
      <p>Alt + To + Connect</p>
    </div>
    <div class="panel panel-lg panel-3" onclick="goToPage()">
      <p>TAMSalubong<br>2025</p>
    </div>
     <div class="panel panel-lg panel-4" onclick="goToPage()">
      <p>Cyberminds &<br>Virtual World</p>
    </div>
    <div class="panel panel-lg panel-5" onclick="goToPage()">
      <p>Capstone<br>Showcase 2025</p>
    </div>
    <div class="panel panel-lg panel-6" onclick="goToPage()">
      <p>Re-Gadget<br>2025</p>
    </div>


   <div class="longbox longbox-lg longbox-1">
      <p>ITSOC EVENTS S.Y 2024-2025</p>
    </div>


    <div class="mainbox mainbox-lg box-1" onclick="goToPage()">
      <p>Event Attendees Count</p>
    </div>
    <div class="mainbox mainbox-lg box-2" onclick="goToPage()">
      <p>Attendance Record</p>
    </div>
    <div class="mainbox mainbox-lg box-3" onclick="goToPage()">
      <p>Feedback Summary</p>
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