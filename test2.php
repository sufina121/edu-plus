<?php
include('uhead.php');
include('dbconnect.php');

// Check if a video has been selected for viewing (tutor_id is provided in the URL)
if (isset($_GET['tutor_id'])) {
    $tutor_id = intval($_GET['tutor_id']);

    // Retrieve video information based on the provided tutor_id
    $query = "SELECT * FROM tutor,customer WHERE id = $tutor_id and tutor.tutor_id=customer.loginid";
    $result = mysql_query($query, $conn);

    if ($row = mysql_fetch_assoc($result)) {
        $videoTopic = $row['topic'];
        $videoFile = $row['file'];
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



        <object data="<?php echo $videoFile; ?>" type="application/pdf" width="500" height="300">
  <p>Sorry, your browser does not support embedded PDFs.</p>
</object>
                        <div class="down-content">
                            <h4><?php echo $videoTopic; ?></h4>
                            <!-- <p>Views: <?php echo $viewCount; ?></p> -->
                            <h5><a href="echat.php?id=<?php echo $row['email'] ?>">Chat With Tutor</a></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
    } else {
        // Handle the case where the provided tutor_id does not correspond to a valid video
        echo "Video not found.";
    }
} else {
    // Handle the case where no tutor_id is provided in the URL
    echo "No video selected.";
}

// Close the database connection
mysql_close($conn);
?>
