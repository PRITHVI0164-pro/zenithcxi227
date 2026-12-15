<?php 
//include('reports/dbc.php');
require_once("dbconnect_mysqli.php");
include_once('functions.php');

	$stmt="SELECT server_ip FROM servers ;";
	$rslt=mysqli_query($link,$stmt);
	if ($rslt > 0)
	{
		$row=mysqli_fetch_array($rslt);
		$server_ip   = $row[0];
	}
	if (isset($_GET["DB"]))						    {$DB=$_GET["DB"];}
        elseif (isset($_POST["DB"]))            {$DB=$_POST["DB"];}
if (isset($_GET["JS_browser_width"]))				{$JS_browser_width=$_GET["JS_browser_width"];}
        elseif (isset($_POST["JS_browser_width"]))  {$JS_browser_width=$_POST["JS_browser_width"];}
if (isset($_GET["JS_browser_height"]))				{$JS_browser_height=$_GET["JS_browser_height"];}
        elseif (isset($_POST["JS_browser_height"])) {$JS_browser_height=$_POST["JS_browser_height"];}
if (isset($_GET["phone_login"]))                {$phone_login=$_GET["phone_login"];}
        elseif (isset($_POST["phone_login"]))   {$phone_login=$_POST["phone_login"];}
if (isset($_GET["phone_pass"]))					{$phone_pass=$_GET["phone_pass"];}
        elseif (isset($_POST["phone_pass"]))    {$phone_pass=$_POST["phone_pass"];}
if (isset($_GET["VD_login"]))					{$VD_login=$_GET["VD_login"];}
        elseif (isset($_POST["VD_login"]))      {$VD_login=$_POST["VD_login"];}
if (isset($_GET["VD_pass"]))					{$VD_pass=$_GET["VD_pass"];}
        elseif (isset($_POST["VD_pass"]))       {$VD_pass=$_POST["VD_pass"];}
if (isset($_GET["VD_campaign"]))                {$VD_campaign=$_GET["VD_campaign"];}
        elseif (isset($_POST["VD_campaign"]))   {$VD_campaign=$_POST["VD_campaign"];}
if (isset($_GET["VD_language"]))                {$VD_language=$_GET["VD_language"];}
        elseif (isset($_POST["VD_language"]))   {$VD_language=$_POST["VD_language"];}
if (isset($_GET["relogin"]))					{$relogin=$_GET["relogin"];}
        elseif (isset($_POST["relogin"]))       {$relogin=$_POST["relogin"];}
        if (isset($_GET["relogin"]))					{$relogin=$_GET["relogin"];}
        elseif (isset($_POST["relogin"]))       {$relogin=$_POST["relogin"];}

 error_reporting(E_ALL);
//echo 'hello <br>';
//echo user_authorization('6666','RanNim105','QC',1,0);

if(isset($_GET['msg']))
{
   $error_msg='<div class="alert alert-danger">'.$_GET['msg'].'</div>';	
}

// if(isset($_POST['admin_login']))
// {
// 	extract($_POST);
// 	 $fn = fopen("../authentication.txt","r");
//      $auth = fgets($fn);
// 	 $authdate = base64_decode($auth);
	
// 	if($username=='' or $password==''){
// 		$msg='<div class="alert alert-info">Please Enter Your Credentials</div>';
// 	}
//     elseif ($authdate <= date('Y-m-d'))
// 	{
// 		$alert='<div class="alert alert-info">Sorry ,Your licence has been expired, Please contact to Nimbus IT Solutions.s</div>';
// 		// echo '<script>alert("Sorry ,Your licence has been expired, Please contact to Nimbus IT Solutions. ");</script>';
// 		// die();
// 	}

// 	else
// 	{
// 		// echo "SELECT * FROM `vicidial_users` where user_level = '9' and user='$username' and password='$password'";
// 	$login_sql=mysqli_query($link,"SELECT * FROM `vicidial_users` where user_level = '9' and user='$username' and pass='$password'")or die(mysqli_error($link));
	 
// 		if(mysqli_num_rows($login_sql)){
// 	// echo 'yes';
// 	// die();
	
