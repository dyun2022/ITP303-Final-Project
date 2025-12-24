<?php 
    require '../../config/config.php'; 

    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
        // User IS logged in 
        header('Location: ../game-db/assignment_m1.php'); 
    }
    else {
        // User is NOT logged in 
        if (isset ($_POST['username']) && isset($_POST['password'])) {
            // the form was submitted 

            $mysqli = new mysqli (DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if ($mysqli -> connect_errno) {
                echo $mysqli -> connect_error; 
                exit(); 
            }

            $username = $mysqli -> escape_string($_POST['username']);
            $password = hash('sha256', $_POST['password']);

            $sql = "SELECT * 
                    FROM users 
                    WHERE username = '$username'
                    AND password = '$password';";

            $results = $mysqli -> query($sql); 
            if (!$results) {
                echo $mysqli -> error; 
                $mysqli -> close(); 
                exit(); 
            }

            if (empty($_POST['username']) || empty($_POST['password'])) {
                $error = "ERROR: ALL FIELDS MUST BE FILLED.";
            }
            elseif ($results -> num_rows > 0) {
                // Valid credentials 
                $_SESSION['logged_in'] = true; 
                $_SESSION['username'] = $_POST['username']; 

                setcookie("logged_in", "true", time() + (86400*7), "/"); 
                setcookie("username", $_POST['username'], time() + (86400*7), "/");

                header('Location: ../game-db/assignment_m1.php'); 
            }
            else {
                // Invalid credentials 
                $error = "ACCESS DENIED: AUTHENTICATION FAILED."; 
            }
        }
    }
?>

<!DOCTYPE html> 
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../game-db/shared_m1.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="lib/font/css/open-iconic-bootstrap.min.css" rel="stylesheet">
    <title>Danah Yun | Final Project Login Page</title>

    <style>
        body {
            background: linear-gradient(#121212 30%, #2c2c54 100%);
            color: #fff;
            font-family: 'Orbitron', sans-serif;
            height: 100%; 
            background-repeat: no-repeat; 
            background-attachment: fixed; 
            margin: 0; 
            overflow: hidden; 
        }

        h1 {
            font-family: 'Orbitron', sans-serif;
            color: #00ff99;
            text-align: center;
            font-size: 3.0em; 
            letter-spacing: 0.20em;
            text-shadow: 0 0 10px #00ff99;
        }

        .form-control {
            background-color: #1c1c2e;
            border: 1px solid #00ff99;
            box-shadow: 0 0 5px #00ff99;
        }

        .form-control:focus {
            background-color: #1c1c2e;
            box-shadow: 0 0 15px #00ff99;
            border: 1px solid #00ff99;
            color: #00ff99;
        }

        label {
            color: #00ff99;
            text-shadow: 0 0 3px #00ff99;
        }

        .btn-primary {
            background-color: #1c1c2e;
            font-family: 'Orbitron', sans-serif;
            border: 2px solid #1E90FF; 
            color: #00ff99;
            text-shadow: 0 0 3px #00ff99;
            padding-top: 10px;
            padding-bottom: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            transform: scale(1.1);
            border-color: #94c9ff; 
            background-color: #1c1c2e;
            box-shadow: 0 0 15px #1E90FF;
            color: #F1FFE7;
        }

        .btn-light {
            background-color: #1c1c2e;
            font-family: 'Orbitron', sans-serif;
            border: 2px solid #ff00ff;
            color: #00ff99;
            text-shadow: 0 0 3px #00ff99;
            padding-top: 10px;
            padding-bottom: 10px;
            margin-left: 20px; 
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-light:hover {
            transform: scale(1.1);
            border-color: #fcb1fc; 
            background-color: #1c1c2e;
            box-shadow: 0 0 15px #ff00ff;
            color: #F1FFE7; 
        }

        .reroute {
            color: #F1FFE7;
            text-decoration: none;
        }

        .reroute:hover {
            color: #F1FFE7;
            text-shadow: 0 0 10px #00ff99;
        }
    </style>
</head>
<body>
<div class="container">
		<div class="row">
			<h1 class="col-12 mt-4 mb-4">LOGIN</h1>
		</div> <!-- .row -->
	</div> <!-- .container -->

	<div class="container">

		<form action="login.php" method="POST">

			<div class="row mb-3">
				<div class="text-danger col-sm-9 ml-sm-auto">
					<?php
						if (!empty($error) ) {
							echo $error;
						}
					?>
				</div>
			</div> 
            
            <!-- USERNAME -->
            <div class="form-group row">
                <label for="username-id" class="col-sm-3 col-form-label text-sm-right">USERNAME: </label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="username-id" name="username">
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group row">
                <label for="password-id" class="col-sm-3 col-form-label text-sm-right">PASSWORD: </label>
                <div class="col-sm-9">
                    <input type="password" class="form-control" id="password-id" name="password">
                </div>
            </div> 

			<div class="form-group row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-9 mt-3">
                        <button type="submit" class="btn btn-primary">LOGIN</button>
                        <a href="../game-db/assignment_m1.php" role="button" class="btn btn-light">CANCEL</a>
                    </div>
                </div> 

            <div class="row">
			    <div class="col-sm-9 ml-sm-auto">
				    <a class="reroute" href="register_form.php">Create an account</a>
			    </div>
		    </div> 
		</form>
	</div>
</body>
</html>