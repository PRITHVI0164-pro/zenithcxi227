<?php
date_default_timezone_set('Asia/Kolkata');
// Edit the $Host, $User $Password, $DBName and $TableName vars only! //
include('../dbc.php');
$TableName = "vicidial_list";

$ssdate = split("[-]",$_POST['sdate']);
$sdate1 = $ssdate[2]."-".$ssdate[1]."-".$ssdate[0];
$esdate = split("[-]",$_POST['edate']);
$edate1 = $esdate[2]."-".$esdate[1]."-".$esdate[0];
$sdate = $sdate1." ".$_POST['stime'];
$edate = $edate1." ".$_POST['etime'];
$campaign=$_POST['campaign'];

// DO NOT EDIT BELOW HERE //


$select="SELECT distinct(user) as user from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate' AND campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$select="SELECT distinct(user) as user from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate'";

// Edit by Abhishek Khare starts
$page_data=array();
// Edit by Abhishek Khare ends


$export = mysql_query($select);
while($row=mysql_fetch_array($export)){
        $vici_user=$row[0];
        $sel_query="SELECT event_time as Date, user as users, sum(wait_sec) as total_wait_time, sum(talk_sec) as total_talk_time, sum(dispo_sec) as ACW, campaign_id from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='$campaign'";
		if($campaign=='all_campaigns')
        $sel_query="SELECT event_time as Date, user as users, sum(wait_sec) as total_wait_time, sum(talk_sec) as total_talk_time, sum(dispo_sec) as ACW, campaign_id from vicidial_agent_log where event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' ";
   // echo $sel_query;
     $row_query=mysql_query($sel_query);
//test ingroup start



$s="select closer_campaigns from vicidial_campaigns where campaign_id='".$campaign."' ";
//echo "ggggg".$s;exit;
$q=mysql_query($s);
$ing=mysql_fetch_array($q);
$ingroup_name1=$ing[0];
#echo "hiii".$ingroup_name1;exit;
$ingroup_name1 = rtrim($ingroup_name1,'-');
$exp_ing=explode(" ", $ingroup_name1);
//print_r($exp_ing);exit;
$exp_ing = array_filter($exp_ing);

foreach($exp_ing as $value){
    $all="'$value'";
    $array[]=$all;
}
$exp_ing=join(",",$array);

//echo "hiiiiiiiiiiiiiii".$exp_ing;	
//test ingroup end

if($exp_ing == ""){
$exp_ing ="''";
}
unset($full_name);
$user_name_query="select full_name from vicidial_users where user ='$vici_user'";
$user_name_sql=mysql_query($user_name_query);
if(mysql_num_rows($user_name_sql))
{
	$user_name_data=mysql_fetch_array($user_name_sql);
	$full_name=$user_name_data['full_name'];
}


//Calls Count
$s="select count(*) as count from vicidial_log where user='$vici_user' and call_date<='$edate' and call_date>='$sdate' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$s="select count(*) as count from vicidial_log where user='$vici_user' and call_date<='$edate' and call_date>='$sdate'";

//echo "hii".$s;
$q=mysql_query($s);
$rs=mysql_fetch_array($q);
//$row5 = mysql_fetch_row($q);
$out_count=$rs[0];
//echo $out_count;
$sel_in="select count(*) as Calls from vicidial_closer_log where user='$vici_user' and call_date<='$edate' and call_date>='$sdate' and status!= 'DROP' and status!='TIMEOT' and campaign_id IN ($exp_ing) ";
if($campaign=='all_campaigns')
$sel_in="select count(*) as Calls from vicidial_closer_log where user='$vici_user' and call_date<='$edate' and call_date>='$sdate' and status!= 'DROP' and status!='TIMEOT' ";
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
$sel_lb="select sum( pause_sec) from vicidial_agent_log where sub_status='LB' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_lb="select sum( pause_sec) from vicidial_agent_log where sub_status='LB' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user'";
$query_lb=mysql_query($sel_lb);
$row_lb=mysql_fetch_array($query_lb);
$LB=$row_lb[0];
##TB
$sel_tb="select sum(pause_sec) from vicidial_agent_log where sub_status='TB' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_tb="select sum(pause_sec) from vicidial_agent_log where sub_status='TB' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user'";
	
$query_tb=mysql_query($sel_tb);
$row_tb=mysql_fetch_array($query_tb);
$TB=$row_tb[0];
##MD
$sel_md="select sum(pause_sec) from vicidial_agent_log where sub_status='MD' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_md="select sum(pause_sec) from vicidial_agent_log where sub_status='MD' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user'";
$query_md=mysql_query($sel_md);
$row_md=mysql_fetch_array($query_md);
$MD=$row_md[0];
##MTNG
$sel_mtng="select sum(pause_sec) from vicidial_agent_log where (sub_status='MTNG'or sub_status='M') and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_mtng="select sum(pause_sec) from vicidial_agent_log where (sub_status='MTNG'or sub_status='M') and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user'";
$query_mtng=mysql_query($sel_mtng);
$row_mtng=mysql_fetch_array($query_mtng);
$MTNG=$row_mtng[0];
##OTHRS
$sel_othrs="select sum(pause_sec) from vicidial_agent_log where sub_status='Others' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user' and campaign_id='".$campaign."'";
if($campaign=='all_campaigns')
$sel_othrs="select sum(pause_sec) from vicidial_agent_log where sub_status='Others' and event_time<='$edate' and event_time>='$sdate' and user ='$vici_user'";
$query_othrs=mysql_query($sel_othrs);
$row_othrs=mysql_fetch_array($query_othrs);
$OTHRS=$row_othrs[0];

//Hold time
$sel_hold="select sum(parked_sec) from park_log where user ='$vici_user' and parked_time<='$edate' and parked_time>='$sdate' and status='GRABBED'";
$query_hold=mysql_query($sel_hold);
$row_hold=mysql_fetch_array($query_hold);
$hold_time=$row_hold[0];

//echo $out_count;exit;

$row2 = mysql_fetch_row($row_query);

$date_report=$row2[0];



$user_name=$row2[1];
$wait_sec=$row2[2];
$talk_sec=$row2[3];
$acw_dispo=$row2[4];
$vici_camp=$row2[5];
//Total Loginn Time
##TT+ACW+MD+WAIT+Meeting+Hold Time
$total_login_time1= ($talk_sec+$acw_dispo+$MD+$wait_sec+$MTNG+$hold_time);

################################################# now hidden $total_login_time=gmdate("H:i:s", $total_login_time1);

//tttttttttttttttttttttttesttttttttttttttttttttt//
//login
$sel_login="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$vici_user' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGIN' and campaign_id='".$campaign."' order by `user_log_id` asc limit 1";
if($campaign=='all_campaigns')
$sel_login="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$vici_user' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGIN' order by `user_log_id` asc limit 1";
$sel_login_query=mysql_query($sel_login);
$login_row=mysql_fetch_array($sel_login_query);
$login=$login_row[0];
//echo $login;exit;
//logout
$sel_logout="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$vici_user' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGOUT' and campaign_id='".$campaign."' order by `user_log_id` desc limit 1";
if($campaign=='all_campaigns')
$sel_logout="SELECT `event_date` FROM `vicidial_user_log` WHERE `user`='$vici_user' and `event_date`<='$edate' and `event_date`>='$sdate' and `event` ='LOGOUT' order by `user_log_id` desc limit 1";
$sel_logout_query=mysql_query($sel_logout);
$logout_row=mysql_fetch_array($sel_logout_query);
$logout=$logout_row[0];

//echo $logout;exit;

$datetime1 = new DateTime($login);
$datetime2 = new DateTime($logout);
$interval = $datetime1->diff($datetime2);
$total_login_time = $interval->format('%h:%i:%s');

//tttttttttttttttttttttttesttttttttttttttttttttt endddddddddddd//



//Total Break Time
##LB+TB+OthersB+MTNG
$total_break_time1=$LB+$TB+$OTHRS+$MTNG;

$total_break_time=gmdate("H:i:s", $total_break_time1);
//Net Login Time
##Total Login Time -Total Break Time

//	echo $user_name.' '.$total_login_time.'<br>';

$time1 = new DateTime($total_login_time);
$time2 = new DateTime($total_break_time);
$interval1 = $time1->diff($time2);
$net_login_time=$interval1->format('%h:%i:%s');



##############$net_login_time=$total_login_time1-$total_break_time1;
##############$net_login_time=gmdate("H:i:s", $net_login_time);
// $x_total=strtotime($wait_sec)+strtotime($talk_sec)+strtotime($acw_dispo)+strtotime($LB)+strtotime($TB)+strtotime($MD)+strtotime($MTNG)+strtotime($OTHRS)+strtotime($hold_time);
// echo $x_total=$wait_sec+$talk_sec+$acw_dispo+$LB+$TB+$MD+$MTNG+$OTHRS+$hold_time.'<br>';
$x_total=$wait_sec+$talk_sec+$acw_dispo+$LB+$TB+$MD+$MTNG+$OTHRS+$hold_time;

// echo $logout.'<br>';
// echo $y_total_min=$interval[];
// var_dump($total_login_time);
 $x_total_min=gmdate("H:i:s",$x_total);
 // $y_total_min=gmdate("H:i:s",$logout-$login);


$x_time1= new DateTime($total_login_time);
$x_time2= new DateTime($x_total_min);
$x_interval= $x_time1->diff($x_time2);
$x_OT=$x_interval->format('%h:%i:%s');

// echo $total_login_time.'-'.$x_total_min.'<br>';
// echo $x_OT.'<br>';


$wait_sec=gmdate("H:i:s", $wait_sec);
$talk_sec=gmdate("H:i:s", $talk_sec);
$acw_dispo=gmdate("H:i:s", $acw_dispo);
$LB=gmdate("H:i:s", $LB);
$TB=gmdate("H:i:s", $TB);
$MD=gmdate("H:i:s", $MD);
$MTNG=gmdate("H:i:s", $MTNG);
$OTHRS=gmdate("H:i:s", $OTHRS);
$hold_time=gmdate("H:i:s", $hold_time);


// $OTHRS redefined due to difference in total time.
$OTHRS=$x_OT;

// echo $acw_dispo.'<br>';

	// echo strtotime($total_login_time)-$x_total.'<br>';
	// echo date('h:i:s',strtotime($x_total)).'<br>';


if($total_login_time>($x_total)){
}

$data .= $date_report."\t";
$data .= $user_name."\t";
$data .= $full_name."\t";
$data .= $call_count."\t";
$data .= $wait_sec."\t";
$data .= $talk_sec."\t";
$data .= $acw_dispo."\t";
$data .= $LB."\t";
$data .= $TB."\t";
$data .= $MD."\t";
$data .= $MTNG."\t";
$data .= $OTHRS."\t";
$data .= $hold_time."\t";
$data .= $total_login_time."\t";
$data .= $total_break_time."\t";
$data .= $net_login_time."\t";
$data .= $vici_camp."\n";


// EDIT by Abhishek Khare starts
unset($temp_arr_data);
$temp_arr_data['date_report']= $date_report;
$temp_arr_data['user_name']= $user_name;
$temp_arr_data['full_name']= $full_name;
$temp_arr_data['call_count']= $call_count;
$temp_arr_data['wait_sec']= $wait_sec;
$temp_arr_data['talk_sec']= $talk_sec;
$temp_arr_data['acw_dispo']= $acw_dispo;
$temp_arr_data['LB']= $LB;
$temp_arr_data['TB']= $TB;
$temp_arr_data['MD']= $MD;
$temp_arr_data['MTNG']= $MTNG;
$temp_arr_data['OTHRS']= $OTHRS;
$temp_arr_data['hold_time']= $hold_time;
$temp_arr_data['total_login']= $total_login_time;
$temp_arr_data['total_break']= $total_break_time;
$temp_arr_data['net_login']= $net_login_time;
$temp_arr_data['vici']= $vici_camp;

$page_data[]=$temp_arr_data;
// EDIT by Abhishek Khare ends


//print_r($row2);exit;
        /*$line = '';
        foreach($row2 as $value) {
                if ((!isset($value)) OR ($value == "")) {

                        $value = "NULL\t";
                }

                else {

                        $value = str_replace('"', '""', $value);
                        $value = '"' . $value . '"' . "\t";
                }

                $line .= $value;
        }
        $data .= trim($line)."\n";*/
//}
}

/*$fields = mysql_num_fields($row_query);
for ($i = 0; $i < $fields; $i++) {
        $csv_output .= mysql_field_name($row_query, $i) . "\t";
}*/



if(isset($_POST['show_table']) and $_POST['show_table']=='yes'){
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
		<form action="mysql-php-xls.php" method="POST" name="frmSchedule">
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
					<th scope="col">Date</th>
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
					<th scope="col">Total_Hold</th>
					<th scope="col">Total_Login_Time</th>
					<th scope="col">Total_Break_time</th>
					<th scope="col">Net_Login_Time</th>
					<th scope="col">Campaign_Name</th>
				</tr>
			</thead>
			<tbody>
			<?php 
				if(count($page_data)){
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
else
{

	$csv_output .="Date"."\t"." UserID"."\t"."User_Name"."\t". "Calls"."\t". "Total_Wait_Time"."\t". "Total_Talk_Time"."\t". "ACW"."\t"."LB"."\t"."TB"."\t"."MD"."\t"."MTNG"."\t"."OTHRS"."\t"."Total_Hold"."\t"."Total_Login_Time"."\t"."Total_Break_time\t"."Net_Login_Time"."\t"."Campaign_Name"."\t";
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
?>