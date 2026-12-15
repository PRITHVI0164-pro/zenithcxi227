<?php 
include('./dbc.php');
error_reporting(E_ALL);
$msg='';
if(isset($_POST['login_me']))
{
	extract($_POST);
	
	if($username=='' or $password==''){
		$msg='<div class="alert alert-info">Please Enter Your Credentials</div>';
	}
	else
	{
		$login_sql=mysql_query("SELECT * FROM `vicidial_users` where user_level = '9' and user='$username' and pass='$password'")or die(mysql_error());
		if(mysql_num_rows($login_sql)){
			$login_data=mysql_fetch_array($login_sql);
			session_start();
			$_SESSION['admin_nim_id']=1;
			$_SESSION['PHP_AUTH_USER']=$username;
			$_SESSION['PHP_AUTH_PW']=$password;
			$_SERVER['PHP_AUTH_USER']=$username;
			$_SERVER['PHP_AUTH_PW']=$password;
			header('location:index.php');
			// echo 'ye';
		}
		else
		{
			$msg='<div class="alert alert-warning">Invalid Credentials</div>';
		}
	}
	
	
	
}
?>
<!Doctype html>
<html>
	<head>
		<title>Admin Login</title>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
		<style>
			:root {
			  --input-padding-x: 1.5rem;
			  --input-padding-y: .75rem;
			}

			body {
			  background: #007bff;
			  background: linear-gradient(to right, #0062E6, #33AEFF);
			}

			.card-signin {
			  border: 0;
			  border-radius: 1rem;
			  box-shadow: 0 0.5rem 1rem 0 rgba(0, 0, 0, 0.1);
			}

			.card-signin .card-title {
			  margin-bottom: 2rem;
			  font-weight: 300;
			  font-size: 1.5rem;
			}

			.card-signin .card-body {
			  padding: 2rem;
			}

			.form-signin {
			  width: 100%;
			}

			.form-signin .btn {
			  font-size: 80%;
			  border-radius: 5rem;
			  letter-spacing: .1rem;
			  font-weight: bold;
			  padding: 1rem;
			  transition: all 0.2s;
			}

			.form-label-group {
			  position: relative;
			  margin-bottom: 1rem;
			}

			.form-label-group input {
			  height: auto;
			  border-radius: 2rem;
			}

			.form-label-group>input,
			.form-label-group>label {
			  padding: var(--input-padding-y) var(--input-padding-x);
			}

			.form-label-group>label {
			  position: absolute;
			  top: 0;
			  left: 0;
			  display: block;
			  width: 100%;
			  margin-bottom: 0;
			  /* Override default `<label>` margin */
			  line-height: 1.5;
			  color: #495057;
			  border: 1px solid transparent;
			  border-radius: .25rem;
			  transition: all .1s ease-in-out;
			}

			.form-label-group input::-webkit-input-placeholder {
			  color: transparent;
			}

			.form-label-group input:-ms-input-placeholder {
			  color: transparent;
			}

			.form-label-group input::-ms-input-placeholder {
			  color: transparent;
			}

			.form-label-group input::-moz-placeholder {
			  color: transparent;
			}

			.form-label-group input::placeholder {
			  color: transparent;
			}

			.form-label-group input:not(:placeholder-shown) {
			  padding-top: calc(var(--input-padding-y) + var(--input-padding-y) * (2 / 3));
			  padding-bottom: calc(var(--input-padding-y) / 3);
			}

			.form-label-group input:not(:placeholder-shown)~label {
			  padding-top: calc(var(--input-padding-y) / 3);
			  padding-bottom: calc(var(--input-padding-y) / 3);
			  font-size: 12px;
			  color: #777;
			}

			.btn-google {
			  color: white;
			  background-color: #ea4335;
			}

			.btn-facebook {
			  color: white;
			  background-color: #3b5998;
			}
		</style>
	</head>
	<body>
		<div class="container">
			<div class="row">
			  <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
				<div class="card card-signin my-5">
				  <div class="card-body">
					<h5 class="card-title text-center">Sign In</h5>
					<form class="form-signin" action="login.php" method="post" >
						<?=$msg;?>
					  <div class="form-label-group">
						<input type="text" id="inputEmail" name="username" class="form-control" placeholder="Email address" required autofocus>
						<label for="inputEmail">Username</label>
					  </div>

					  <div class="form-label-group">
						<input type="password" id="inputPassword" name="password" class="form-control" placeholder="Password" required>
						<label for="inputPassword">Password</label>
					  </div>

					  <button class="btn btn-lg btn-primary btn-block text-uppercase" name="login_me" value="1" type="submit">Sign in</button>
					  
					</form>
					<p class="mt-3"><a href="../welcome.php" class="link-info">Back to main Page</a></p>
				  </div>
				</div>
			  </div>
			</div>
			<div class="row">
				<div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
				</div>
			</div>
		</div>
	</body>
</html>