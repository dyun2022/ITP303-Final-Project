<?php
    // DB Credentials
    require '../../config/config.php'; 

    // Connect DB 
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); 

    // check for MySQL Connection Errors 
    if ($mysqli -> connect_errno) {
        echo $mysqli -> connect_error; 
        exit(); 
    }

    $mysqli -> set_charset('utf8'); 

    $sql = "SELECT games.game_title AS game_title, games.release_date,
                genres.genre, ratings.rating, directors.directors,
                games.img_url, game_id
            FROM games
            LEFT JOIN genres 
            ON genres.genre_id = games.genre_id
            LEFT JOIN ratings 
            ON ratings.rating_id = games.rating_id
            LEFT JOIN directors 
            ON directors.director_id = games.director_id
            WHERE 1 = 1"; 
    
    if (isset($_GET['game_title']) && !empty($_GET['game_title'])) {
        $game_title = $_GET['game_title']; 
        $sql = $sql . " AND games.game_title LIKE '%$game_title%'";
    }
    if (isset($_GET['release_date']) && !empty($_GET['release_date'])) {
        $release_date = $_GET['release_date']; 
        $sql = $sql . " AND games.release_date LIKE '%$release_titles%'"; 
    }
    if (isset($_GET['genre_id']) && !empty($_GET['genre_id'])) {
        $genre_id = $_GET['genre_id']; 
        $sql = $sql . " AND games.genre_id = $genre_id"; 
    }
    if (isset($_GET['rating_id']) && !empty($_GET['rating_id'])) {
        $rating_id = $_GET['rating_id']; 
        $sql = $sql . " AND games.rating_id = $rating_id"; 
    }
    if (isset($_GET['director_id']) && !empty($_GET['director_id'])) {
        $director_id = $_GET['director_id']; 
        $sql = $sql . " AND games.director_id = $director_id"; 
    }
    if (isset($_GET['img_url']) && !empty($_GET['img_url'])) {
        $img_url = $_GET['img_url']; 
        $sql = $sql . " AND games.img_url = $img_url"; 
    }

    $sql = $sql . ";"; 

    // run SQL 
    $results = $mysqli -> query($sql); 

    // Check for SQL Errors
    if (!$results) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }

    $total_results = $results -> num_rows; 
    $results_per_page = 12; 
    $last_page = ceil($total_results / $results_per_page); 

    if (isset($_GET['page']) && trim($_GET['page']) != '') {
        $current_page = $_GET['page']; 
    }
    else {
        $current_page = 1; 
    }

    if ($current_page < 1 || $current_page > $last_page) {
        $current_page = 1; 
    }

    $start_index = ($current_page - 1) * $results_per_page; 

    $sql = rtrim($sql, ';'); 

    $sql = $sql . " LIMIT $start_index, $results_per_page;"; 

    // run SQL 
    $results = $mysqli -> query($sql); 

    // Check for SQL Errors
    if (!$results) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }

    // Close DB Connection
    $mysqli -> close(); 
