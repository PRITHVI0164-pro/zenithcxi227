<?php
// Edit the $Host, $User $Password, $DBName and $TableName vars only! //
$Host = "localhost";
$User = "root";
$Password = "";
$DBName = "asterisk";
$TableName = "vicidial_list";

$ssdate = split("[-]",$_POST['sdate']);
$sdate1 = $ssdate[2]."-".$ssdate[1]."-".$ssdate[0]; 
$esdate = split("[-]",$_POST['edate']);
$edate1 = $esdate[2]."-".$esdate[1]."-".$esdate[0]; 
$sdate = $sdate1." ".$_POST['stime'];
$edate = $edate1." ".$_POST['etime'];

// DO NOT EDIT BELOW HERE //
$link = mysql_connect ($Host, $User, $Password) or die('Could not connect: ' . mysql_error());
mysql_select_db($DBName) or die('Could not select database');

//$select = "SELECT `list_id`, `campaign_id`, `call_date`, `length_in_sec`, `status`, `phone_code`, `phone_number`, `user`, `comments` FROM `".$TableName."` WHERE `call_date` >= '2008-09-21 00:00:00' AND `call_date` <= '2008-09-22 23:59:00'";
//$select = "SELECT `list_id`, `campaign_id`, `call_date`, `length_in_sec`, `status`, `phone_code`, `phone_number`, `user`, `comments` FROM `".$TableName."` WHERE `call_date` >= '".$sdate."' AND `call_date` <= '".$edate."'";
//$select = "SELECT `modify_date`, `status`, `user`, `list_id`, `phone_code`, `phone_number`, `title`, `first_name`, `middle_initial`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `country_code`, `gender`, `date_of_birth`, `alt_phone`, `email`, `security_phrase`, `comments` FROM `".$TableName."` where `modify_date` >= '".$sdate."' and `modify_date` <= '".$edate."'";
//orgi $select = "SELECT `call_date`, vicidial_log.status, vicidial_list.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `title`, `first_name`, `middle_initial`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `country_code`, `gender`, `date_of_birth`, `alt_phone`, `email`, `security_phrase`, vicidial_list.comments, processed FROM vicidial_list, vicidial_log where vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number and vicidial_log.lead_id = vicidial_list.lead_id";
$select = "SELECT `call_date`, vicidial_log.status, vicidial_list.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `title`, `first_name`, `middle_initial`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `country_code`, `gender`, `date_of_birth`, `alt_phone`, `email`, `security_phrase`, vicidial_list.comments, processed FROM vicidial_list, vicidial_log where vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number and vicidial_log.lead_id = vicidial_list.lead_id";
$export = mysql_query($select); 
$fields = mysql_num_fields($export); 

for ($i = 0; $i < $fields; $i++) {
	$csv_output .= mysql_field_name($export, $i) . "\t";
}

while($row = mysql_fetch_row($export)) {
	$line = '';
	foreach($row as $value) {
		if ((!isset($value)) OR ($value == "")) {

			$value = "NULL\t"; 
		} 

		else {

			$value = str_replace('"', '""', $value);
			$value = '"' . $value . '"' . "\t"; 
		}
				
		$line .= $value;
	}
	$data .= trim($line)."\n";
}
$data = str_replace("\r","",$data);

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
