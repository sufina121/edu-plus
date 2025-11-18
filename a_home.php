<?php
include('a_header.php');
?>
<html>
<head>
  <style>
    /* CSS code goes here */
    .content-fill {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh ); /* Adjust height to account for margins */
      background-image: url('assets/img/building.jpg');
      background-size: cover;
      background-position: center center;
      margin-top: 26px;
      margin-left: 275px;
      padding-bottom: 100px; /* add padding to the bottom of the image */
      width: calc(100vw - 275px); /* Ensure the width is adjusted as per margin */
    }
  </style>
</head>
<body>
  <center>
    <div class="content-fill">
      <video autoplay muted loop id="bg-video">
          <source src="assets/images/course-video.mp4" type="video/mp4" />
      </video>
    </div>
  </center>
</body>
</html>
