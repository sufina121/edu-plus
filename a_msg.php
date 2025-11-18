  <?php
  // session_start();
  // //authorization
  // if(!isset($_SESSION['username'])||$_SESSION['user']!='admin')
  // {
  //   echo"<script>alert('You are not authorized to view this page!');</script>";
  //   echo"<script>location.href='../../index.php';</script>";
  // }
  include('a_header.php');
?>
<div class="content-wrap">
  <div class="main">
    <div class="container-fluid" style =" margin-left: 25%;">
   <section id="main-content">
      <section class="wrapper"><br><br><br><br>
        <h3><i class="fa fa-angle-right"></i> Approved User </h3>
        <div class="row mb"><br>
          <!-- page start-->
          <div class="content-panel">
            <div class="adv-table">
              <br>
              <table cellpadding="1" cellspacing="1" border="1"  class="display table table-bordered">
                <thead>      
    
    <!-- <div class="row">
      <div class="col-xl-10">
        
                New Customers
                  <div class="card card-table-border-none">
                    <div class="card-header justify-content-between ">
                      <h2>New Requests</h2>
                      
                    </div>
          
                    <div class="card-body pt-0" data-simplebar style="height: 468px;">
                      <table class="table ">
                        <tbody>
            <tr><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>-->
              <th>Id</th> 
              <th>Name</th><th>e-mail</th><th>Subject</th><th>Message</th><th>Reply</th><tr>
            <?php

              include 'dbconnect.php';
              $p=0;
        //$uname=$_SESSION['username']; 
               $result = mysql_query("SELECT * FROM contact ");
               echo $result;
              while($row = mysql_fetch_array($result))
              {
              $p=$p+1;

?>
                          <tr>

            <!--   <td> </td>
              <td> </td>
              <td> </td>
              <td> </td>
              <td> </td>
              <td> </td>
              <td> </td>
               <td> </td> -->
            

              
              <td><?php echo $p;?></td>               
              <td><?php echo $row['name'];?></td>
              <td><?php echo $row['email'];?></td>
              <td><?php echo $row['subject'];?></td>
              
              <td><?php echo $row['message'];?></td>
              <td>
                <a href="a_reply.php?id=<?php echo $row['id'] ?>">
               <button class="my-1 btn btn-sm btn-success" name="submit" type="submit">REPLY</button>
              </td>
              <!-- <td><?php echo $row['qualification'];?></td>
              <td><a href="a_ureject.php?id=<?php echo $row['email'];?>" ><form><input type='button' value="REJECT" style="background: red;color: white " ></input></form></a></td><td> -->
              <!-- <td>
              
              </td> -->
                          </tr>
                         <?php
        }
       	
?> 
                     </center>   </tbody>
                      </table>
                    </div>
                  </div>

      </div>

      
    </div>


  
</div>


  

    

    

    





      </div> <!-- End Content -->
    </div> <!-- End Content Wrapper -->
    
    
    <!-- Footer -->
   

    </div> <!-- End Page Wrapper -->
  </div> <!-- End Wrapper -->


    <!-- <script type="module">
      import 'https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate';

      const el = document.createElement('pwa-update');
      document.body.appendChild(el);
    </script> -->

    <!-- Javascript -->
    <script src="assets/plugins/jquery/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/plugins/simplebar/simplebar.min.js"></script>
 
    <script src='assets/plugins/charts/Chart.min.js'></script>
    <script src='assets/js/chart.js'></script>

    
    

    <script src='assets/plugins/jvectormap/jquery-jvectormap-2.0.3.min.js'></script>
    <script src='assets/plugins/jvectormap/jquery-jvectormap-world-mill.js'></script>
    <script src='assets/js/vector-map.js'></script>

    <script src='assets/plugins/daterangepicker/moment.min.js'></script>
    <script src='assets/plugins/daterangepicker/daterangepicker.js'></script>
    <script src='assets/js/date-range.js'></script>

    

    
    
    
    

    <script src='assets/plugins/toastr/toastr.min.js'></script>

    

    
    
    

    
    

    

    <script src="assets/js/sleek.js"></script>
  <link href="assets/options/optionswitch.css" rel="stylesheet">
<script src="assets/options/optionswitcher.js"></script>
</body>
</html>

