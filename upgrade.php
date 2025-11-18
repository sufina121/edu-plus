<?php
    include('uhead.php');
    include('dbconnect.php');
?>
    <style>
        h1 {
            color: #000;
        }
        h3   {
            color: #000;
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
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 20px;
            padding: 20px;
            text-align: center;
        }
        .card h1 {
            margin-bottom: 20px;
            font-size: 24px;
        }
        .card h2 {
            background-color: #6fc754;
            color: #fff;
            padding: 10px;
            border-radius: 4px;
            font-size: 22px;
            margin-bottom: 10px;
        }
        .card h3 {
            font-size: 20px;
            margin-bottom: 20px;
        }
        .card p {
            font-size: 16px;
            margin: 10px 0;
        }
        .card button {
            background: red;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .card button:hover {
            background: darkred;
        }
    </style>
    <title>Upgrade Now</title>
</head>
<div class="background-container">
        <div class="content">

     
            <div class="col-lg-12"><br><br>
            <center>
<div class="card">
    <h1>.....UPGRADE NOW....</h1>
    <h2 class="box-heading">GOLD</h2>
    <h3 class="box-heading">$1000 / Month</h3>
    <p>View All Video Classes</p>
    <p>1 Year Access</p>
    <p>Download Videos</p>
    <form action="" method="POST">
        <button type="submit" name="submit">UPGRADE</button>
    </form><br><br>
</div>
    </center>
<?php
session_start();
$lid = $_SESSION['lkey']; 

if (isset($_POST['submit'])) {
    echo "<script>location.href='cc/dist/index.php';</script>";
}
?>

</body>
</html>
