<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php
include('../dbc.php');

 ?>



<html xmlns="http://www.w3.org/1999/xhtml">
        <head>
                <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
                <title>Agent Performance Report</title>
                <link href="style.css" rel="stylesheet" type="text/css" />
                <script language="JavaScript" type="text/javascript" src="date-picker.js">
                </script>
        </head>
        <body>
                <div id="container">
                <div id="voice"><b>Agent Performance Report &nbsp </b></div>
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
                                ?>
                                                <br/><br/>
                                                <b>Start Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="stime"><br/><br/>
                                                <b>End Time (hh:mm:ss) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><input type="text" name="etime"><br/><br/>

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
<label><input type="checkbox" checked name="show_table" value="yes" /> Show Data First</label>
<br><br>
                                                <input type="submit" name="submit" value="EXPORT">
                                        </form>
                        </tr></td>
                </table>


                <div id="footer"><img src="images/bottomcc.gif" alt="" border="0" /></div>
                </div>
        </body>
</html>
