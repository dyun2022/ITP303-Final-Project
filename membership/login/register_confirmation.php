<?php
    // DB Credentials
    require '../../config/config.php';

    if (!isset($_POST['username']) || trim($_POST['username'] == '')
        || !isset($_POST['password']) || trim($_POST['password'] == '')) {
        $error = "ERROR: ALL FIELDS MUST BE FILLED.";
    }
    else {
        $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); 

        if ($mysqli -> connect_errno) {
            echo $mysqli -> connect_error; 
            exit(); 
        }

        $username = $mysqli -> escape_string($_POST['username']);
        $password = hash('sha256', $_POST['password']);  

        $sql_registered = "SELECT * 
                            FROM users
                            WHERE username = '$username';";
        
        $results_registered = $mysqli -> query($sql_registered); 

        if(!$results_registered) {
            echo $mysqli -> error; 
            $mysqli -> close(); 
            exit(); 
        }

        if ($results_registered -> num_rows > 0) {
            $error = "REGISTERATION FAILED: USERNAME IS ALREADY IN THE SYSTEM."; 
        }
        else {
            $sql = "INSERT INTO users (username, password)
                    VALUES ('$username', '$password');";
            
            $results = $mysqli -> query($sql); 

            if (!$results) {
                echo $mysqli -> error; 
                $mysqli -> close(); 
                exit(); 
            }

            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $_POST['username']; 
        }

        $mysqli -> close(); 
    }
?>

<!DOCTYPE html> 
<html>
    <head>
        <title>Danah Yun | Final Project Registration Confirmation Page</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../game-db/shared_m1.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <link href="lib/font/css/open-iconic-bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(#121212 30%, #2c2c54 100%);  
            background-position: center center; 
            height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
        }

        h1 {
            font-family: "orbitron", sans-serif;
            font-size: 3.5em;
            color: #F1FFE7;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        .container {
            font-family: "orbitron", sans-serif;
            border-radius: 15px; 
            background-color: #1f1f3a; 
            border: 2px solid #a2fcfc; 
            box-shadow: 0px 0px 20px #9b4dff; 
            padding: 15px;
            margin: 20px;
        }

        .btn-enter {
            background-color: #02d602; 
            border: 2px solid #b8f2b8;
            box-shadow: 0px 0px 10px #02d602;
            font-family: "orbitron", sans-serif; 
            font-size: 0.9em; 
            color: #F1FFE7;
        }

        .btn-enter:hover {
            color: #F1FFE7; 
            border: 2px solid #7cd67c;
            border: 2px solid #b8f2b8;
            box-shadow: 0px 0px 20px #02d602;
            transform: translateY(-5px);
        }

        .btn-back {
            background-color: #30ACFF; 
            border: 2px solid #b6e0fc;
            box-shadow: 0px 0px 10px #70C6FF;
            font-family: "orbitron", sans-serif; 
            font-size: 0.9em; 
            color: #F1FFE7;
        }

        .btn-back:hover {
            color: #F1FFE7; 
            border: 2px solid #b6e0fc;
            box-shadow: 0px 0px 20px #70C6FF;
            transform: translateY(-5px);
        }

        .success {
            font-family: "prototype", sans-serif;
            font-size: 1.3em;
            text-shadow: 0px 0px 5px #F1FFE7;
            padding: 5px;
            margin: 5px;
            color: #F1FFE7;
        }

    </style>
    </head>
    <body>
    <div class="container">
		<h1>User Registration</h1>
        <div class="row mt-4">
            <div class="col-12">
                <?php if (isset($error) && trim($error) != '') : ?>
                    <div class="text-danger"><?php echo $error; ?></div>
                    <div class="row mt-4 mb-4">
                        <div class="col-12">
                            <a href="register_form.php" class="btn btn-lg btn-back">Try Again.</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-success"><?php echo $username ?> was successfully registered.</div>
                    <div class="success">
                        Welcome to Lvl&infin;nity, Player <strong><?php echo $username ?></strong>! <br>
                        Your registration was a success. You are now part of the system. Are you ready to enter?
                    </div>
                    <div class="row mt-4 mb-4">
                        <div class="col-12">
                            <a href="../game-db/assignment_m1.php" class="btn btn-lg btn-enter">Enter Lvl&infin;nity.</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
	</div>
</body>
</html>