<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="{{ asset('css/forgotpass.css') }}">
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
            <h3 id=reset>Reset Password</h3>
            <p class="parag">Your One-Time Password will be send directly to <br>
                your email.</p>

            <form method="POST" class="login-form">
 
        <div class="form-group">
            <input id="two" type="password" class="input-box" required placeholder="Enter your email"/>
        </div>

        <button type="submit" class="login-button">Send OTP</button><br>

        <div class="back-container">
        <button type="submit" class="back-button">Back</button>
        </div>    
 
            </form>
        </div>
      </div>
    </div>

</body>
</html>