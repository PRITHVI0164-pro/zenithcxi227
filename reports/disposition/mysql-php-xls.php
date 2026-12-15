<?php
// Edit the $Host, $User $Password, $DBName and $TableName vars only! //
include('../dbc.php');
//$TableName = "vicidial_list";

$ssdate = split("[-]",$_POST['sdate']);
$sdate1 = $ssdate[2]."-".$ssdate[1]."-".$ssdate[0]; 
$esdate = split("[-]",$_POST['edate']);
$edate1 = $esdate[2]."-".$esdate[1]."-".$esdate[0]; 
$sdate = $sdate1." ".$_POST['stime'];
$edate = $edate1." ".$_POST['etime'];

// DO NOT EDIT BELOW HERE //

$page_field_arr=array();
$page_data_arr=array();


//$select = "SELECT `list_id`, `campaign_id`, `call_date`, `length_in_sec`, `status`, `phone_code`, `phone_number`, `user`, `comments` FROM `".$TableName."` WHERE `call_date` >= '2008-09-21 00:00:00' AND `call_date` <= '2008-09-22 23:59:00'";
//$select = "SELECT `list_id`, `campaign_id`, `call_date`, `length_in_sec`, `status`, `phone_code`, `phone_number`, `user`, `comments` FROM `".$TableName."` WHERE `call_date` >= '".$sdate."' AND `call_date` <= '".$edate."'";
//$select = "SELECT `modify_date`, `status`, `user`, `list_id`, `phone_code`, `phone_number`, `title`, `first_name`, `middle_initial`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `country_code`, `gender`, `date_of_birth`, `alt_phone`, `email`, `security_phrase`, `comments` FROM `".$TableName."` where `modify_date` >= '".$sdate."' and `modify_date` <= '".$edate."'";
$select = "SELECT `call_date`, vicidial_log.status, vicidial_list.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `title`, `first_name`, `middle_initial`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `country_code`, `gender`, `date_of_birth`, `alt_phone`, `email`, `security_phrase`, vicidial_list.comments, processed FROM vicidial_list, vicidial_log where vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number and vicidial_log.lead_id = vicidial_list.lead_id";
$export = mysql_query($select); 
$fields = mysql_num_fields($export); 

for ($i = 0; $i < $fields; $i++) {
	$csv_output .= mysql_field_name($export, $i) . "\t";
	$page_field_arr[]=mysql_field_name($export, $i);
}

while($row = mysql_fetch_row($export)) {
	$line = '';
	$i=0;
	unset($temp_data_arr);
	foreach($row as $value) {
		if ((!isset($value)) OR ($value == "")) {

			$value = "NULL\t";
			$temp_data_arr[$page_field_arr[$i]]='NULL';			
		} 

		else {

			$value = str_replace('"', '""', $value);
			$temp_data_arr[$page_field_arr[$i]]=$value;
			$value = '"' . $value . '"' . "\t"; 
		}
				
		$line .= $value;
		$i++;
	}
	$data .= trim($line)."\n";
	$page_data_arr[]=$temp_data_arr;
}
$data = str_replace("\r","",$data);


if(isset($_POST['show_table']) and $_POST['show_table']=='yes'){ ?>
<!Doctype html>
<html>
	<head>
		<meta charset="utf-8"/>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Daily_Disposition<?=$_POST['sdate'];?></title>
		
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
			$test.= "<img src='../img/cal.gif'";
			$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
			echo $test;
            ?>                                    
			<b>End Date (dd-mm-yyyy)&nbsp; &nbsp;</b><input type="text" value="<?=@$_POST['edate'];?>" name="edate" name="frmSchedule">
			<?php echo '&nbsp;';
			$test = '<span id="calImg">';
			$test.= "<a href=\"javascript:show_calendar('edate')\" ";
			$test.= 'title="Calendar">';
			$test.= "<img src='../img/cal.gif'";
			$test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
			echo $test;
						?>
			<br/><br/>
			<b>Start Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['stime'];?>" name="stime">
			<b>End Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" value="<?=@$_POST['etime'];?>" name="etime"><br/><br/>
			<b>Campaign:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><select id="campaign" name="campaign">
			<option value="">select your campaign</option>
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
					<?php }?>
			</select><br><br>
			<label><input type="checkbox" checked name="show_table" value="yes" /> Show Data First</label>
			<br><br>
            <input type="submit" class="btn btn-primary" name="submit" value="EXPORT">
        </form>
		<br>
		<br>
		<br>
		<table class="table-bordered table-stripped myTable">
			<thead>
				<?php if(count($page_field_arr)){ ?>
				<tr>
					<?php for($i=0;$i<count($page_field_arr);$i++){ ?>
					<th scope="col"><?=$page_field_arr[$i];?></th>
					<?php 
					}
					?>
				</tr>
				<?php 
				}
				?>
			</thead>
			<tbody>
				<?php if(count($page_data_arr)){ 
					foreach($page_data_arr as $table_row){
				?>
				<tr>
					<?php
					for($i=0;$i<count($page_field_arr);$i++){ ?>
					<td><?=$table_row[$page_field_arr[$i]];?></td>
					<?php 
					} ?>
				</tr>
				<?php } 
					}
				?>
			</tbody>							
		</table>						
	</body>
</html>	
<?php
}
else{

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Daily_Disposition".$_POST['sdate'].".xls");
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
<?php } ?>