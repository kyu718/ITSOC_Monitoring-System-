<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/signin.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Fugaz+One&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
    
    <div class="bg1">
      <div class="outer_box">
        <div class="translucent-box">
            <img src="{{ asset('images/logo.png') }}" alt="Track.IT Logo" class="logo">
            <h1 id=blk>Track.IT</h1>

            <form method="POST" action="{{ route('register.step1') }}">
        @csrf
 
        <div class="form-group">
            <input id="one" type="email" class="input-box" required placeholder="Enter a username..."/>
        </div>
 
        <div class="form-group">
            <input id="two" type="password" class="input-box" required placeholder="Enter your email"/>
        </div>
 

        <button type="submit" class="login-button" onclick="location.href='{{ url('signinnext') }}'">Next</button>
 
             <p class="signup-text">
            Already have an account? <a href="#" onclick="location.href='{{ url('login') }}'">Sign in</a>
        </p>

            </form>
        </div>
      </div>
    </div>

</body>
</html>