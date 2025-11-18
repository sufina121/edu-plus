<?php
	include('uhead.php');
	include('dbconnect.php');

?>

<br><BR><br><BR>
<div class="col-md-12">
           <center> <a href="viewexam.php" style="color:white;"><input type="button" name="submit" value="Return To Main Page" style="background:#59e552;"></a><br>

   <h3><b style="color:#23d7ed"><u><i>CORRECT ANSWERS</i></u></b></h3><br></center>

<?php 
include('mastercontroller.php');
$id = $_GET['id'];
//$id = 40;
$qqqq = "SELECT qnno FROM mainpage WHERE testid=$id";
$mmmm = mysql_query( $qqqq,$conn);
if ($rrrr = mysql_fetch_assoc($mmmm)) {
    $pppp = $rrrr['qnno'];
    //echo $pppp;
}
$k=0;


if($k < $pppp){
$q = "SELECT * FROM questions WHERE testid=$id ";
//echo $q;
$m=mysql_query($q,$conn);

                 while($row=mysql_fetch_assoc($m))
                   {
?>
<?php $ans= $row['correctans'];
      $ans1= $row['optiona']; 
      //echo $ans;
      //echo $ans1;
      ?>
            <!-- <div class="col-md-6"> -->
            <form action="" method="POST" onsubmit="return validateForm()">
           
                <b><?php echo $row['question']; ?></b><br>

<?php 
    if($ans=='A')
    {
    ?>
        <font color="green"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optiona']; ?>" > <?php echo $row['optiona'];?></font><br>
    <?php
    }
    else
    {
    ?>
        <font color="red"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optiona']; ?>" > <?php echo $row['optiona'];?></font><br>
<?php
    }
?>

<?php 
    if($ans=='B')
    {
    ?>
        <font color="green"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optionb']; ?>" > <?php echo $row['optionb'];?></font><br>
    <?php
    }
    else
    {
    ?>
        <font color="red"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optionb']; ?>" > <?php echo $row['optionb'];?></font><br>
<?php
    }
?>
                
                <?php 
    if($ans=='C')
    {
    ?>
        <font color="green"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optionc']; ?>" > <?php echo $row['optionc'];?></font><br>
    <?php
    }
    else
    {
    ?>
        <font color="red"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optionc']; ?>" > <?php echo $row['optionc'];?></font><br>
<?php
    }
?>
                
                <?php 
    if($ans=='D')
    {
    ?>
        <font color="green"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optiond']; ?>" > <?php echo $row['optiond'];?></font><br>
    <?php
    }
    else
    {
    ?>
        <font color="red"><input type="radio" name="<?php echo $row['question']; ?>" value="<?php echo $row['optiond']; ?>" > <?php echo $row['optiond'];?></font><br>
<?php
    }
?>         
    
    
    
            <!-- <input type="submit" name="submit" value="SUBMIT" style="background:#59e552;"> -->
        </form>


        <script>
            function validateForm() {
                var options = document.getElementsByName("<?php echo $currentQuestion; ?>");
                var checked = false;
                for (var i = 0; i < options.length; i++) {
                    if (options[i].checked) {
                        checked = true;
                        break;
                    }
                }
                if (!checked) {
                    alert("Please select an option.");
                    return false;
                }
                return true;
            }
        </script>
        <?php
    }
  }
?>

<?php
if (isset($_POST['submit']))
{
  $k++;
}
?>

          </div>
        </div>
      </div>
    </div>

 