?>
<!DOCTYPE html> 
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="shared_m1.css">
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <title>Danah Yun | Final Project Game Search Results Page</title>
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

        <style>
            body {
                background: linear-gradient(#121212 30%, #2c2c54 100%);
                background-repeat: no-repeat; 
                background-attachment: fixed; 
            }

            .game_name {
                color: #F1FFE7;
                font-family: "orbitron", sans-serif;
                font-size: 1.2em;
                margin-top: 10px;
                text-shadow: 0 0 5px #00c8ff;
                text-align: center;
            }

            .game_rec_list {
                display: flex; 
                flex-wrap: wrap; 
                justify-content: center; 
                margin-top: 20px; 
                margin-bottom: 20px; 
                gap: 30px 40px; 
            }

            .game_card {
                border-radius: 10px; 
                width: 270px; 
                background: #1f1f3a; 
                box-shadow: 0px 0px 20px #30acff;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                overflow: hidden; 
                position: relative; 
            }

            .game_card:hover {
                transform: translateY(-10px);
                box-shadow: 0 0 25px #FF007F;
            }

            .game_card img {
                width: 100%; 
                height: auto; 
                border-radius: 8px; 
            }

            p {
                font-family: "prototype", sans-serif;
                font-size: 1.2em;
                color: #F1FFE7;
            }

            .game_info {
                padding-left: 15px; 
                padding-right: 15px;
            }
            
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
                margin-top: 100px;
                font-family: "orbitron", sans-serif;
                font-size: 2.6em;
                color: #F1FFE7;
                text-shadow: 0px 0px 10px #F1FFE7;
            }

            .back_button {
                margin: 20px auto;
                text-align: center;
                padding: 10px 20px;
                background-color: #00c8ff;
                color: #F1FFE7;
                font-family: "orbitron", sans-serif;
                font-size: 1.2em;
                border: 3px solid #70c6ff;
                border-radius: 5px;
                box-shadow: 0px 0px 15px #00c8ff;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .back_button:hover {
                transform: translateY(-7px);
                box-shadow: 0 0 20px #00c8ff;
                text-decoration: none;
                color: #F1FFE7;
            }

            li {
                font-family: "prototype", sans-serif;
                font-size: 1.2em;
                text-shadow: 0px 0px 10px #F1FFE7;
            }

            .page_number {
                font-family: "prototype", sans-serif;
                color: #F1FFE7;
            }

            .pagination {
                align-items: center;
                gap: 10px; 
                margin-top: 20px;       
            }

            .pagination .page-link {
                text-decoration: none;
                color: #F1FFE7; 
                background: #4b4b71;
                border: 1px solid #70c6ff;
                border-radius: 5px;
                font-family: "orbitron", sans-serif;
                box-shadow: 0px 0px 10px #70c6ff;
            }

            .pagination .page-link:hover {
                background: #FF007F;
                box-shadow: 0px 0px 15px #FF007F;
                border: 1px solid #ffa1d0;
                transform: translateY(-4px);
            }

            .pagination .page-item.active .page-link {
                background: #FF007F;
                border: 1px solid #ffa1d0;
                box-shadow: 0px 0px 10px #FF007F;
            }

            .pagination .page-item.disabled .page-link {
                color: #F1FFE7;
                background: #1a1a2e;
                border: 1px solid #70c6ff;
            }

            .greeting {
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
                <h1>GAME SEARCH RESULTS</h1>
                <p class="greeting">Here are your search results, Player <?php echo $_SESSION['username']; ?>!</p>
                <div class="leave_button">
                    <a href="../login/logout.php" class="btn btn-lg btn-leave">EXIT</a>
                </div>
            </div>
        <?php else: ?>
            <div id="header">
                <h1>GAME RECOMMENDATIONS</h1>
                <p>Here are your search results!</p>
            </div>
        <?php endif; ?>

        <ul id="navbar">
            <li><a href="assignment_m1.php">HOME</a></li>
            <li><a href="" id="active-menu">GAMES</a></li>
            <li><a href="personal_list.php">PERSONAL LIST</a></li>
        </ul>

        <div class="container">
            <div class="row">
                <a href="games.php" class="back_button">Other Recommendations</a>
            </div>
        </div>

        <!-- PAGINATION -->
        <div class="col-12">
            <div class="page_number">
                Showing
                <?php echo $start_index + 1 ?>
                - 
                <?php echo $start_index + $results -> num_rows ?>
                of 
                <?php echo $total_results ?>
                result(s) 
            </div>
            <nav aria-label="Page navigation example">
				<ul class="pagination justify-content-center">
                    <!-- FIRST -->
					<li class="page-item">
						<a class="page-link" href="<?php
						    $_GET['page'] = 1;
						    echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">First</a>
					</li>
                    <!-- PREVIOUS -->
					<li class="page-item <?php
						if ($current_page <= 1) {
							echo 'disabled';
						}
					?>">
						<a class="page-link" href="<?php
						    $_GET['page'] = $current_page - 1;
						    echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Previous</a>
					</li>
                    <!-- CURRENT -->
					<li class="page-item active">
						<a class="page-link" href="">
						    <?php echo $current_page; ?>
						</a>
					</li>
                    <!-- NEXT -->
					<li class="page-item <?php
						if ($current_page >= $last_page) {
							echo 'disabled';
						}
					    ?>">
						<a class="page-link" href="<?php
							$_GET['page'] = $current_page + 1;
							echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Next</a>
					</li>
                    <!-- LAST -->
					<li class="page-item">
						<a class="page-link" href="<?php
							$_GET['page'] = $last_page;
							echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Last</a>
					</li>
				</ul>
			</nav>
         </div>

        <div class="game_rec_list" id="game_rec_list">
            <?php while ($row = $results -> fetch_assoc()) : ?>
            <div class="game_card">
                <img class="game_cover" src="<?php echo $row['img_url']; ?>" alt="Game_Cover">
                <div class="game_info">
                    <h2 class="game_name"><?php echo $row['game_title']; ?></h2>
                    <p>Directors: <?php echo $row['directors']; ?></p>
                    <p>Genre: <?php echo $row['genre']; ?></p>
                    <p>Rating: <?php echo $row['rating']; ?></p>
                    <p>Release Date: <?php echo $row['release_date']; ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="col-12">
        <nav aria-label="Page navigation example">
				<ul class="pagination justify-content-center">
                    <!-- FIRST -->
					<li class="page-item">
						<a class="page-link" href="<?php
						    $_GET['page'] = 1;
						    echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">First</a>
					</li>
                    <!-- PREVIOUS -->
					<li class="page-item <?php
						if ($current_page <= 1) {
							echo 'disabled';
						}
					?>">
						<a class="page-link" href="<?php
						    $_GET['page'] = $current_page - 1;
						    echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Previous</a>
					</li>
                    <!-- CURRENT -->
					<li class="page-item active">
						<a class="page-link" href="">
						    <?php echo $current_page; ?>
						</a>
					</li>
                    <!-- NEXT -->
					<li class="page-item <?php
						if ($current_page >= $last_page) {
							echo 'disabled';
						}
					    ?>">
						<a class="page-link" href="<?php
							$_GET['page'] = $current_page + 1;
							echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Next</a>
					</li>
                    <!-- LAST -->
					<li class="page-item">
						<a class="page-link" href="<?php
							$_GET['page'] = $last_page;
							echo $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET);
						?>">Last</a>
					</li>
				</ul>
			</nav>
        </div>

        <div class="container">
            <div class="row">
                <a href="games.php" class="back_button">Other Recommendations</a>
            </div>
        </div>
    </body>
</html>