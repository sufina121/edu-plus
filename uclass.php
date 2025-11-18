<?php
include 'dbconnect.php';
session_start();
$uname = $_SESSION['email'];
//echo $uname;
$sql="select * from login where email='$uname'";
//echo $sql;
$m=mysql_query($sql,$conn);
while($r=mysql_fetch_assoc($m))
{
    $plan = $r['plan_status'];
    $dat = $r['las_dat'];  
    //echo $plan;
}
if($plan==1 && $dat >= date('Y-m-d'))
{
    echo "hello";
    echo "<script>location.href='uclass1.php';</script>";
}
else
{    
    echo "hai";
    echo "<script>location.href='uclass0.php';</script>";
}



?>