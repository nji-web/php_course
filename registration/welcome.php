<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: logine.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ font: 14px sans-serif; text-align: center; }
        h1{
            font-size: 54px;
            color: powderblue;
        }
        a{
            font-size: 20px;
        }
        p{
            display: flex;
            
        }
        .container{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        a{
            background-color: tomato;
            text-decoration: none;
            color: white;
            font-family: bold;
             padding: 20px 20px;
             border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
    <h1 class="my-5">Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to our site.</h1>
    <p>
          <a href="dashboard.php" class="btn btn-success ml-3">go to dashboard board</a><br><br>
          <a href="logine.php" class="log btn-success ml-3">Login</a>
    </p>
    </div>
</body>
</html>