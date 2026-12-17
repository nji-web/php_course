<?php
// Include config file
include("confige.php");
 
?>

  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>registration-form</title>
    <style>
        .container{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form{
            width: 600px;
            background-color: powderblue;
            height: 500px;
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

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"  method="post">
        <h2>Registration-Form</h2>
        <label for="name">Username :</label><br>
        <input type="text" name="username" placeholder="enter username" required/><br>

        <label for="email">Email :</label><br>
        <input type="email" name="email" placeholder="enter email" required/><br>

        <label for="password">Password :</label><br>
        <input type="password" name="password" placeholder="enter password" required/><br>
        <label for="phone-Number">Phone-Number</label>
        <input type="number" name="phoneNumber" placeholder="Enter phone number" required/><br>
        <label for="gender">Gender</label>
        <select name="gender" id="">
            <option value="">Please choose option(male/female)</option>
            <option value="female">Female</option>
            <option value="male">Male</option>
        </select><br>
        <br><input type="submit" name="submit">
    </form>
    </div>
</body>
</html>
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define variables and initialize with empty values
$username = $password =$email=$phoneNumber=$gender ="";

// Processing form data when form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST"){

// 1. grab the submitted values from the form
$username = trim($_POST["username"]);
$password = trim($_POST["password"]);
$gender = trim($_POST["gender"]);
$email = trim($_POST["email"]);
$phoneNumber = trim($_POST["phoneNumber"]);

// make sure all of the field are not empty
if(!empty($username) && !empty($password) && !empty($email) && !empty($phoneNumber) && !empty($gender)){
        
        // Prepare an insert statement
        $sql = "INSERT INTO users (username, password,email,phoneNumber,gender) VALUES (?, ?,?,?,?)";
      
       if($stmt = $mysqli->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bind_param("sssss", $param_username, $param_password,$param_email,$param_phoneNumber,$param_gender);
            
            // Set parameters
            $param_username = $username;
            $param_password = password_hash($password, PASSWORD_DEFAULT); // Creates a password hash
            $param_email = $email;
            $param_gender= $gender;
            $param_phoneNumber = $phoneNumber;

      
        if($stmt->execute()){
                // Redirect to login page
                header("location: logine.php");
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }

            // Close statement
            $stmt->close();
        }
    }

    
    // Close connection
    $mysqli->close();
}    
?>