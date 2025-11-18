<?php
    include('thead.php');
    include('dbconnect.php');
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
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
        .form-container {
            max-width: 600px;
            margin: 200px auto 50px auto; /* Adjust margin to include top spacing */
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .form-container .card-header {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border-radius: 10px 10px 0 0;
            text-align: center; /* Center align the header text */
        }
        .form-container label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
        }
        .form-container .form-control {
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-container button {
            background-color: #4CAF50;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .form-container button:hover {
            background-color: #45a049;
        }
            
    </style>
</head>
<body>
    <div class="background-container">
        <div class="content">
            <div class="form-container">
                <form action="" method="POST">
                    <div class="card card-default">
                        <div class="card-header card-header-border-bottom">
                            <h2>Update Profile</h2>
                        </div>

                        <?php
                            $lid = $_SESSION['lkey'];
                            $result = mysql_query("SELECT * FROM login WHERE lid=$lid");
                            while ($row = mysql_fetch_array($result)) {
                        ?>
                        
                        <div class="col-sm-12">
                            <label class="text-dark font-weight-medium" for="email">User Name</label>
                            <div class="input-group mb-2">
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-sm-12">
                            <label class="text-dark font-weight-medium" for="password">Password</label>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" id="password" name="password" value="<?php echo $row['password']; ?>"
                                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                                title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required>
                            </div>
                        </div>
                        
                        <div class="col-sm-12">
                            <div class="input-group mb-2">
                                <button class="my-1 btn btn-sm btn-success" name="submit" type="submit">Update</button>
                            </div>
                        </div>

                        
                        <?php
                            }
                        ?>
                    </div>
                </form>
            </div>

            <?php
                if (isset($_POST['submit'])) {
                    $sql = "UPDATE login SET email='$_POST[email]', password='$_POST[password]' WHERE lid=$lid";
                    $result = mysql_query($sql, $conn);

                    if ($result) {
                        echo "<script>alert('Password updated!');location.href='uprofile.php';</script>";
                    } else {
                        echo "<script>alert('Not updated!');location.href='uprofile.php';</script>";
                    }
                }
            ?>
        </div>
    </div>
</body>
</html>
