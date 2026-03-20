<!DOCTYPE html>
<html>
<head>
    <title>Simple Registration Form</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" placeholder="Enter your name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" placeholder="Enter your email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" placeholder="Enter password" required><br><br>

    <label>Gender:</label><br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    <input type="submit" name="sb" value="Register">
    <input type="reset" value="Clear">

</form>

<?php
$con = mysqli_connect('localhost','root','','users');

if(isset($_POST['sb']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];

    $query= "INSERT INTO mydata(name,email,password,gender)values ('$name','$email','$password','$gender')";
    $execute=mysqli_query($con,$query);
}
?>

</body>
</html>