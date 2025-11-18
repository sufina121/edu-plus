<?php
    include('uhead.php');
    include('dbconnect.php');
?>
    <style>
        h1 {
            color: #fff;
        }
        .background-container {
            width: 100%; /* Full width */
            height: 800px; /* Set your desired height */
            background-image: url('./assets/images/apply-bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .content {
            text-align: center;
            color: #fff; /* Adjust color to ensure visibility against the background */
        }
    </style>

    <div class="background-container">
        <div class="content">


                <center><br><br>    
    <h1 >.....UPGRADE NOW....</h1><br><br><br><br>
     <h1>TO VIEW VIDEO TUTORIALS</h1><br><br><br><br>


<a href="upgrade.php" style="display: inline-block; padding: 10px 20px; background-color: grey; color: white; text-align: center; text-decoration: none; border-radius: 5px;">UPGRADE</a>
    </center><br><br><br></div></div></div>

</div></form>
        </div></div></nav></header></body>

   <?php
   include 'dbconnect.php';
session_start();
              //$uname=$_GET['id'];
              $lid=$_SESSION['lkey']; 
              //echo $lid;
if(isset($_POST['submit']))
{
   
        echo "<script>location.href='upgrade.php';</script>";
   
}
else 
    //echo "Sorry";
?>