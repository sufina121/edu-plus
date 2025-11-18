<?php
include('a_header.php');
?>
<div class="content-wrap">
  <div class="main">
    <div class="container-fluid" style =" margin-left: 25%;">
      <section id="main-content">
        <section class="wrapper"><br><br><br><br>
          <h3><i class="fa fa-angle-right"></i> User approval</h3>
          <div class="row mb">
            <!-- page start-->
            <div class="content-panel">
              <div class="adv-table">
                <table cellpadding="0" cellspacing="0" border="1" class="display table table-bordered">
                  <thead>      
                    <th>Id</th>
                    <th>Name</th><th>e-mail</th><th>Phone no</th><th>Address</th><th>Qualificaton</th><th>Certificate</th><th>Approve</th><th>Reject</th>
                  </thead>
                  <tbody>
                    <?php
                    include 'dbconnect.php';
                    $p=1;
                    //$uname=$_SESSION['username']; 
                    $result = mysql_query("SELECT * FROM customer,login where 
                    customer.loginid=login.lid and login.status='0' ");
                    echo $result;

                    while($row = mysql_fetch_array($result))
                    {
                    ?>
                    <tr>
                      <td><?php echo $row['loginid'];?></td>               
                      <td><?php echo $row['name'];?></td>
                      <td><?php echo $row['email'];?></td>
                      <td><?php echo $row['phno'];?></td>
                      <td><?php echo $row['address'];?></td>
                      <td><?php echo $row['qualification'];?></td>
                      <td>
                        <a href="<?php echo $row['proof']; ?>" data-lightbox="image-<?php echo $row['loginid']; ?>" data-title="Certificate">
                          <img src="<?php echo $row['proof']; ?>" height="50px" width="50px">
                        </a>
                      </td>
                      <td><a href="a_uapprove.php?id=<?php echo $row['email'];?>"> <form><input type='button' value="APPROVE" style="background: green;color: white"></input></form></a></td>
                      <td><a href="a_ureject.php?id=<?php echo $row['email'];?>"> <form><input type='button' value=" REJECT"  style="background: red;color: white"></input></form></a></td>
                      <td>
                        <!-- <a href="details.php?id=  <?php echo $row['email'];?>   ">Read More</a> -->
                      </td>
                    </tr>
                    <?php
                    }
                    ?> 
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
      </section>
    </div>
  </div>
</div>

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

<!-- Lightbox -->
<link href="path/to/lightbox.css" rel="stylesheet" />
<script src="path/to/lightbox-plus-jquery.js"></script>

<!-- Add custom script for back button -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    $(document).on('lightbox:show', function() {
      if (!$('.lb-back').length) {
        var backButton = $('<button class="lb-back" onclick="history.back()">Go Back</button>');
        backButton.css({
          'position': 'absolute',
          'top': '10px',
          'left': '10px',
          'padding': '10px',
          'background': '#fff',
          'border': '1px solid #ddd',
          'cursor': 'pointer'
        });
        $('.lb-outerContainer').append(backButton);
      }
    });
  });
</script>
</body>
</html>
