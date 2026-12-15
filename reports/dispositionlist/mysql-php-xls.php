<?php
// Edit the $Host, $User $Password, $DBName and $TableName vars only! //
ini_set('memory_limit', '-1');
include('../dbc.php');


$ssdate = split("[-]",$_POST['sdate']);
$sdate = $ssdate[2]."-".$ssdate[1]."-".$ssdate[0]. ' 00:00:00'; 
$esdate = split("[-]",$_POST['edate']);
$edate = $esdate[2]."-".$esdate[1]."-".$esdate[0]. ' 23:59:59'; 
$status=trim($_POST['status']);
$user=trim($_POST['agent']);
$campaign=$_POST['campaign'];
// DO NOT EDIT BELOW HERE //

$campaign_id_where_str='';
if($campaign_id=='' or $campaign_id=='all_campaigns')
{
	$campaign_id_where_str='';
}
else
{
	$campaign_id_where_str="and vicidial_log.campaign_id='$campaign_id'";
}

if ($user=='ALL' || $status=='ALL')
{
if($status=='ALL')
{ 
$select = "SELECT `call_date`, vicidial_log.status, vicidial_log.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `first_name`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `alt_phone`, `email`, vicidial_list.comments FROM vicidial_list, vicidial_log where  vicidial_log.user='".$user."'  AND  vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number ".$campaign_id_where_str." ";
}
if($user=='ALL')
{
$select = "SELECT `call_date`, vicidial_log.status, vicidial_log.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `first_name`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `alt_phone`, `email`, vicidial_list.comments   FROM vicidial_list, vicidial_log where vicidial_log.status='".$status."'  AND  vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number ".$campaign_id_where_str." ";
}
if($user=='ALL' && $status=='ALL')
{
$select = "SELECT `call_date`, vicidial_log.status, vicidial_log.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number,  `first_name`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `alt_phone`, `email`, vicidial_list.comments FROM vicidial_list, vicidial_log where  vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number  ".$campaign_id_where_str." ";

}
}
else
{
if($user==NULL) 
{
$select = "SELECT `call_date`, vicidial_log.status, vicidial_log.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number,  `first_name`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `alt_phone`, `email`, vicidial_list.comments  FROM vicidial_list, vicidial_log where vicidial_log.status='".$status."' AND  vicidial_log.user='".$user."'  AND  vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number  ".$campaign_id_where_str." ";

}else
{
$select = "SELECT `call_date`, vicidial_log.status, vicidial_log.user, vicidial_list.list_id,vicidial_log.campaign_id, vicidial_list.phone_code, vicidial_list.phone_number, `first_name`, `last_name`, `address1`, `address2`, `address3`, `city`, `state`, `province`, `postal_code`, `alt_phone`, `email`, vicidial_list.comments   FROM vicidial_list, vicidial_log where vicidial_log.status='".$status."' AND vicidial_log.user='".$user."' AND  vicidial_log.call_date >='".$sdate."' and  vicidial_log.call_date <='".$edate."' and vicidial_log.phone_number = vicidial_list.phone_number ".$campaign_id_where_str." ";
}
}


$export = mysql_query($select); 
$fields = mysql_num_fields($export); 

for ($i = 0; $i < $fields; $i++) {
	$csv_output .= mysql_field_name($export, $i) . "\t";
}
// echo  $select;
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
