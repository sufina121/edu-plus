<?php
include('dbconnect.php');
$id=$_GET['key'];
$sql="delete From tutor where id=$id";

                                 //echo"$sql";
                                 $result=mysql_query($sql,$conn);
                                if($result)
                                {
                                    echo "<script>alert('DELETED!');location.href='thome.php';</script>";
                                }
                                else
                                {
                                    echo "<script>alert('Can't Delete !');location.href='thome.php';</script>";
                                }	
?>