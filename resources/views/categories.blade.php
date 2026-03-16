<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Categories</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-navbar name={{$name}}></x-navbar>

<div style="background-color:#f3f4f6; display:flex; justify-content:center; padding-top:40px;">
<div class="login-container">
<h2>Add Categories</h2>
<form action="add-category" method="post">
@csrf

<label>Category Name</label>
<input type="text" placeholder="Enter Category name" name="categories" >

<button type="submit">Add</button>
</form>

</div>
</div>
</body>

<style>

   /* .cantii{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f3f4f6;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
   
    
    }*/
    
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




</html>
