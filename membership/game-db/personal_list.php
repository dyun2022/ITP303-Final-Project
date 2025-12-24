<?php 
    // DB Credentials
    require '../../config/config.php'; 

    // user not logged in and cookie not set 
    if ((!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] != true) 
        && (!isset($_COOKIE['logged_in']) || $_COOKIE['logged_in'] != "true")) {
        header('Location: ../register_form.php'); 
    }
    else {
        if (!isset($_SESSION['logged_in']) && isset($_COOKIE['logged_in'])) {
            $_SESSION['logged_in'] = true; 
            $_SESSION['username'] = $_COOKIE['username']; 
        }
    }

    // Establish DB Connection 
    $mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME); 

    // Check for MySQL Connection Errors 
    if ($mysqli -> connect_errno) {
        echo $mysqli -> connect_error; 
        exit(); 
    }

    $mysqli -> set_charset('utf8'); 

    // GENRES
    $sql_genres = "SELECT * FROM genres;"; 
    $results_genres = $mysqli -> query($sql_genres); 
    if ($results_genres == false) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }
    $sql_genre = "SELECT * FROM genres;"; 
    $results_genre = $mysqli -> query($sql_genre); 
    if ($results_genre == false) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }
    $genre_map = []; 
    while ($row = $results_genre -> fetch_assoc()) {
        $genre_map[$row['genre_id']] = $row['genre']; 
    }

    // RATINGS 
    $sql_ratings = "SELECT * FROM ratings;"; 
    $results_ratings = $mysqli -> query($sql_ratings); 
    if ($results_ratings == false) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }
    $sql_rating = "SELECT * FROM ratings;"; 
    $results_rating = $mysqli -> query($sql_rating); 
    if ($results_rating == false) {
        echo $mysqli -> error; 
        $mysqli -> close(); 
        exit(); 
    }
    $rating_map = []; 
    while ($row = $results_rating -> fetch_assoc()) {
        $rating_map[$row['rating_id']] = $row['rating']; 
    }

    // Close DB Connection 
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
            margin-top: 65px;
            font-family: "orbitron", sans-serif;
            font-size: 3.5em;
            color: #F1FFE7;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        body {
            background: linear-gradient(#121212 30%, #2c2c54 100%);
        }

        li {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            text-shadow: 0px 0px 10px #F1FFE7;
        }

        .game_cover {
            height: 250px;
            width: auto;
            border-radius: 8px;
            box-shadow: 0px 0px 15px #00c8ff95;
        }

        #game_delete {
            font-family: "orbitron", sans-serif;
        }

        .badge-dark-green {
            background-color: rgb(37, 119, 37);
            border: 1px solid #34ff34;
            box-shadow: 0px 0px 10px 2px #34ff34;
            font-family: "prototype", sans-serif;
            padding: 5px 10px;
            color: #F1FFE7;
            margin-left: 10px; 
        }

        .badge-light-green {
            background-color: #2c9a2c;
            border: 1px solid #66fe66;
            box-shadow: 0px 0px 10px 2px #66fe66;
            font-family: "prototype", sans-serif;
            padding: 5px 10px;
            color: #F1FFE7;
            margin-left: 10px;
        }

        .badge-yellow {
            background-color: #F2A71B;
            border: 1px solid #FFD300;
            font-family: "prototype", sans-serif;
            color: #F1FFE7;
            padding: 5px 10px;
            box-shadow: 0px 0px 10px 2px #FFD300;
            margin-left: 10px;
        }

        .badge-orange {
            background-color: #D95E02;
            border: 1px solid #FF8400;
            box-shadow: 0px 0px 10px 2px #FF8400;
            font-family: "prototype", sans-serif;
            padding: 5px 10px;
            color: #F1FFE7;
            margin-left: 10px;
        }

        .badge-danger {
            background-color: #B22222;
            border: 1px solid #ff3a3a;
            box-shadow: 0px 0px 10px 2px #ff3a3a;
            font-family: "prototype", sans-serif;
            padding: 5px 10px;
            color: #F1FFE7;
            margin-left: 10px;
        }

        .badge-blue {
            margin-top: 15px; 
            background-color: #00BFFF;
            border: 1px solid #abeaff;
            box-shadow: 0px 0px 10px 2px #abeaff;
            font-family: "prototype", sans-serif;
            padding: 5px 10px;
            color: #F1FFE7;
            margin-left: 10px; 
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

        .btn-outline-danger {
            box-shadow: 0px 0px 10px #ff3a3a;
        }

        .btn-outline-danger:hover {
            box-shadow: 0px 0px 20px #ff3a3a;
        }

        .delete-btn {
            color: white; 
            font-family: "orbitron", sans-serif;
            font-size: 0.8em; 
            margin-top: 10px; 
            border-radius: 8px; 
            display: block; 
            margin-left: auto; 
            margin-right: auto; 
            background-color: #ff3a3a; 
            box-shadow: 0px 0px 5px #ff3a3a;
            border: none; 
        }

        .delete-btn:hover {
            box-shadow: 0px 0px 10px #ff3a3a;
        }

        input {
            font-family: "prototype", sans-serif;
        }

        select {
            font-family: "prototype", sans-serif;
        }

        .game_list {
            display: flex; 
            flex-wrap: wrap; 
            justify-content: center; 
            margin-top: 20px; 
            margin-bottom: 20px; 
            gap: 20px 30px; 
        }

        .game_card {
            background-color: #222;
            border-radius: 10px;
            padding: 20px;
            width: 280px;
            box-shadow: 0 0 15px rgba(0, 200, 255);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center; 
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
            box-shadow: 0 0 10px rgba(0, 200, 255, 0.6);
        }

        .directors_list {
            border-radius: 8px; 
            background-color: #222;  
            box-shadow: 0 0 10px rgba(0, 200, 255);
            border: 1px solid #91e7ff; 
            margin-top: 20px; 
            padding-left: 3px; 
            padding-right: 3px;
            color: #F1FFE7;
            font-family: "prototype", sans-serif;
        }

        .game_name {
            color: #F1FFE7;
            font-family: "orbitron", sans-serif;
            font-size: 1.2em;
            margin-top: 10px;
            text-shadow: 0 0 5px #00c8ff;
            text-align: center;
        }

        .directors, .genre, .rating {
            color: #F1FFE7; 
            font-family: "prototype", sans-serif;
            text-align: center; 
            font-size: 1em; 
            margin-top: 10px; 
            margin-bottom: 10px; 
        }

        .game_score {
            color: #FFD300;
            font-weight: bold;
            text-align: center;
            margin-top: 5px;
        }

        .game_summary {
            color: #F1FFE7; 
            font-family: "prototype", sans-serif;
            text-align: center; 
            font-size: 1em; 
            margin-top: 10px; 
        }

        input, select, textarea {
            border: 2px solid #30acff;
            font-family: "prototype", sans-serif;
            box-shadow: 0px 0px 10px #30acff;
            border-radius: 10px;
            transition: box-shadow 0.3s ease-in-out; 
        }

        small {
            font-family: "prototype", sans-serif;
        }

        .genre_selection { 
            margin-bottom: 5px; 
        }

        .directors_selection { 
            margin-bottom: 5px; 
        }

        p {
            color: #F1FFE7; 
            font-family: "prototype", sans-serif;  
        }

        .btn-leave {
            background-color: #ff4d4d; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 10px #ff4d4d;
            font-family: "orbitron", sans-serif; 
            color: #F1FFE7;
            font-size: 0.8em; 
            padding: 5px 10px; 
            margin-bottom: 50px; 
            margin-top: -5px; 
        }

        .btn-leave:hover {
            color: #F1FFE7; 
            border: 2px solid #ffb8b8;
            box-shadow: 0px 0px 20px #ff1a1a;
            transform: translateY(-5px);
        }

        p {
            font-family: "prototype", sans-serif;
            font-size: 1.2em;
            color: #F1FFE7;
        }
    </style>
</head>

<body>
    <?php if ((isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) || 
                (isset($_COOKIE['logged_in']) && $_COOKIE['logged_in'] == "true")
            ): ?>
            <div id="header">
                <h1>PERSONAL GAMES LIST</h1>
                <p class="greeting">Ready to log your gaming adventures, Player <?php echo $_SESSION['username']; ?>?</p>
                <div class="leave_button">
                    <a href="../login/logout.php" class="btn btn-lg btn-leave">EXIT</a>
                </div>
            </div>
        <?php else: ?>
            <div id="header">
                <h1>PERSONAL GAMES LIST</h1>
                <p>Ready to log your gaming adventures?</p>
            </div>
        <?php endif; ?>

    <ul id="navbar">
        <li><a href="assignment_m1.php">HOME</a></li>
        <li><a href="games.php">GAMES</a></li>
        <li><a href="" id="active-menu">PERSONAL LIST</a></li>
    </ul>

    <div class="container">
        <div class="row mt-4">
             <h1 class="col-12">Game Log</h1>
            <div class="col-12 mt-4">
                <form id="game_log">
                    <div class="form-row">

                        <!-- GAME NAME -->
                        <div class="col-12 mt-2 col-sm-5 mt-sm-0">
                            <label for="game_name" class="sr-only">Game Name:</label>
                            <input type="text" class="form-control" id="game_name" placeholder="Game Name">
                            <small id="game_name-error" class="form-text text-danger"></small>
                        </div>

                        <!-- GAME COVER PICTURE -->
                        <div class="col-12 mt-2 col-sm-3 mt-sm-0">
                            <label for="image-url" class="sr-only">Cover of Game:</label>
                            <input type="text" class="form-control" id="image-url" placeholder="Cover Image URL:">
                        </div>

                        <!-- SCORE -->
                        <div class="col-12 mt-2 col-sm-2 mt-sm-0">
                            <label for="score" class="sr-only">Score:</label>
                            <select id="score" class="form-control">
                                <option value="5-Star">5-Star</option>
                                <option value="4-Star">4-Star</option>
                                <option value="3-Star">3-Star</option>
                                <option value="2-Star">2-Star</option>
                                <option value="1-Star">1-Star</option>
                            </select>
                        </div>

                        <!-- GENRE -->
                        <div class="genre_selection col-12 mt-2 col-sm-7 mt-sm-0">
                            <select name="genre_id" id="genre_id" class="form-control">
                                <option value="" selected disabled>-- Select One --</option>
                                <?php while ($row = $results_genres -> fetch_assoc()): ?>
                                    <option value="<?php echo $row['genre_id']; ?>">
                                        <?php echo $row['genre']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- RATING -->
                        <div class="rating_selection col-12 mt-2 col-sm-3 mt-sm-0">
                            <select name="rating_id" id="rating_id" class="form-control">
                                <option value="" selected disabled>-- Select One --</option>
                                <?php while ($row = $results_ratings -> fetch_assoc()): ?>
                                    <option value="<?php echo $row['rating_id']; ?>">
                                        <?php echo $row['rating']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- DIRECTORS -->
                        <div class="col-12 mt-2 col-sm-10 mt-sm-0">
                            <label for="directors" class="sr-only">Director/s: </label>
                            <input type="text" class="form-control" id="directors" placeholder="Director/s:">
                            <small id="director_name-error" class="form-text text-danger"></small>
                        </div>

                        <!-- GAME SUMMARY -->
                        <div class="col-12 mt-2 col-sm-10 mt-sm-0">
                            <label for="game_summary" class="sr-only">Game Summary</label>
                            <textarea class="form-control" id="game_summary" rows="5" placeholder="Write your thoughts here!"></textarea>
                            <!-- <input type="text" class="form-control" id="game_summary"
                                    placeholder="Write your thoughts here!"> -->
                            <small id="game_summary-error" class="form-text text-danger"></small>
                        </div>

                        <!-- ADD BUTTON -->
                        <div class="col-12 mt-2 col-sm-auto mt-sm-0">
                            <button role="button" type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <button id="game_delete" class="btn btn-outline-danger mb-3">Delete All</button>

        <div class="game_list" id="game_list">
            <div class="game_card placeholder">
                <img class="game_cover" src="https://m.media-amazon.com/images/M/MV5BYWEyMmNmM2QtODc4NS00NGM3LWI3YzAtNDJhOGI1ZWM0NTM5XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg" alt="Game_Cover">
                <div class="game_name">Detroit Become Human</div>
                <div class="directors">Directors: David Cage </div>
                <div class="genre">Genre: Action-Adventure, Sci-Fi</div>
                <div class="rating">Rating: M</div>
                <div class="game_score">
                    <span class="badge badge-pill mr-3 badge-dark-green">5-Star</span>
                </div>
                <div class="game_summary">This is a great game!</div>
                <button class="delete-btn">Delete</button>
            </div>
        </div>
    </div>

    <script>
        function bindRemoveBtns() {
            const removeButtons = document.querySelectorAll('.delete-btn')

            for (let i = 0; i < removeButtons.length; i++) {
                removeButtons[i].onclick = function () {
                    // remove entire row
                    this.closest(".game_card").remove()
                }
            }
        }

        document.querySelector("#game_delete").onclick = () => {
            console.log("Click on Delete btn")
            document.querySelector("#game_list").innerHTML = ''
        }

        document.querySelector("#game_log").onsubmit = () => {
            const cover = document.querySelector("#image-url").value.trim()
            const name = document.querySelector("#game_name").value.trim()
            const score = document.querySelector("#score").value
            const genre = document.querySelector("#genre_id").value
            const rating = document.querySelector("#rating_id").value
            const directors = document.querySelector("#directors").value.trim()
            const summary = document.querySelector("#game_summary").value.trim()

            const genreMap = <?php echo json_encode($genre_map); ?>; 
            const ratingMap = <?php echo json_encode($rating_map); ?>;

            if (name.length == 0) {
                document.querySelector("#game_name-error").innerHTML = "ERROR: GAME NAME IS EMPTY"
                return false
            }
            else {
                // remove error message 
                document.querySelector("#game_name-error").innerHTML = ""
            }

            if (name.length > 0) {
                // avoid duplication 
                const listItems = document.querySelectorAll(".game_name")
                for (item of listItems) {
                    if (name === item.innerHTML) {
                        alert(name + " is already on the log.")
                        document.querySelector("#game_name").value = ''
                        return false
                    }
                }
                /*
                    want to recreate this: 
                    <div class="game_card placeholder">
                        <img class="game_cover" src="https://m.media-amazon.com/images/M/MV5BYWEyMmNmM2QtODc4NS00NGM3LWI3YzAtNDJhOGI1ZWM0NTM5XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg" alt="Game_Cover">
                        <div class="game_name">Detroit Become Human</div>
                        <div class="directors">Directors: David Cage </div>
                        <div class="genre">Genre: Action-Adventure, Sci-Fi</div>
                        <div class="rating">Rating: M</div>
                        <div class="game_score">
                            <span class="badge badge-pill mr-3 badge-dark-green">5-Star</span>
                        </div>
                        <div class="game_summary">This is a great game!</div>
                        <button class="delete-btn">Delete</button>
                    </div>
                */
                const div_card = document.createElement("div")
                div_card.classList.add("game_card")

                const img = document.createElement("img")
                img.classList.add("game_cover")
                if (cover.length > 0) {
                    img.src = cover
                }
                else {
                    img.src = "https://cdn.bookauthority.org/dist/images/book-cover-not-available.6b5a104fa66be4eec4fd16aebd34fe04.png"
                }
                img.alt = name

                const div_name = document.createElement("div")
                div_name.classList.add("game_name"); 
                div_name.innerHTML = name

                const div_score = document.createElement("div")
                div_score.classList.add("game_score")
                const spanBadge = document.createElement("span")
                spanBadge.classList.add("badge", "badge-pill", "mr-3")
                if (score === "5-Star") {
                    spanBadge.classList.add("badge-dark-green")
                }
                else if (score === "4-Star") {
                    spanBadge.classList.add("badge-light-green")
                }
                else if (score === "3-Star") {
                    spanBadge.classList.add("badge-yellow")
                }
                else if (score === "2-Star") {
                    spanBadge.classList.add("badge-orange") 
                }
                else if (score === "1-Star") {
                    spanBadge.classList.add("badge-danger")
                }
                spanBadge.textContent = score

                const div_directors = document.createElement("div")
                div_directors.classList.add("directors")
                if (directors.length > 0) {
                    div_directors.innerHTML = "Directors: " + directors; 
                }
                else {
                    div_directors.innerHTML = ""; 
                }

                const div_genre = document.createElement("div")
                div_genre.classList.add("genre")
                if (genre.length > 0) {
                    div_genre.innerHTML = "Genre: " + genreMap[genre]; 
                }
                else {
                    div_genre.innerHTML = ""; 
                }

                const div_rating = document.createElement("div")
                div_rating.classList.add("rating")
                if (rating.length > 0) {
                    div_rating.innerHTML = "Rating: " + ratingMap[rating]; 
                }
                else {
                    div_rating.innerHTML = ""; 
                }

                const div_summary = document.createElement("div")
                div_summary.classList.add("game_summary")
                if (summary.length > 0) {
                    div_summary.innerHTML = summary; 
                }
                else {
                    div_summary.innerHTML = "No thoughts :)"; 
                }

                const delete_button = document.createElement("button")
                delete_button.classList.add("delete-btn"); 
                delete_button.innerHTML = "Delete"

                div_card.appendChild(img)
                div_card.appendChild(div_name)
                div_score.appendChild(spanBadge)
                div_card.appendChild(div_score)
                div_card.appendChild(div_directors)
                div_card.appendChild(div_genre)
                div_card.appendChild(div_rating)
                div_card.appendChild(div_summary)
                div_card.appendChild(delete_button)

                document.querySelector("#game_list").appendChild(div_card)

                bindRemoveBtns()

                document.querySelector("#image-url").value = ''
                document.querySelector("#game_name").value = ''
                document.querySelector("#score").value = "5-Star"
                document.querySelector("#genre_id").value = ''
                document.querySelector("#rating_id").value = ''
                document.querySelector("#directors").value = ''
                document.querySelector("#game_summary").value = ''
            }

            return false
        }
    </script>
</body>

</html>