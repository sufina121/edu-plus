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
    .video-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        padding: 20px;
    }
    .video-item {
        background-color: rgba(0, 0, 0, 0.5); /* Optional background color for video items */
        padding: 10px;
        border-radius: 8px;
    }
    .video-item iframe {
        width: 100%;
        height: 400px;
    }
    .down-content h4, .down-content h5 {
        margin: 5px 0;
    }
</style>

<div class="background-container">
    <div class="content">
        <form action="" method="GET">
            <div class="video-grid">
                <?php
                    $q = "SELECT * FROM tutor WHERE type='pdf' AND  tutor_id=$lid";
                    $m = mysql_query($q, $conn);           
                    if ($m) {
                        while ($r = mysql_fetch_assoc($m)) {
                            $key = $r['tutor_id'];
                            $ne = $r['file'];
                ?>
                <div class="video-item">
                    <iframe src="<?php echo $ne; ?>"></iframe>
                    <div class="down-content">
                        <h4><?php echo $r['topic']; ?></h4>
                        <!-- <h5><?php echo $r['view_count']; ?> Views</h5> -->
                        <h3 style="color: red">
                            <a href="delete.php?key=<?php echo $r['id']; ?>">Delete</a>
                        </h3>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo "<p>Error in query execution: " . mysql_error($conn) . "</p>";
                    }
                ?>
            </div>
        </form>
    </div>
</div>
