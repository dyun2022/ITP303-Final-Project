<?php 
    // DB Credentials
    require '../../config/config.php';  

    // Establish DB Connection 
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); 

    // Check for MySQL Connection Errors 
    if ($mysqli -> connect_errno) {
        echo $mysqli -> connect_error; 
        exit(); 
    }

    // Submit SQL Query 
    // genres drop down
    $sql_genres = "SELECT * 
                    FROM genres;"; 
    $results_genres = $mysqli -> query($sql_genres); 
    //check for SQL errors
    if ($results_genres == false) {
        $mysqli -> close(); 
        exit(); 
    }
    $results_genres = $mysqli -> query($sql_genres); 

    // ratings drop down
    $sql_ratings = "SELECT *
                        FROM ratings;"; 
    $results_ratings = $mysqli -> query($sql_ratings);
    if($results_ratings == false) {
        $mysqli -> close(); 
        exit(); 
    }
    $results_ratings = $mysqli -> query($sql_ratings); 

    $sql_directors = "SELECT *
                        FROM directors;"; 
    $results_directors = $mysqli -> query($sql_directors); 
    if($results_directors == false) {
        $mysqli -> close(); 
        exit(); 
    }
    $results_directors = $mysqli -> query($sql_directors);

    // close DB Connection 
    $mysqli -> close(); 
?>
<!DOCTYPE html>
<html>

<head>
    <title>Danah Yun | Final Project Personal List Page</title>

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
            color: #00FFDD;
            text-shadow: 0px 0px 10px #00FFDD;
        }

        h1 {
            margin-top: 80px;
            font-family: "orbitron", sans-serif;
            font-size: 2.6em;
            color: #F1FFE7;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        h2 {
            font-family: "orbitron", sans-serif;
            font-size: 2.0em;
            color: #F1FFE7;
        }

        html, body {
            height: 100%; 
            margin: 0; 
            padding: 0; 
        }

        body {
            background: linear-gradient(#121212 30%, #2c2c54 100%);
            background-repeat: no-repeat; 
            background-attachment: fixed; 
        }

        li {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        .container {
            padding-top: 10px; 
            display: flex; 
            justify-content: center; 
            padding-bottom: 50px; 
        }

        label {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            color: #FFFFCC;
            text-shadow: 0px 0px 3px #FFFFCC;
        }

        input {
            font-family: "prototype", sans-serif;
        }

        #search-form {
            width: 90%; 
            margin: auto; 
        }

        .btn-primary {
            font-family: "orbitron", sans-serif;
            color: #F1FFE7;
            background-color: #30acff;
            border: 2px solid #70c6ff;
            color: #F1FFE7;
            box-shadow: 0px 0px 10px #30acff;
        }

        .btn-primary:hover {
            background-color: #30acff;
            border: 2px solid #70c6ff;
            box-shadow: 0px 0px 20px #30acff;
        }

        img {
            height: 250px;
            width: auto; 
        }

        .card {
            border-radius: 15px; 
            background-color: #1f1f3a; 
            box-shadow: 0px 0px 20px #30acff; 
            padding: 15px; 
            
        }

        .card-title {
            font-family: "orbitron", sans-serif;
            font-size: 1.8em;
            color: #FFFFCC;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        input, select, textarea {
            border: 2px solid #30acff;
            box-shadow: 0px 0px 10px #30acff;
            border-radius: 10px;
            transition: box-shadow 0.3s ease-in-out; 
        }

        .card:hover {
            transform: scale(1.02);
            transition: transform 0.2s ease-in-out;
            box-shadow: 0px 0px 30px #FF007F;
        }

        p {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            color: #F1FFE7;
        }

        .btn-leave {
            background-color: #ff4d4d; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 10px #ff4d4d;
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7;
            font-size: 0.8em; 
            padding: 5px 10px; 
            margin-bottom: 10px; 
            margin-top: -5px; 
        }

        .btn-leave:hover {
            color: #F1FFE7; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 20px #ff1a1a;
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <div id="header">
            <h1>GAME RECOMMENDATIONS</h1>
            <p class="greeting">Ready to discover your next favorite game, Player <?php echo $_SESSION['username']; ?>?</p>
            <div class="leave_button">
                <a href="../login/logout.php" class="btn btn-lg btn-leave">EXIT</a>
            </div>
        </div>
    <?php else: ?>
        <div id="header">
            <h1>GAME RECOMMENDATIONS</h1>
            <p>Explore a world of games!</p>
        </div>
    <?php endif; ?>

    <ul id="navbar">
        <li><a href="assignment_m1.php">HOME</a></li>
        <li><a href="" id="active-menu">GAMES</a></li>
        <li><a href="personal_list.php">PERSONAL LIST</a></li>
    </ul>

    <div class="container mt-5">
        <div class="card">
            <h2 class="card-title mb-4">Search for a Game</h2>
            <form action="games_rec_results.php" id="search-form" method="GET">
                <!-- ENTER GAME NAME -->
                <div class="form-group row">
                    <label for="game-id" class="col-sm-3 col-form-label text-sm-right">Name of Game:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="game-id" name="game_title" placeholder="Enter game name here...">
                    </div>
                </div>
                <!-- CHOOSE GAME GENRE -->
                <div class="form-group row">
                    <label for="genre-id" class="col-sm-3 col-form-label text-sm-right">Genre:</label>
                    <div class="col-sm-9">
                        <select name="genre_id" id="genre-id" class="form-control">
                        <option value="" selected>-- All --</option>
                        <?php while ($row = $results_genres -> fetch_assoc()) : ?>
                            <option value = '<?php echo $row['genre_id']; ?>'>
                                <?php echo $row['genre']; ?>
                            </option>
                        <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <!-- CHOOSE DIRECTORS -->
                <div class="form-group row">
                    <label for="director-id" class="col-sm-3 col-form-label text-sm-right">Directors:</label>
                    <div class="col-sm-9">
                        <select name="director_id" id="director-id" class="form-control">
                            <option value="" selected>-- All --</option>
                            <?php while ($row = $results_directors -> fetch_assoc()) : ?>
                                <option value='<?php echo $row['director_id']; ?>'>
                                    <?php echo $row['directors']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <!-- CHOOSE RATING -->
                <div class="form-group row">
                    <label for="rating-id" class="col-sm-3 col-form-label text-sm-right">Rating:</label>
                    <div class="col-sm-3">
                        <select name="rating_id" id="rating-id" class="form-control">
                            <option value="" selected>-- All --</option>
                            <?php while ($row = $results_ratings -> fetch_assoc()) : ?>
                                <option value='<?php echo $row['rating_id']; ?>'>
                                    <?php echo $row['rating']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-9 mt-2">
                        <button type="submit" class="btn btn-primary">Recommend!</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>