<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="register">
<div class="register-container">
    <form class="register-form" action="/Registerdata" method="POST">
        @csrf

 
        @if(session('Registererror'))
            <div class="alert alert-danger text-center">
                {{ session('Registererror') }}
            </div>
        @endif

        <h2>Register</h2>

        <label>Name</label>
        <input type="text" name="User_name" value="{{ old('User_name') }}">

        <label>Address</label>
        <input type="text" name="user_address" value="{{ old('user_address') }}">

        <label>Contact Number</label>
        <input type="tel" name="User_contect" value="{{ old('User_contect') }}">

        <label>Email</label>
        <input type="email" name="User_email" value="{{ old('User_email') }}">

        <label>Password</label>
        <input type="password" name="user_password">

        <button type="submit">Register</button>

        <div class="login-link">
            Already have an account? <a href="/Login">Login</a>
        </div>
    </form>
</div>
</body>
</html>

