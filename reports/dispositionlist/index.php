<?php 
ini_set('memory_limit','-1');
include('../dbc.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
  		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  		<title>Disposition List VLog</title>
  		<link href="style.css" rel="stylesheet" type="text/css" />
  		<script language="JavaScript" type="text/javascript" src="date-picker.js">
		</script>
  	</head>
 	<body>
  		<div id="container"> 
  		<div id="voice"><b>EXT_Dispostion</b> &nbsp </b></div>
  		<!--<img id="im1" src="images/astTECS.jpg" >-->
  		<br/>
  		<br/>
  		<br/>
		<table border=0 align="center">
		<tr><td>
  			<form action="mysql-php-xls.php" method="POST" name="frmSchedule">
  						<b>Start Date (dd-mm-yyyy)&nbsp;&nbsp;</b><input type="text" name="sdate">
  						<?php echo '&nbsp;';
                    $test = '<span id="calImg">';
                    $test.= "<a href=\"javascript:show_calendar('sdate')\" ";
                    $test.= 'title="Calendar">';
                    $test.= "<img src='images/cal.gif'";
                    $test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
                    echo $test;
         			?>
  						<br/><br/>
  						<b>End Date (dd-mm-yyyy)&nbsp; &nbsp;</b><input type="text" name="edate" name="frmSchedule">
  						<?php echo '&nbsp;';
                    $test = '<span id="calImg">';
                    $test.= "<a href=\"javascript:show_calendar('edate')\" ";
                    $test.= 'title="Calendar">';
                    $test.= "<img src='images/cal.gif'";
                    $test.= 'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>';
                    echo $test;
         		

$sql = "SELECT user,status FROM vicidial_log";

$rs = mysql_query($sql);

while($row = mysql_fetch_array($rs))
{
$status1[]=$row['status'];  
$users1[]=$row['user'];
}
$status1[]="ALL";
$result1 = array_unique($status1);
$users1[]="ALL";
$result2 = array_unique($users1);
//print_r($result1);

?>
<br/><br/>
<b>Agent  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
<select name="agent">
<?php
foreach ($result2 as $value)
{
echo '<OPTION value='.$value.'> '.$value.'';
} ?>
</select>
<br/><br/>
<b>Disposition   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
<select name="status">
<?php
foreach ($result1 as $val)
{
echo '<OPTION value='.$val.'> '.$val.'';
} 
?>


</select>
  						<br/><br/>
						
						<b>Campaign:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><select id="campaign" name="campaign">
<option value="">select your campaign</option>
<option value="all_campaigns">All</option>
<?php
    $SELECT="select campaign_id from vicidial_campaigns ";
        $export = mysql_query($SELECT);
     while ($row = mysql_fetch_array($export) )
         {?>
        <option value="<?php echo $row[0];?>"><?php echo $row[0];?></option>
        <?php }?>
</select><br><br>
  						<input type="submit" name="submit" value="EXPORT">
  					</form>
			</tr></td>
		</table>
  		
  		<div id="footer"><img src="images/bottomcc.gif" alt="" border="0" /></div>
  		</div>
  	</body>
</html>  	
