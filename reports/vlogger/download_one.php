<?php 
session_start(); if(!isset($_SESSION['admin_nim_id'])){ header('location:../login.php');}
include('../dbc.php'); 
if(isset($_GET['rec_id'])){
	$rec_id=$_GET['rec_id'];
	$user_call_sql=mysql_query("SELECT filename,location FROM recording_log where recording_id='$rec_id'");
	if(mysql_num_rows($user_call_sql)){ 
		//echo mysql_num_rows($user_call_sql); 
		while($user_call_sql_data=mysql_fetch_array($user_call_sql)){
			$location=$user_call_sql_data['location'];
			$filename=$user_call_sql_data['filename'];
			$tmp_arr=explode('.',$location);
			$ext_name=$tmp_arr[count($tmp_arr)-1];
			$file_name = $filename.'.'.$ext_name;
			$file_url = $location;
			header('Content-Type: application/octet-stream');
			header("Content-Transfer-Encoding: Binary"); 
			header("Content-disposition: attachment; filename=\"".$file_name."\""); 
			readfile($file_url);
			exit;
		}
	}
}