<?php session_start();?>
<!DOCTYPE html>
<html>

<head>
    <title>Danah Yun | Final Project Front-End Pages</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="shared_m1.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link href="lib/font/css/open-iconic-bootstrap.min.css" rel="stylesheet">

    <style>
        #header {
            background-image: url('img_m1/ITP303_FP_header.jpg');
            display: flex;
            flex-direction: column;
            background-size: cover;
            justify-content: center;
            height: 250px;
            width: auto;
            text-align: center;
            line-height: 100px;
            color: #00FFDD;
            text-shadow: 0px 0px 10px #00FFDD;
        }

        body {
            background: linear-gradient(#121212 30%, #2c2c54 100%);
        }

        .container {
            background-color: #45404F;
            border: 7.5px solid #a2fcfc;
            box-shadow: 0px 0px 15px #00FFFF;
            border-radius: 20px;
        }

        h1 {
            margin-top: 90px;
            font-family: "orbitron", sans-serif;
            font-size: 3.5em;
            color: #F1FFE7;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        h2 {
            font-family: "orbitron", sans-serif;
            font-size: 2.0em;
            color: #F1FFE7;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        p {
            font-family: "prototype", sans-serif;
            font-size: 1.3em;
            padding: 5px;
            margin: 5px;
            color: #F1FFE7;
        }

        #game_img {
            width: 230px;
            height: auto;
            float: right;
            margin: 15px;
            border: 3px solid #FF007F;
            box-shadow: 0px 0px 15px #FF007F;
        }

        .container,
        #game_banner {
            width: 100%;
            margin-top: 50px;
            margin-bottom: 50px;
        }

        #game_banner {
            border-top: 3px solid #FF007F;
            border-bottom: 3px solid #FF007F;
            box-shadow: 0px 0px 15px #FF007F;
        }

        hr {
            border: 2px solid #B19CD9;
            width: 100%;
            margin: 20px auto;
            box-shadow: 0px 0px 10px #B19CD9;
        }

        li {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        .sign-up {
            background-color: #1f1f3a; 
            box-shadow: 0px 0px 25px #cc00ff;
            border: 1.5px solid #f2cafc;
            border-radius: 20px; 
            padding: 20px;
            margin-top: 5px; 
            margin-bottom: 25px; 
            text-align: center; 
        }

        .leave_button {
            margin-top: -70px; 
        }

        h3 {
            font-family: "orbitron", sans-serif;
            color: #F1FFE7;
            text-shadow: 0px 0px 5px #F1FFE7;
        }

        label {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            color: #F1FFE7;
        }

        .btn-primary {
            font-family: "orbitron", sans-serif;
            color: #F1FFE7;
            background-color: #30acff;
            border: 2px solid #70c6ff;
            box-shadow: 0px 0px 10px #30acff;
        }

        .btn-primary:hover {
            background-color: #30acff;
            border: 2px solid #70c6ff;
            box-shadow: 0px 0px 20px #30acff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        input {
            font-family: "prototype", sans-serif;
        }

        .btn-info {
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7; 
            margin-top: 20px;
            margin-bottom: 10px; 
            background-color: #FF00FF;
            border: 2px solid #FF84FF;
            box-shadow: 0px 0px 10px #FF00FF;
        }

        .btn-info:hover {
            background-color: #FF00FF;
            border: 2px solid #FF84FF;
            box-shadow: 0px 0px 20px #FF00FF;
            transform: translateY(-5px);
        }

        .btn-main_leave {
            background-color: #ff4d4d; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 10px #ff4d4d;
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7;
        }

        .btn-main_leave:hover {
            color: #F1FFE7; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 20px #ff4d4d;
            transform: translateY(-5px);
        }

        .btn-leave {
            background-color: #ff4d4d; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 10px #ff4d4d;
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7;
            font-size: 0.8em; 
            padding: 5px 10px; 
        }

        .btn-leave:hover {
            color: #F1FFE7; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 20px #ff1a1a;
            transform: translateY(-5px);
        }

        .btn-sign_up {
            background-color: #02d602; 
            border: 2px solid #b8f2b8;
            box-shadow: 0px 0px 10px #02d602;
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7;
        }

        .btn-sign_up:hover {
            color: #F1FFE7; 
            border: 2px solid #b8f2b8;
            box-shadow: 0px 0px 20px #02d602;
            transform: translateY(-5px);
        }

        .content_box {
            display: flex; 
            justify-content: center; 
        }

        .greeting {
            margin-top: -50px; 
        }

    </style>
</head>

<body>
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <div id="header">
            <h1>Lvl&infin;nity</h1>
            <p class="greeting">Welcome, Player <?php echo $_SESSION['username']; ?>!</p>
            <div class="leave_button">
                <a href="../login/logout.php" class="btn btn-lg btn-leave">EXIT</a>
            </div>
        </div>
    <?php else: ?>
        <div id="header">
            <h1>Lvl&infin;nity</h1>
            <p>Welcome to your personal game log!</p>
        </div>
    <?php endif; ?>

    <!-- visible content -->
    <ul id="navbar">
        <li><a href="" id="active-menu">HOME</a></li>
        <li><a href="games.php">GAMES</a></li>
        <li><a href="personal_list.php">PERSONAL LIST</a></li>
    </ul>

    <div class="container">
        <div class="content_box row mt-4">
            <div id="content">
                <h2 class="col-12">About Lvl&infin;nity</h2>
                <img id="game_img"
                    src="https://img.freepik.com/premium-vector/game-zone-neon-signs-style-text_118419-3294.jpg"
                    alt="game_img">
                <p><strong>This website is designed for all gamers!!!</strong></p>
                <p>
                    If you've played games before, you can organize your own list
                    of all the games you've played. This list can be personalized by
                    adding your rating and thoughts of each game. This website will be a
                    great tool to help you keep track of all the games you've played!
                </p>
                <p>
                    For new gamers, this website can be used to recommend games for you
                    based on your preferred genre, year, and more! It will be a great way
                    for you to start your personal list of games.
                </p>
            </div>

            <a href="project_summary.html" class="btn btn-lg btn-info">PROJECT DETAILS</a>

            <hr>
            <img id="game_banner"
                src="img_m1/game_banner.webp"
                alt="game_banner">
            <hr>

            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) : ?>
                <div class="sign-up">
                    <div class="sign_up">
                        <h3>Ready to leave?</h3>
                    </div>
                    <a href="../login/logout.php" class="btn btn-lg btn-main_leave">LEAVE LVL&infin;NITY</a>
                </div>
            <?php else: ?> 
                <div class="sign-up">
                    <div class="sign_up">
                        <h3>Want to join Lvl&infin;nity?</h3>
                    </div>
                    <a href="../login/register_form.php" class="btn btn-lg btn-sign_up">ACTIVATE LVL&infin;NITY</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>