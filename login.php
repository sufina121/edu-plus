<?php
include 'head.php';
include 'dbconnect.php';
?>

<!-- ***** Header Area End ***** -->
<br><br>
<section class="contact-us" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 align-self-center">
                <div class="row">
                    <div class="col-lg-12">
                        <form id="contact" method="POST">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Login here</h2>
                                </div>
                                <div class="col-lg-4">
                                    <fieldset>
                                        <input name="email" type="text" placeholder="YOUR EMAIL..." required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-4">
                                    <fieldset>
                                        <input name="password" type="password" placeholder="Password." required="">
                                    </fieldset>
                                </div>
                                <div class="col-lg-12">
                                    <fieldset>
                                        <input type="submit" name="submit" style="background-color: grey; color: white;">
                                    </fieldset>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="footer">
                <p></p>
            </div>
        </div>
    </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $email = strtolower(trim($_POST['email'])); // Convert email to lowercase and trim spaces
    $password = trim($_POST['password']); // Trim spaces from password
    $user = 0;
    $id = 0;

    // Use the same trimming approach for password
    $q = "SELECT * FROM login WHERE LOWER(email) = LOWER('$email') AND password = '$password'";
    $m = mysql_query($q, $conn);

    if ($m) {
        while ($r = mysql_fetch_array($m)) {
            $id = $r['lid'];
            $user = $r['user'];
            $status = $r['status'];
            if ($status == 1) {
                session_start();
                $_SESSION['email'] = $email;
                $_SESSION['user'] = $user;
                $_SESSION['lkey'] = $id;
            }
        }

        if ($user == 'user' && $status == 1) {
            echo "<script>location.href='uhome.php';</script>";
        } elseif ($user == 'tutor' && $status == 1) {
            echo "<script>location.href='thome.php';</script>";
        } elseif ($status == 3) {
            echo "<script>location.href='a_home.php';</script>";
        } else {
            echo "<script>
                alert('User not registered');
                location.href='login.php';
            </script>";
        }
    }
}
?>
