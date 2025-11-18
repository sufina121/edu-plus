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
           

        <?php
  $query = "SELECT id,tutor_id, topic, file, view_count FROM tutor WHERE type = 'vedio'";
$result = mysql_query($query, $conn);

?>
<br><br>
<div><div><div>
<br><br>
<h1>CURRENTLY RUNNING COURSES:</h1>
                <?php
                while ($row = mysql_fetch_assoc($result)) {
                    $ne = $row['tutor_id'];

                    $query1 = "SELECT name FROM customer WHERE loginid = '$ne'";
                    $result1 = mysql_query($query1, $conn);
                    $row1 = mysql_fetch_assoc($result1);
                    $tut = $row1['name'];

                    echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <a href='test1.php?tutor_id={$row['id']}'>{$row['topic']} &nbsp;By $tut &nbsp;&nbsp;&nbsp; </a><br>";
                }
                ?>

                <br><br><br>