// 			$login_data=mysqli_fetch_array($login_sql);
// 			session_start();
// 			$_SESSION['admin_nim_id']=1;
// 			$_SESSION['PHP_AUTH_USER']=$username;
// 			$_SESSION['PHP_AUTH_PW']=$password;
// 			$_SERVER['PHP_AUTH_USER']=$username;
// 			$_SERVER['PHP_AUTH_PW']=$password;
// 			header('location:admin.php');
// 			// echo 'ye';
// 		}
// 		else
// 		{
// 			$msg='<div class="label label-warning">Invalid Credentials</div>';
// 		}
// 	}
// }


//--------------------> User Login---------------------------//


?>
<!DOCTYPE html>
<html lang="en" >
  <meta charset="UTF-8">
  <title>Nimbus IT Solutions- Call Center Package </title>
  <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
  <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

<!-- Optional theme -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.2.0/css/font-awesome.min.css'><link rel="stylesheet" href="dist/style.css">
<style>
input,select{
	font-size: 16px;
	color:black;
	
}

#first-camp{
	color: black;
    opacity: 0.8 !important;
}

.switcher li a{
	font-size: 22px;
    font-weight: 500;
    text-align: center;
    color: #5f7d95;
    height: 64px;
}
</style>
</head>
<body onresize="browser_dimensions();" onload="browser_dimensions();">
<!-- partial:index.partial.html -->
     
<div class="user-modal">
 <div class="logo" style="text-align: center;padding-top: 17px;">
        <img src="dist/nimbus-dial.png" style="height:120px; width:250px; object-fit:contain;">
      </div>
		<div class="user-modal-container">
			<ul class="switcher">
				<li><a class="agent" href="#0">Agent</a></li>
	            <li><a class="administrator" href="#0">Administrator</a></li>
			</ul>
			
			<div id="login">
				<form id="vicidial_form" name="vicidial_form" class="form" action="../nimbusdial/vicidial.php" method="POST">
					<div style="margin-bottom:15px;" class="row">
						
						<div class="col-md-12">
							<p class="fieldset">
								 <label class="image-replace email" for="signin-email">User Login</label>
								<input tabindex="3" class="full-width has-padding has-border" name="VD_login" id="agent_id" type="text" autocomplete="off" placeholder="User Login" value="<?php echo $VD_login; ?>">
							</p>
						</div>
					</div>
					<div style="margin-bottom:15px;" class="row">
						
						<div class="col-md-12">
						<p class="fieldset">
							<label class="image-replace password" for="signin-password">User Password</label>
							<input tabindex="4" class="full-width has-padding has-border" name="VD_pass" id="agent_pass" type="password" placeholder="User Password" value="<?php echo $VD_pass; ?>">
							
							<!--<a href="#0" class="hide-password">Show</a>-->
							<span class="error-message">Wrong password! Try again.</span>
							
						</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
					<p class="fieldset">
						<span id="camplistdiv">
						    <select name="VD_campaign" id="VD_campaign" class="form-control full-width has-padding has-border" onfocus="login_allowable_campaigns();" >		
								<?php
								if($relogin=='YES'){
									echo "<option value=\"$VD_campaign\" selected=\"selected\">$VD_campaign</option>\n";
								}
								?>
								<option value="" >Campaigns</option>
							</select>
						</span>
					</p>
					</div>
					</div>
					<p><?=$error_msg;?></p>
					<input type="hidden" name="phone_login" value="" id="phone_login" value="<?php echo $phone_login; ?>">	
					<input type="hidden" name="phone_pass" value="" id="phone_pass" value="<?php echo $phone_pass; ?>">	
					<input type="hidden" name="JS_browser_height" id="JS_browser_height" value="" >
					<input type="hidden" name="JS_browser_width" id="JS_browser_width" value="" >
					<p class="fieldset">
						
						<button class="full-width btn btn-success" type="button" class="login_btn"  id="screen_login_btn">Login</button>
					</p>
				</form>
				
			</div>
               
			<div id="signup" style="text-align: center;padding: 15px;">
				
				<a href="admin.php" class="full-width btn btn-success" type="button" >Admin Login</a>
				<a href="reports/" class="full-width btn btn-warning" type="button" >Reports Login</a>

			</div>
			
			<a href="#0" class="close-form">Close</a>
		</div>
	</div>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	
	<script>
		$(document).ready(function(){
		  $("#VD_pass").change(function(){
			var phone_login=document.getElementById("phone_login").value;
			var phone_pass=document.getElementById("phone_pass").value;
			var VD_login=document.getElementById("VD_login").value;
			var VD_pass=document.getElementById("VD_pass").value;
			
			//alert(VD_pass);
			$.ajax({
						type:'POST',
						url:'userdata.php',
						data: {
						   p_login:phone_login,
						   p_pass:phone_pass,
						   V_login:VD_login,
						   V_pass:VD_pass,
						  },
						success:function(html){
                          //alert(html);
							$('#VD_campaign').html(html);
							
						}
					}); 
			
			
		  });
		});
	</script>
