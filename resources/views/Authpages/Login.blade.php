<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset("css/style.css") }}">
    <title>Registration Form</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="Login">
    <div class="register-container">
        <form class="Login-form" action="/Userlogin" method="POST">
            @csrf
            @if(session()->get("emailerror" ))
            <div class="alert alert-danger">
                {{ session()->get("emailerror" ) }}
            </div>
        @endif
        @if(session()->get("Passerror"))
        <div class="alert alert-danger">
            {{ session()->get("Passerror") }}
        </div>
    @endif

            <h2>Login</h2>
            <label for="User_email">Email</label>
            <input type="email" id="User_email" name="User_email" >

            <label for="user_password">Password</label>
            <input type="password" id="user_password" name="user_password" >

            <button type="submit">Login</button>
            
            <div class="login-link">
                <br>
                Doesn't have an account? <a href="/">Register</a>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
