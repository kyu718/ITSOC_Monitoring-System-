<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&display=swap" rel="stylesheet">
</head>
<body>
    <div id = "screen1" class="screen visible bg1">
      
        <div class="translucent-box">
            <img src="{{ asset('images/logo.png') }}" alt="Track.IT Logo" class="logo">
            <h3>Welcome to</h3>
            <h1>Track.IT</h1>
        </div>
    </div>

    <div id = "screen2" class="screen hidden bg1">
         <div class="translucent-box">
            <img src="{{ asset('images/logo.png') }}" alt="Track.IT Logo" class="logo">
 
            <h2 style="color:white; margin-top:-60px; margin-bottom:55px; font-size:40px;">
                I am a...
            </h2>
 
            <div style="margin-top:40px; display:flex; gap:80px;">
                <button class="role-btn" onclick="location.href='{{ url('login') }}'">Member</button>
                <button class="role-btn" onclick="location.href='{{ url('login') }}'">Officer</button>
            </div>
        </div>
    </div>

    <script>
        setTimeout(() => {
            document.getElementById("screen1").classList.add("hidden");
            document.getElementById("screen2").classList.remove("hidden");
            document.getElementById("screen2").classList.add("visible");
        }, 4000); // Transition after 6 seconds
    </script>
 
</body>
</html>