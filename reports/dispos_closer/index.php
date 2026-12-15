<?php 
// dispos_closer
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
  		<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  		<title>Nimbus IT Solutions Reports</title>
  		<link href="style.css" rel="stylesheet" type="text/css" />
  		<script language="JavaScript" type="text/javascript" src="date-picker.js">
		</script>
  	</head>
 	<body>
  		<div id="container"> 
  		<div id="voice"><b>Inbound Call Report &nbsp </b></div>
  		<!--<img id="im1" src="images/astTECS.jpg" >-->
  		<br/>
  		<br/>
  		<br/>
		<table border=0 align="center">
		<tr><td>
  			<form action="mysql-download.php" method="POST" target="_blank" name="frmSchedule">
				<b>Start Date (dd-mm-yyyy)&nbsp;&nbsp;</b><input type="text" required name="sdate">
				&nbsp;<span id="calImg"><a href="javascript:show_calendar('sdate')" title="Calendar"><img src='../img/cal.gif'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>  						<br/><br/>
				<b>End Date (dd-mm-yyyy)&nbsp; &nbsp;</b><input type="text" required name="edate" name="frmSchedule">
				&nbsp;<span id="calImg"><a href="javascript:show_calendar('edate')" title="Calendar"><img src='../img/cal.gif'alt="Calendar" name="cal2" width="16" height="16" border="0" align="middle" id="cal2"></a></span>  						<br/><br/>
				<b>Start Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="stime" value="00:00:00"><br/><br/>
				<b>End Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="etime" value="23:59:59"><br/><br/>
				<label><input type="checkbox" checked name="show_table" value="yes" /> Show Data First</label>
				<br><br>
				<input type="submit" name="submit" value="Download">
			</form>
			</tr></td>
		</table>
  		<a href="../">Back</a>
  		<div style="background-color:#ca87f3; padding-bottom:20px;" id="footer"></div>
  		</div>
  	</body>
</html>  	
