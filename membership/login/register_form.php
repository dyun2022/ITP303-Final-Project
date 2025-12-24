<!DOCTYPE html> 
<html>
    <head>
        <title>Danah Yun | Final Project Registration Page</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="../game-db/shared_m1.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <link href="lib/font/css/open-iconic-bootstrap.min.css" rel="stylesheet">
    </head>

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

    <body>
        <div class="container">
            <div class="row">
                <h1 class="col-12 mt-4 mb-4">LVL&infin;NITY REGISTRATION</h2>
            </div>
        </div>

        <div class="container">
            <form action="register_confirmation.php" method="POST">

                <!-- USERNAME -->
                <div class="form-group row">
                    <label for="username-id" class="col-sm-3 col-form-label text-sm-right">USERNAME: </label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="username-id" name="username">
                        <small id="username-error" class="invalid-feedback">ERROR: USERNAME IS REQUIRED.</small>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="form-group row">
                    <label for="password-id" class="col-sm-3 col-form-label text-sm-right">PASSWORD: </label>
                    <div class="col-sm-9">
                        <input type="password" class="form-control" id="password-id" name="password">
                        <small id="password-error" class="invalid-feedback">ERROR: PASSWORD IS REQUIRED.</small>
                    </div>
                </div> <!-- .form-group -->

                <div class="form-group row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-9 mt-3">
                        <button type="submit" class="btn btn-primary">REGISTER</button>
                        <a href="../game-db/assignment_m1.php" role="button" class="btn btn-light">CANCEL</a>
                    </div>
                </div> <!-- .form-group -->

                <div class="row">
                    <div class="col-sm-9 ml-sm-auto">
                        <a class="reroute" href="login.php">Exit Registration. Enter Login.</a>
                    </div>
                </div> <!-- .row -->
            </form>
        </div>

        <script>
		    document.querySelector('form').onsubmit = function(){
			    if ( document.querySelector('#username-id').value.trim().length == 0 ) {
				    document.querySelector('#username-id').classList.add('is-invalid');
			    }   
                else {
				    document.querySelector('#username-id').classList.remove('is-invalid');
			    }

			    if ( document.querySelector('#password-id').value.trim().length == 0 ) {
				    document.querySelector('#password-id').classList.add('is-invalid');
			    } 
                else {
				    document.querySelector('#password-id').classList.remove('is-invalid');
			    }

			    return ( !document.querySelectorAll('.is-invalid').length > 0 );
		    }
	    </script>
    </body>
</html>