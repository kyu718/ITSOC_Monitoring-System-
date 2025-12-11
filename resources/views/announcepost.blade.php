<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/announcepost.css') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&family=Freeman&family=Encode+Sans+Semi+Condensed:wght@400;700&display=swap" rel="stylesheet">
 <link href="https://fonts.googleapis.com/css2?family=Encode+Sans+Semi+Condensed:wght@100;200;300;400;500;600;700;800;900 rel="stylesheet">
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

    <div class="panel panel-lg panel-1">
      <div class="panel panel-lg panel-2">
        <p class="post"> The FEU Cavite Information Technology Society (ITSoc) proudly invites all IT students to our much-awaited General Assembly!This is your chance to meet fellow<br> 
          Tamaraws, discover upcoming projects, and start the year strong with new connections and opportunities.<br><br>

          Date: August 28, 2025<br>
          Venue: FEU Cavite HED Library<br>
          Time: 9:00 AM – 12:00 PM<br><br>

          Let’s press Alt TO CONNECT and unite as one IT community. <br><br>

          See you there, IT fam!
        </p>
      </div>
    </div>
     
    <div class="card-img img-1">
      <img src="{{ asset('images/itsoctamfair.jpg') }}" alt="program pubmat" class="pubmats1">
    </div>

    
    <div class="section-title announcements">Announcements

      <div class="textpost"></div>
        
       <div class="altcnct"> Alt + To + Connect </div>
        <div class="logo2"></div>

        <div class="back-container">
        <button type="submit" class="back-button">Back</button>
        </div>

    </div>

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