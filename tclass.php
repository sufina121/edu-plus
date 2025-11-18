<?php
    include('thead.php');
    include('dbconnect.php');
    session_start();
    $lid = $_SESSION['lkey'];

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
    


<center>
    <b><u><h1 style="color: white">Upload Video</h1></u></b><br>
               
 <form action="" method="POST" enctype="multipart/form-data" >
    <table>
          <tr><td>  Topic Name</td><td><input type="text" name="name" class="form-control" style="margin-bottom: 8px;margin-left: 8px" required></td></tr>
       
       
        <!-- <input type="text" name=""> -->
        
        <tr><td><input type="file" name="photo" required> </td>
        <td><input type="submit" name="submit" value="Upload"></td></tr>
  </table>
    </form>

<?php
if(isset($_POST["submit"])){



   $target_dir = "vedio/";
    $imageFileType = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        echo "The file ". htmlspecialchars(basename( $_FILES["photo"]["name"])). " has been uploaded.";
   } else {
        echo "Sorry, there was an error uploading your file.";
    }


 $name=$_POST['name'];
    $q="INSERT into tutor(tutor_id,type,topic,file) values('$lid','vedio','$name','$target_file')";
     echo $q;
    if(mysql_query($q,$conn))
    {
        echo "<script>alert('Vedio Added!');
                            location.href='tclass.php';
                    </script>";

    }
    else{
         echo "<script>alert('Vedio Can't Add!');
                            location.href='tclass.php';
                    </script>";
    }



}
?>







            </div>
        </div>
    </div>

   