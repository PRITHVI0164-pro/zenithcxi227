<?php
date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_error','1');
ini_set('memory_limit','-1');
// Edit the $Host, $User $Password, $DBName and $TableName vars only! //
// exit();
include('../dbc.php');
// $TableName = "vicidial_list";
session_start();
// var_dump($_SESSION);

$PHP_AUTH_USER=$_SESSION['PHP_AUTH_USER'];

$ssdate = split("[-]",$_POST['sdate']);
$sdate1 = $ssdate[2]."-".$ssdate[1]."-".$ssdate[0];
$esdate = split("[-]",$_POST['edate']);
$edate1 = $esdate[2]."-".$esdate[1]."-".$esdate[0];
$sdate = $sdate1." ".$_POST['stime'];
$edate = $edate1." ".$_POST['etime'];
$campaign=$_POST['campaign'];


// Fetch User Group for validation purpose
$user_group_sql="SELECT user_group from vicidial_users where user='$PHP_AUTH_USER';";
// if ($DB) {echo "|$stmt|\n";}
$user_group_data=mysql_query($user_group_sql);
$user_group=mysql_fetch_row($user_group_data);
$LOGuser_group =			$user_group[0];

// Fetch Allowed Campaign for validation purpose
$allowed_campaign_sql_query="SELECT allowed_campaigns from vicidial_user_groups where user_group='$LOGuser_group';";
$allowed_campaign_sql_query="SELECT allowed_campaigns,allowed_reports,admin_viewable_groups,admin_viewable_call_times from vicidial_user_groups where user_group='$LOGuser_group';";
// if ($DB) {echo "|$allowed_campaign_sql_query|\n";}
$allowed_campaign_sql=mysql_query($allowed_campaign_sql_query);
$allowed_campaign_data=mysql_fetch_row($allowed_campaign_sql);
$LOGallowed_campaigns =			$allowed_campaign_data[0];

$page_data=array();

$agent_condition_arr=array();
$agent_condition_str='';

if(isset($campaign) and $campaign!='all_campaigns')
$agent_condition_arr[]="campaign_id='".$campaign."'";
$agent_condition_arr[]="event_time<='$edate'";
$agent_condition_arr[]="event_time>='$sdate'";
	
if(count($agent_condition_arr))
{
	$agent_condition_str.= "where ".implode(' and ',$agent_condition_arr);
}
	

	// SELECT All Users first to get agent wise details
	$agent_arr=array();
	$agent_sql_query="SELECT distinct(user) as user from vicidial_agent_log ".$agent_condition_str;
	$agent_sql=mysql_query($agent_sql_query);
	if(mysql_num_rows($agent_sql))
	{
		while($agent_data=mysql_fetch_array($agent_sql))
		{
			$agent_arr[]=$agent_data['user'];
		}
	}
	
