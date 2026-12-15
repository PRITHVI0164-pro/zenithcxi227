<?php
include "../dbconnect_mysqli.php";
$action=$_POST['action'];
if($action=="insert")
{
    $a1=$_POST['name'];
    $a2=$_POST['name2'];
    $campaign_id=$_POST['c_id'];
    $main_dispo=$_POST['main_dispo'];
    $len1=strlen($a1);
    $len2=strlen($a2);
    if($campaign_id=="Select" || $main_dispo=="Select" || $len2=="0" || $len1=="0")
    {
        echo 'fill all the required data';
    }
    else
    {
        $query="INSERT INTO nimbus_sub_dispo(sub_dispo,sub_dispo_name,campaign_id,main_dispo) VALUES('$a1','$a2','$campaign_id','$main_dispo')";
        $data=mysqli_query($link,$query);
        if($data)
        {
            return "ok";
        }
        else
        {
            return "not ok";
        }
    }
}
if($action=="delete")
{
    $id=$_POST["id"];
    $q="DELETE FROM nimbus_sub_dispo WHERE id='$id'";
    $query=mysqli_query($link,$q);
    if($query)
    {
        return 1;
    }
    else
    {
        return 0;
    }
}
?>