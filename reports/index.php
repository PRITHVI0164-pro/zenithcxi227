<?php 
session_start(); if(!isset($_SESSION['admin_nim_id'])){ header('location:login.php');}?>
<html>
<body>
	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>CLOUD POINT Reports</title>
<style type="text/css">
<!--
#Layer1 {
	position:absolute;
	width:200px;
	height:115px;
	z-index:1;
}
#Layer2 {
	position:absolute;
	width:286px;
	height:92px;
	z-index:2;
	left: 538px;
	top: 65px;
}
#Layer3 {
        position:absolute;
        width:496px;
        height:27px;
        z-index:4;
        left: 135px;
        top: 323px;
}
#Layer4 {
        position:absolute;
        width:496px;
        height:27px;
        z-index:5;
        left: 135px;
        top: 323px;
}
.style1 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 16px;
	font-weight: bold;
}
a:link {
	color: #E262FC;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #E262FC;
}
a:hover {
	text-decoration: none;
	color: #000000;
}
a:active {
	text-decoration: none;
	color: #E29430;
}
.style2 {font-family: Arial, Helvetica, sans-serif}
-->
</style>
</head>
<div id="Layer1"><img src="img/nimbus-logo.png" style="max-width:500px; max-height:500px;" longdesc="http://nimbusbpo.com/" /></div>
  
<div class="style1" id="Layer2">  
	<!--<p><a href="vicidial_ast/admin.php">Admin Page</a></p> -->
	<p><a href="dispos_closer/">Inbound Reports</a></p>
	<p><a href="export_list/">Export List</a></p>
	<p><a href="disposition/">Outbound Reports</a></p>
	<p><a href="dispositionlist/">Disposition List</a></p>
	<p><a href="nimbus_report/">Agent Performance Report</a></p>
	<p><a href="vlogger/">Voicelogger</a></p>
	<p><a href="vlogger2/">Voicelogger2</a></p>
	<h3>Real Time Reporting</h3>
	<p> - <a href="realtimemain/">Real Time Main Reporting</a></p>
	<p><a href="logout.php">Logout</a></p>
    </div>
<div class="style2" id="Layer3">Brought to you by <a href="#">Cloud Point. </a></div>

</body>
</html>