if(count($agent_arr))
{
	foreach($agent_arr as $agent)
	{
		// Default Set;
		
		$call_count=0;
		$wait_sec=0;
		$talk_sec=0;
		$acw_dispo=0;
		$LB=0;
		$TB=0;
		$MD=0;
		$MTNG=0;
		$OTHRS=0;
		$PAUSE=0;
		$hold_time=0;
		
		
		$login_time_arr=array();
		$sel_login="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$agent' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGIN' and campaign_id='".$campaign."' order by `user_log_id` asc limit 1";
		// echo '<br>';
		if($campaign=='all_campaigns')
		$sel_login="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$agent' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGIN' order by `user_log_id` asc limit 1";
		$sel_login_query=mysql_query($sel_login)or die(mysql_error());
		while($login_row=mysql_fetch_array($sel_login_query))
		{
			$login=$login_row[0];
			$login_time_arr[]=$login_row[0];
		}
		// die();
		//echo $login;exit;
		//logout
		$sel_logout="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$agent' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGOUT' and campaign_id='".$campaign."' order by `user_log_id` desc limit 1";
		if($campaign=='all_campaigns')
		$sel_logout="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$agent' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGOUT' order by `user_log_id` desc limit 1";
		$sel_logout_query=mysql_query($sel_logout);
		$logout_row=mysql_fetch_array($sel_logout_query);
		$logout=$logout_row[0];

		//echo $logout;exit;

		$datetime1 = new DateTime($login);
		$datetime2 = new DateTime($logout);
		$interval = $datetime1->diff($datetime2);
		// echo $total_login_time = $interval->format('%h:%i:%s');
		$total_login_time = $interval->format('%h:%i:%s');
		
		
		// -------- Total Selected Span for Reporting, calculated to manipulate table headings as login time is not valid in multiple days -------- //
		$span_date_start=new DateTime($sdate);
		$span_date_end=new DateTime($edate);
		$span_interval = $span_date_end->getTimestamp() - $span_date_start->getTimestamp();
		// echo '<br>';
		// $span_interval = $span_date_start->diff($span_date_end);
		// echo $span_days = $span_interval->format('%s:');
		
		
		//Calls Count
$s="select count(*) as count from vicidial_log where user='$agent' and call_date<='$edate' and call_date>='$sdate' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$s="select count(*) as count from vicidial_log where user='$agent' and call_date<='$edate' and call_date>='$sdate'";

//echo "hii".$s;
$q=mysql_query($s);
$rs=mysql_fetch_array($q);
//$row5 = mysql_fetch_row($q);
$out_count=$rs[0];
//echo $out_count;
$sel_in="select count(*) as Calls from vicidial_closer_log where user='$agent' and call_date<='$edate' and call_date>='$sdate' and status!= 'DROP' and status!='TIMEOT' and campaign_id IN ($exp_ing) ";
if($campaign=='all_campaigns')
$sel_in="select count(*) as Calls from vicidial_closer_log where user='$agent' and call_date<='$edate' and call_date>='$sdate' and status!= 'DROP' and status!='TIMEOT' ";
//echo $sel_in; exit;
$query_in=mysql_query($sel_in);
$rs_in=mysql_fetch_array($query_in);
####$row6 = mysql_fetch_row($query_in);
$in_count=$rs_in[0];

//echo $in_count;
$call_count=$out_count+$in_count;
//echo $out_count; 

//Pause code time
##LB
$sel_lb="select sum( pause_sec) from vicidial_agent_log where sub_status='LB' and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_lb="select sum( pause_sec) from vicidial_agent_log where sub_status='LB' and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
$query_lb=mysql_query($sel_lb);
$row_lb=mysql_fetch_array($query_lb);
$LB=$row_lb[0];
##TB
$sel_tb="select sum(pause_sec) from vicidial_agent_log where sub_status='TB' and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_tb="select sum(pause_sec) from vicidial_agent_log where sub_status='TB' and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
	
$query_tb=mysql_query($sel_tb);
$row_tb=mysql_fetch_array($query_tb);
$TB=$row_tb[0];
##MD
$sel_md="select sum(pause_sec) from vicidial_agent_log where sub_status='MD' and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_md="select sum(pause_sec) from vicidial_agent_log where sub_status='MD' and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
$query_md=mysql_query($sel_md);
while($row_md=mysql_fetch_array($query_md))
$MD=$row_md[0];
##MTNG
$sel_mtng="select sum(pause_sec) from vicidial_agent_log where (sub_status='MTNG'or sub_status='M') and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
// echo '<br>';
if($campaign=='all_campaigns')
$sel_mtng="select sum(pause_sec) from vicidial_agent_log where (sub_status='MTNG'or sub_status='M') and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
$query_mtng=mysql_query($sel_mtng)or die(mysql_error());
if(mysql_num_rows($query_mtng))
{
	while($row_mtng=mysql_fetch_array($query_mtng))
	{
		// echo 'yes';
		// var_dump($row_mtng[0]);
		if($row_mtng[0]>0)
		$MTNG=$row_mtng[0];
		else
		$MTNG=0;
			
	}
}
else{
	$MTNG=0;
}
##OTHRS

$sel_othrs="select sum(pause_sec) from vicidial_agent_log where (sub_status='Others' or sub_status='OT' or sub_status='BIO') and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_othrs="select sum(pause_sec) from vicidial_agent_log where (sub_status='Others' or sub_status='OT' or sub_status='BIO') and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
$query_othrs=mysql_query($sel_othrs);
if(mysql_num_rows($query_othrs)){
	while($row_othrs=mysql_fetch_array($query_othrs))
	{
		if($row_othrs[0]>0)
		$OTHRS=$row_othrs[0];
		else
		$OTHRS=0;			
	}
}
else
{
	$OTHRS=0;
}

$sel_pause="select sum(pause_sec) from vicidial_agent_log where (sub_status is NULL) and event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_pause="select sum(pause_sec) from vicidial_agent_log where (sub_status is NULL) and event_time<='$edate' and event_time>='$sdate' and user ='$agent'";
$query_pause=mysql_query($sel_pause);
if(mysql_num_rows($query_pause)){
	while($row_pause=mysql_fetch_array($query_pause))
	{
		if($row_pause[0]>0)
		$PAUSE=$row_pause[0];
		else
		$PAUSE=0;			
	}
}
else
{
	$PAUSE=0;
}

//Hold time
$sel_hold="select sum(parked_sec) from park_log where user ='$agent' and parked_time<='$edate' and parked_time>='$sdate' and status='GRABBED'";
$query_hold=mysql_query($sel_hold);
if(mysql_num_rows($query_hold)){
	while($row_hold=mysql_fetch_array($query_hold))
	{
		if($row_hold[0]>0)
		$hold_time=$row_hold[0];
		else
		$hold_time=0;		
	}	
}
else
{
	$hold_time=0;
}



$sel_query="SELECT event_time as Date, user as users, sum(wait_sec) as total_wait_time, sum(talk_sec) as total_talk_time, sum(dispo_sec) as ACW, campaign_id from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate' and user ='$agent' and campaign_id='$campaign'";
		if($campaign=='all_campaigns')
        $sel_query="SELECT event_time as Date, user as users, sum(wait_sec) as total_wait_time, sum(talk_sec) as total_talk_time, sum(dispo_sec) as ACW, campaign_id from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate' and user ='$agent' ";
   // echo $sel_query;
     $row_query=mysql_query($sel_query);

$row2 = mysql_fetch_row($row_query);

$date_report=$row2[0];
$user_name=$row2[1];
$wait_sec=$row2[2];
$talk_sec=$row2[3];
$acw_dispo=$row2[4];
$vici_camp=$row2[5];


$user_name_query="select full_name from vicidial_users where user ='$agent'";
$user_name_sql=mysql_query($user_name_query);
if(mysql_num_rows($user_name_sql))
{
	$user_name_data=mysql_fetch_array($user_name_sql);
	$full_name=$user_name_data['full_name'];
}




		
		// var_dump($login_time_arr[0]);
		// Raw Data
		$login_time=$login_time_arr[0];
		$user_name=$agent;
		$full_name=$full_name;
		$call_count=$call_count;
		$wait_sec=$wait_sec;
		$talk_sec=$talk_sec;
		$acw_dispo=$acw_dispo;
		$LB=$LB;
		$TB=$TB;
		$MD=$MD;
		$MTNG=$MTNG;
		$OTHRS=$OTHRS;
		$PAUSE=$PAUSE;
		$hold_time=$hold_time;
		$total_login_time=$wait_sec+$talk_sec+$acw_dispo+$LB+$TB+$MD+$MTNG+$OTHRS+$PAUSE+$hold_time;
		$total_break_time=$LB+$TB+$PAUSE;
		$net_login_time=$total_login_time-$total_break_time;
		$vici_camp=$campaign;

		// Final Data
		$final_login_time=$login_time;
		$final_user_name=$user_name;
		$final_full_name=$full_name;
		$final_call_count=$call_count;
		$final_wait_sec=gmdate("H:i:s",$wait_sec);
		$final_talk_sec=gmdate("H:i:s",$talk_sec);
		$final_acw_dispo=gmdate("H:i:s",$acw_dispo);
		$final_LB=gmdate("H:i:s",$LB);
		$final_TB=gmdate("H:i:s",$TB);
		$final_MD=gmdate("H:i:s",$MD);
		$final_MTNG=gmdate("H:i:s",$MTNG);
		$final_OTHRS=gmdate("H:i:s",$OTHRS);
		$final_PAUSE=gmdate("H:i:s",$PAUSE);
		$final_hold_time=gmdate("H:i:s",$hold_time);
		$final_total_login_time=gmdate("H:i:s",($wait_sec+$talk_sec+$acw_dispo+$LB+$TB+$MD+$MTNG+$OTHRS+$PAUSE+$hold_time));
		$final_total_break_time=gmdate("H:i:s",$LB+$TB+$PAUSE);
		$final_net_login_time=gmdate("H:i:s",$total_login_time-$total_break_time);
		$final_vici_camp=$campaign;

		



		// EDIT by Abhishek Khare starts
		unset($temp_arr_data);
		$temp_arr_data['sdate']= $sdate;
		$temp_arr_data['edate']= $edate;
		$temp_arr_data['login_time']= $final_login_time;
		// $temp_arr_data['day_login_time']= $day_login_time;
		$temp_arr_data['user_name']= $final_user_name;
		$temp_arr_data['full_name']= $final_full_name;
		$temp_arr_data['call_count']= $final_call_count;
		$temp_arr_data['wait_sec']= $final_wait_sec;
		$temp_arr_data['talk_sec']= $final_talk_sec;
		$temp_arr_data['acw_dispo']= $final_acw_dispo;
		$temp_arr_data['LB']= $final_LB;
		$temp_arr_data['TB']= $final_TB;
		$temp_arr_data['MD']= $final_MD;
		$temp_arr_data['MTNG']= $final_MTNG;
		$temp_arr_data['OTHRS']= $final_OTHRS;
		$temp_arr_data['PAUSE']= $final_PAUSE;
		$temp_arr_data['hold_time']= $final_hold_time;
		$temp_arr_data['total_login']= $final_total_login_time;
		$temp_arr_data['total_break']= $final_total_break_time;
		$temp_arr_data['net_login']= $final_net_login_time;
		$temp_arr_data['vici']= $final_vici_camp;

		$page_data[]=$temp_arr_data;
		// EDIT by Abhishek Khare ends
	}
}






