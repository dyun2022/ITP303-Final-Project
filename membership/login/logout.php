<?php 
    session_start(); 
    session_unset(); 
    session_destroy(); 

    unset($_COOKIE['logged_in']); 
    unset($_COOKIE['username']); 
?>
<!DOCTYPE html> 
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="../game-db/shared_m1.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="lib/font/css/open-iconic-bootstrap.min.css" rel="stylesheet">
    <title>Danah Yun | Final Project Logout Page</title>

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

    p {
        font-family: "prototype", sans-serif;
        font-size: 1.3em;
        text-shadow: 0px 0px 5px #F1FFE7;
        padding: 5px;
        margin: 5px;
        color: #F1FFE7;
    }

    .container_card {
        border-radius: 15px; 
        background-color: #1f1f3a; 
        border: 2px solid #a2fcfc; 
        box-shadow: 0px 0px 20px #9b4dff; 
        padding: 15px;
        margin: 20px; 
    }

    .btn-login {
        background-color: #02d602; 
        border: 2px solid #b8f2b8;
        box-shadow: 0px 0px 10px #02d602;
        font-family: "orbitron", sans-serif; 
        font-size: 0.9em; 
        color: #F1FFE7;
    }

    .btn-login:hover {
        color: #F1FFE7; 
        border: 2px solid #7cd67c;
        border: 2px solid #b8f2b8;
        box-shadow: 0px 0px 20px #02d602;
        transform: translateY(-5px);
    }

    .btn-return {
        background-color: #30ACFF; 
        border: 2px solid #b6e0fc;
        box-shadow: 0px 0px 10px #70C6FF;
        font-family: "orbitron", sans-serif; 
        font-size: 0.9em; 
        color: #F1FFE7;
    }

    .btn-return:hover {
        color: #F1FFE7; 
        border: 2px solid #b6e0fc;
        box-shadow: 0px 0px 20px #70C6FF;
        transform: translateY(-5px);
    }

    .container_buttons {
        display: flex;
        justify-content: center;
        gap: 20px; /* Adds space between buttons */
        flex-wrap: wrap; /* Allows buttons to wrap on smaller screens */
        margin-top: 10px;
    }
    </style>
</head>
<body>
    <div class="container_card">
        <h1>GOODBYE, PLAYER</h1>
        <p>You've successfully logged out of Lvl&infin;nity. See you next time!</p>
        <div class="container_buttons">
            <a href="../game-db/assignment_m1.php" class="btn btn-lg btn-return">REBOOT: RETURN TO MAIN</a>
            <a href="login.php" class="btn btn-lg btn-login">RE-ACTIVATE LVL&infin;NITY</a>
        </div>
    </div>
</body>
</html>