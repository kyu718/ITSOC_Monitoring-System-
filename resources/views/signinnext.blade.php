<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Monitoring System</title>
    <link rel="stylesheet" href="{{ asset('css/signinnext.css') }}">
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

            <form method="POST" action="{{ route('register.step2') }}">
    @csrf
 
        <div class="form-group">
    <input 
        id="one" 
        type="password" 
        name="password"
        class="input-box" 
        required 
        placeholder="Enter a password..."
    />
</div>

<div class="form-group">
    <input 
        id="two" 
        type="password" 
        name="password_confirmation"
        class="input-box" 
        required 
        placeholder="Confirm password..."
    />
</div>

 

        <button type="submit" class="login-button">Submit</button>
 
             <p class="signup-text">
            Already have an account? <a href="#">Sign in</a>
        </p>

            </form>
        </div>
      </div>
    </div>

</body>
</html>