// if(isset($_POST['show_table']) and $_POST['show_table']=='yes' ){ // Turned off Direct Download
if(isset($_POST['submit']) ){
?>
<!Doctype html>
<html>
	<head>
		<meta charset="utf-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Agent_Report<?=$_POST['sdate'];?></title>
		
		<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.js"></script> 
		
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

		<!-- Optional theme -->
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

		<!-- Latest compiled and minified JavaScript -->
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

		<link rel="stylesheet" type="text/css" href="../DataTables/datatables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://fengyuanchen.github.io/datepicker/css/datepicker.css"/>		
		
		<script type="text/javascript" src="../DataTables/datatables.min.js"></script>
		<!-- DataTables -->
		<script type="text/javascript" src="../button/dataTables.buttons.min.js"></script>
		<script type="text/javascript" src="../button/buttons.flash.min.js"></script>
		<script type="text/javascript" src="../button/jszip.min.js"></script>
		<script type="text/javascript" src="../button/pdfmake.min.js"></script>
		<script type="text/javascript" src="../button/vfs_fonts.js"></script>
		<script type="text/javascript" src="../button/buttons.html5.min.js"></script>
		<script type="text/javascript" src="../button/buttons.print.min.js"></script>
		<script type="text/javascript" src="../button/buttons.colVis.min.js"></script>
		<script language="JavaScript" type="text/javascript" src="date-picker.js"></script>
		<script>
		//var $mytabledata=jQuery.noConflict();
		$(document).ready( function () {
		 $('.myTable').DataTable({
				"paging": false,
				dom: 'Bfrtip',
				"lengthMenu": [10, 25, 50, "All"],
				buttons: [
					 'colvis',
					 { extend: 'print',exportOptions: {columns: ':visible'}},
					 { extend: 'copy',exportOptions: {columns: ':visible'}},
					 { extend: 'excel',exportOptions: {columns: ':visible'}},
					 { extend: 'csv',exportOptions: {columns: ':visible'}},
					 { extend: 'pdf',exportOptions: {columns: ':visible'}}
					],
				
				 "order": [[ 0, "asc" ]]
				
			});
		});
		</script>
	</head>
	<body>
		<form action="" method="POST" name="frmSchedule">
			<b>Start Date (dd-mm-yyyy)&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['sdate'];?>" name="sdate">
			<?php echo '&nbsp;';
			$test = '<span id="calImg">';
			$test.= "<a href=\"javascript:show_calendar('sdate')\" ";
			$test.= 'title="Calendar">';
			$test.= "<img src='images/cal.gif'";
			$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
			echo $test;
		?>
			<b>End Date (dd-mm-yyyy)&nbsp; &nbsp;</b><input type="text" value="<?=@$_POST['edate'];?>" name="edate" name="frmSchedule">
			<?php echo '&nbsp;';
				$test = '<span id="calImg">';
				$test.= "<a href=\"javascript:show_calendar('edate')\" ";
				$test.= 'title="Calendar">';
				$test.= "<img src='images/cal.gif'";
				$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
				echo $test;
				?>
			<br/><br/>
			<b>Start Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['stime'];?>" name="stime">
			<b>End Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['etime'];?>" name="etime">
			<br/><br/>
			
			<b>Campaign:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><select id="campaign" name="campaign">
			<option value="">select your campaign</option>
			<option <?php if($_POST['campaign']=='all_campaigns'){echo 'selected';}?> value="all_campaigns">All</option>
			<?php
			@$temp_campaign=$_POST['campaign'];
			$SELECT="select campaign_id from vicidial_campaigns ";
			$export = mysql_query($SELECT);
			while ($row = mysql_fetch_array($export) )
			{ 
				$select='';
				if($row[0]==$temp_campaign)
					$select='selected';
				?>
			<option <?=$select;?> value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
			<?php } ?>
			</select>
			<label><input type="checkbox" checked name="show_table" value="yes" /> Show Data First</label>
			<br>
			<input type="submit" class="btn btn-primary" name="submit" value="EXPORT">
		</form>
		<br>								
		<br>								
		<table class="table-bordered table-stripped myTable">
			<thead>
				<tr>
					<?php  if($span_interval<=86400 and $sdate1==$edate1) { ?>
					<th scope="col">Login time</th>
					<?php } else { ?>
					<th scope="col">Date Start</th>
					<th scope="col">Date End</th>
					<?php } ?>
					<th scope="col">UserID</th>
					<th scope="col">User_Name</th>
					<th scope="col">Calls</th>
					<th scope="col">Total_Wait_Time</th>
					<th scope="col">Total_Talk_Time</th>
					<th scope="col">ACW</th>
					<th scope="col">LB</th>
					<th scope="col">TB</th>
					<th scope="col">MD</th>
					<th scope="col">MTNG</th>
					<th scope="col">OTHRS</th>
					<th scope="col">PAUSE</th>
					<th scope="col">Total_Hold</th>
					<th scope="col">Total_Worked_Time</th>
					<th scope="col">Total_Break_time</th>
					<th scope="col">Net_Login_Time</th>
					<th scope="col">Campaign_Name</th>
				</tr>
			</thead>
			<tbody>
			<?php
				// if(count($page_data)){
				if(0){
					foreach($page_data as $table_row){ ?>
				<tr>
					<td scope="col"><?=$table_row['date_report'];?></td>
					<td scope="col"><?=$table_row['user_name'];?></td>
					<td scope="col"><?=$table_row['full_name'];?></td>
					<td scope="col"><?=$table_row['call_count'];?></td>
					<td scope="col"><?=$table_row['wait_sec'];?></td>
					<td scope="col"><?=$table_row['talk_sec'];?></td>
					<td scope="col"><?=$table_row['acw_dispo'];?></td>
					<td scope="col"><?=$table_row['LB'];?></td>
					<td scope="col"><?=$table_row['TB'];?></td>
					<td scope="col"><?=$table_row['MD'];?></td>
					<td scope="col"><?=$table_row['MTNG'];?></td>
					<td scope="col"><?=$table_row['OTHRS'];?></td>
					<td scope="col"><?=$table_row['PAUSE'];?></td>
					<td scope="col"><?=$table_row['hold_time'];?></td>
					<td scope="col"><?=$table_row['total_login'];?></td>
					<td scope="col"><?=$table_row['total_break'];?></td>
					<td scope="col"><?=$table_row['net_login'];?></td>
					<td scope="col"><?=$table_row['vici'];?></td>
				</tr>
						<?php
					}
				}
				
				if(count($page_data)){
					foreach($page_data as $table_row){ ?>
				<tr>
					<?php  if($span_interval<=86400 and $sdate1==$edate1) { ?>
					<td scope="col"><?=$table_row['login_time'];?></td>
					<?php } else { ?>
					<td scope="col"><?=$table_row['sdate'];?></td>
					<td scope="col"><?=$table_row['edate'];?></td>
					<?php } ?>
					<td scope="col"><?=$table_row['user_name'];?></td>
					<td scope="col"><?=$table_row['full_name'];?></td>
					<td scope="col"><?=$table_row['call_count'];?></td>
					<td scope="col"><?=$table_row['wait_sec'];?></td>
					<td scope="col"><?=$table_row['talk_sec'];?></td>
					<td scope="col"><?=$table_row['acw_dispo'];?></td>
					<td scope="col"><?=$table_row['LB'];?></td>
					<td scope="col"><?=$table_row['TB'];?></td>
					<td scope="col"><?=$table_row['MD'];?></td>
					<td scope="col"><?=$table_row['MTNG'];?></td>
					<td scope="col"><?=$table_row['OTHRS'];?></td>
					<td scope="col"><?=$table_row['PAUSE'];?></td>
					<td scope="col"><?=$table_row['hold_time'];?></td>
					<td scope="col"><?=$table_row['total_login'];?></td>
					<td scope="col"><?=$table_row['total_break'];?></td>
					<td scope="col"><?=$table_row['net_login'];?></td>
					<td scope="col"><?=$table_row['vici'];?></td>
				</tr>
						<?php
					}
				}
				
			
			?>
			</tbody>
		</table>
	</body>
</html>
	<?php
}
// else if(isset($_POST['submit'])) // turned of direct download
else if(0)
{

	$csv_output .="Date"."\t"." UserID"."\t"."User_Name"."\t". "Calls"."\t". "Total_Wait_Time"."\t". "Total_Talk_Time"."\t". "ACW"."\t"."LB"."\t"."TB"."\t"."MD"."\t"."MTNG"."\t"."OTHRS"."\t"."PAUSE"."\t"."Total_Hold"."\t"."Total_Login_Time"."\t"."Total_Break_time\t"."Net_Login_Time"."\t"."Campaign_Name"."\t";
	$data = str_replace("\r","",$data);
		
	header("Content-Type: application/vnd.ms-excel");
	header("Content-Disposition: attachment; filename=Agent_Report".$_POST['sdate'].".xls");
	header("Pragma: no-cache");
	header("Expires: 0");
	print $csv_output."\n".$data;
	exit;


?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
        <title>Download MySQL Table Code</title>
</head>
<body>

</body>
</html>
<?php 

}
else
{
	
	?>
<!Doctype html>
<html>
	<head>
		<meta charset="utf-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Agent_Report<?=$_POST['sdate'];?></title>
		
		<script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.js"></script> 
		
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

		<!-- Optional theme -->
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

		<!-- Latest compiled and minified JavaScript -->
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

		<link rel="stylesheet" type="text/css" href="../DataTables/datatables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css"/>
		<link rel="stylesheet" type="text/css" href="https://fengyuanchen.github.io/datepicker/css/datepicker.css"/>		
		
		<script type="text/javascript" src="../DataTables/datatables.min.js"></script>
		<!-- DataTables -->
		<script type="text/javascript" src="../button/dataTables.buttons.min.js"></script>
		<script type="text/javascript" src="../button/buttons.flash.min.js"></script>
		<script type="text/javascript" src="../button/jszip.min.js"></script>
		<script type="text/javascript" src="../button/pdfmake.min.js"></script>
		<script type="text/javascript" src="../button/vfs_fonts.js"></script>
		<script type="text/javascript" src="../button/buttons.html5.min.js"></script>
		<script type="text/javascript" src="../button/buttons.print.min.js"></script>
		<script type="text/javascript" src="../button/buttons.colVis.min.js"></script>
		<script language="JavaScript" type="text/javascript" src="date-picker.js"></script>
		<script>
		//var $mytabledata=jQuery.noConflict();
		$(document).ready( function () {
		 $('.myTable').DataTable({
				"paging": false,
				dom: 'Bfrtip',
				"lengthMenu": [10, 25, 50, "All"],
				buttons: [
					 'colvis',
					 { extend: 'print',exportOptions: {columns: ':visible'}},
					 { extend: 'copy',exportOptions: {columns: ':visible'}},
					 { extend: 'excel',exportOptions: {columns: ':visible'}},
					 { extend: 'csv',exportOptions: {columns: ':visible'}},
					 { extend: 'pdf',exportOptions: {columns: ':visible'}}
					],
				
				 "order": [[ 0, "asc" ]]
				
			});
		});
		</script>
	</head>
	<body>
		<form action="" method="POST" name="frmSchedule">
			<b>Start Date (dd-mm-yyyy)&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['sdate'];?>" name="sdate">
			<?php echo '&nbsp;';
			$test = '<span id="calImg">';
			$test.= "<a href=\"javascript:show_calendar('sdate')\" ";
			$test.= 'title="Calendar">';
			$test.= "<img src='images/cal.gif'";
			$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
			echo $test;
		?>
			<b>End Date (dd-mm-yyyy)&nbsp; &nbsp;</b><input type="text" value="<?=@$_POST['edate'];?>" name="edate" name="frmSchedule">
			<?php echo '&nbsp;';
				$test = '<span id="calImg">';
				$test.= "<a href=\"javascript:show_calendar('edate')\" ";
				$test.= 'title="Calendar">';
				$test.= "<img src='images/cal.gif'";
				$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
				echo $test;
				?>
			<br/><br/>
			<b>Start Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['stime'];?>" name="stime">
			<b>End Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['etime'];?>" name="etime">
			<br/><br/>
			
			<b>Campaign:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><select id="campaign" name="campaign">
			<option value="">select your campaign</option>
			<option <?php if($_POST['campaign']=='all_campaigns'){echo 'selected';}?> value="all_campaigns">All</option>
			<?php
			@$temp_campaign=$_POST['campaign'];
			$SELECT="select campaign_id from vicidial_campaigns ";
			$export = mysql_query($SELECT);
			while ($row = mysql_fetch_array($export) )
			{ 
				$select='';
				if($row[0]==$temp_campaign)
					$select='selected';
				?>
			<option <?=$select;?> value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
			<?php } ?>
			</select>
			<label><input type="checkbox" checked name="show_table" value="yes" /> Show Data First</label>
			<br>
			<input type="submit" class="btn btn-primary" name="submit" value="EXPORT">
		</form>
		<br>
	</body>
</html>
	<?php
	
}	
?>