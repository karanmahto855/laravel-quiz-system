<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>

body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-container{
    background:#ffffff;
    padding:30px;
    width:320px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.login-container h2{
    text-align:center;
    margin-bottom:20px;
    color:#333;
}

label{
    display:block;
    margin-bottom:5px;
    color:#555;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
}

input:focus{
    border-color:#007bff;
}

button{
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#0056b3;
}
</style>

</head>

<body>
<div class="login-container">
<h2>Admin Login</h2>

@error('user')
<div style="color:red">{{$message}}</div>
@enderror

<form action="admin-login" method="post">
@csrf

<label>Admin Name</label>
<input type="text" placeholder="Enter Admin name" name="name" >
@error('name')
<div style="color:red">{{$message}}</div>
@enderror

<label>Password</label>
<input type="password" placeholder="Enter the password" name="password">
@error('password ')
<div style="color:red">{{$message}}</div>
@enderror

<button type="submit">Login</button>
</form>
</div>
</body>
</html>