<!-- partial -->
  <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
  <script  src="dist/script.js"></script>
  <script type="text/javascript">
		
	function browser_dimensions(){
		var BrowseWidth = 0;
		var BrowseHeight = 0;

		//alert();
		<?php 
			if (preg_match('/MSIE/',$browser)) 
				{
				echo "	if (document.documentElement && document.documentElement.clientHeight)\n";
				echo "			{BrowseWidth = document.documentElement.clientWidth;}\n";
				echo "		else if (document.body)\n";
				echo "			{BrowseWidth = document.body.clientWidth;}\n";
				echo "		if (document.documentElement && document.documentElement.clientHeight)\n";
				echo "			{BrowseHeight = document.documentElement.clientHeight;}\n";
				echo "		else if (document.body)\n";
				echo "			{BrowseHeight = document.body.clientHeight;}\n";
				}
			else 
				{
				echo "BrowseWidth = window.innerWidth;\n";
				echo "		BrowseHeight = window.innerHeight;\n";
				}
		?>

		document.vicidial_form.JS_browser_width.value = BrowseWidth;
		document.vicidial_form.JS_browser_height.value = BrowseHeight;
	}

  	$("#screen_login_btn").on("click",function(){
		check_webphone();
		var VD_login = $("#agent_id").val();
		var VD_pass = $("#agent_pass").val();
		var phone_login = $("#phone_login").val();
		var phone_pass = $("#phone_pass").val();
		var VD_campaign = $("#VD_campaign").val();
		
		if(phone_login=="" || phone_pass==""){
			alert("Register Webphone");
		}else if(VD_login=="" || VD_pass=="" || VD_campaign==""){
			alert("Wrong Credentials");
		}else if(phone_login!="" && phone_pass!="" && VD_login!="" && VD_pass!="" && VD_campaign!=""){
			document.forms['vicidial_form'].submit();
		}
	})

  	function check_webphone() {
		var xmlhttp = new XMLHttpRequest();
		 xmlhttp.open("POST","../agc/webphone_hook.php",false);
		 xmlhttp.send(null); 
		 var values = xmlhttp.responseText;
		 //alert(values);
		 //console.log(values);
		 var obj = JSON.parse(values);
		 var webphone_status = obj.status;
		 if(webphone_status=="ok"){
		 	$("#phone_login").val(obj.phone_login);
		 	$("#phone_pass").val(obj.phone_pass);
		 }else{
		 	$("#phone_login").val(obj.phone_login);
		 	$("#phone_pass").val(obj.phone_pass);
		 }
	}

	function login_allowable_campaigns() 
	{	
		var agent_id = $("#agent_id").val();
		var agent_pass = $("#agent_pass").val();
		//var exdata  = '<div class="input-group form-group"><div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-list"></i></span></div>';
		$.ajax({
		    url: "../agc/vdc_db_query.php",
		    data:"ACTION=LogiNCamPaigns&user="+agent_id+"&pass="+agent_pass+"&format=html",
		    success: function (data) {
		    	//$("#campaign_list_span").html('');

		    	$('#camplistdiv').html(data);
		    	//console.log(data);
		    }
		});
	}
  </script>
</body>
</html>