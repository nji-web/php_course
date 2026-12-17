<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialize the session
session_start();
/* 
// Check if the user is already logged in, if yes then redirect him to welcome page
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: welcome.php");
    exit;
}
    */
 
// Include config file
include("confige.php");
 
// Define variables and initialize with empty values
$username = $password = "";

 
// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // grib and trim the submitted inputs
 $username = trim($_POST["username"]);
$password = trim($_POST["password"]);

    
    // check that both fields are not empty
    if(!empty($username) && !empty($password)){
        // look up user by username
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        
        if($stmt = $mysqli->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("s", $param_username);
            
            // Set parameters
            $param_username = $username;
            
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Store result
                $stmt->store_result();
                
                // Check if username exists, if yes then verify password
                if($stmt->num_rows == 1){                    
                    // Bind result variables
                    $stmt->bind_result($id, $username, $hashed_password);
                    if($stmt->fetch()){
                        // compare typed password against stored hashed
                        if(is_string($hashed_password) && password_verify($password, $hashed_password)){
                            // Password is correct, so start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;                            
                            
                            // Redirect user to welcome page
                            header("location: welcome.php");
                        } 
                    }
                }
            } 
            // Close statement
            $stmt->close();
            }
        }
    
    // Close connection
    $mysqli->close();
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{ font: 14px sans-serif; }
        .wrapper{ width: 360px; padding: 20px; }
           .container{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form{
            width: 600px;
            background-color: powderblue;
            height: 250px;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding-left: 12px;
        
        }
    
        label{
            font-size: 24px;
            font-weight: bold;
        }
        input{
            width: 98%;
            height: 40px;
            border: none;
            border-radius: 4px;
        }
        input::placeholder{
            font-size: 12px;
            padding-left:12px ;
        }
        h2{
            text-align: center;
            font-size: 26px;
              font-size: 54px;
            color: powderblue;
            margin-left: 160px;
        }
        select{
            width: 98%;
            height: 40px;
            border: none;
            border-radius: 4px;
        }
        option{
            color: gray;
            padding-left: 12px;
        }
        .button{
            margin-top: 36px;
            width: 300px;
            margin-left: 159px;
            padding:8px 0px ;
            font-size: 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="wrapper">
        <h2>Login</h2>
        <p>Please fill in your credentials to login.</p>


        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
                
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                
            </div><br>
            <div class="form-group">
                <input type="submit"  value="Login" >
            </div>
            <p>Don't have an account? <a href="regis.php">Sign up now</a>.</p>
        </form>
    </div>
    </div>
</body>
</html>