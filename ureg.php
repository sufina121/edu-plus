<?php
  include 'head.php';
  include 'dbconnect.php';
?>


<!-- ***** Header Area End ***** -->
 <br>
 <br>
<section class="contact-us" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 align-self-center">
          <div class="row">
            <div class="col-lg-12">
              <form id="contact" method="POST">
                <div class="row">
                  <div class="col-lg-12">
                    <h2>User Registration</h2>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                    <input type="text" name="fname" placeholder="YOUR NAME..." required pattern="[A-Za-z\s\.]*">

                  </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                    <input type="text" name="address" placeholder="YOUR ADDRESS..." required="">
                  </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                    <input type="text" name="phno" pattern="(?=.*[0-9]).{10}" placeholder="YOUR PHONE NUMBER..." required="">
                  </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                    <input type="text" name="email" pattern="[^ @]*@[^ @]*" placeholder="YOUR EMAIL..." required="">
                  </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="password" type="password"  name="password" placeholder="Password." pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
					title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"required
					>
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
        <p>  </p>
    </div>
  </section>
 

  <?php

if(isset($_POST['submit'])){
	$name=$_POST['fname'];
	$address=$_POST['address'];
	//$user=$_POST['user'];
	$phno=$_POST['phno'];
	$email=$_POST['email'];
	$password=$_POST['password'];

	$q="INSERT into login(email,password,status,user) values('$email','$password','1','user')";
	// echo $q;
	if(mysql_query($q,$conn))
	{
		$id=0;
			$q1="select lid from login where email='$email' AND password='$password'";
			//echo $q1;
			$m=mysql_query($q1,$conn);
			while ($r=mysql_fetch_array($m)) {
				$id=$r['lid'];
			}
			$q2="INSERT INTO customer(name, email, address, phno, loginid) values('$name','$email','$address','$phno','$id')";
				$n=mysql_query($q2,$conn);
				if($m&&$n){
					echo "<script>alert('Your account has been created!');
							location.href='login.php';
					</script>";
				}
	}



}

?>


