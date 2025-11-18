<?php
session_start();
    if (!isset($_SESSION['email'])) {
      
      echo "<script>alert('Session Expired. Login Again!');</script>";
      echo "<script>location.href='login.php'</script>";
}
?>


<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Career Plus</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="admin/images/fevicon.png" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="admin/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="admin/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="admin/css/responsive.css" />
      <!-- color css -->
      <link rel="stylesheet" href="admin/css/colors.css" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="admin/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="admin/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="admin/css/custom.css" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->




   </head>
   <body class="dashboard dashboard_1">
      <div class="full_container">
         <div class="inner_container">
            <!-- Sidebar  -->
            <nav id="sidebar">
               <!-- <div class="sidebar_blog_1"> -->
                  <!-- <div class="sidebar-header"> -->
                     <!-- <div class="logo_section"> -->
                        <!-- <a href="index.html"><img class="logo_icon img-responsive" src="admin/images/logo/logo_icon.png" alt="" /></a> -->
                     <!-- </div> -->
                  <!-- </div> -->
                  <div class="sidebar_user_info">
                     <div class="icon_setting"></div>
                     <div class="user_profle_side">
                        <div class="user_img">
                        <!-- <img class="img-responsive" src="admin/images/layout_img/user_img.jpg" alt="#" /></div> -->
                        <div class="user_info">
                           <h6>ADMIN</h6>
                           <p><span class="online_animation"></span> Online</p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="sidebar_blog_2">
                  <!-- <h4>General</h4> -->
                  <ul class="list-unstyled components">
                     
                     <li>
                        <a href="a_home.php"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a>
                        
                     </li>
                     <li>
                        <a href="a_profile.php"><i class="fa fa-user"></i> <span>My Profile</span></a>
                        
                     </li>

                    <li>
                        <a href="a_ureq.php"><i class="fa fa-user"></i> <span>New Users</span></a>
                        
                     </li>
                     <li>
                        <a href="a_uapproved.php"><i class="fa fa-user"></i> <span>Approved Users</span></a>
                        
                     </li>
                     <li>
                        <a href="a_urejected.php"><i class="fa fa-user"></i> <span>Rejected users</span></a> 
                     </li>
                     <li>
                        <a href="a_materials.php"><i class="fa fa-video-camera"></i> <span>Uploaded Vedios</span></a> 
                     </li>
                     <li>
                        <a href="a_notes.php"><i class="fa fa-book"></i> <span>Uploaded Notes</span></a> 
                     </li>
                     <li>
                        <a href="a_complaint.php"><i class="fa fa-envelope"></i> <span>Complaints</span></a> 
                     </li>
                     <li>
                        <a href="addexam.php"><i class="fa fa-book"></i> <span>Add Exams</span></a> 
                     </li>
                  </ul>
               </div>
            </nav>
            <div>
               <!-- topbar -->
               <div class="topbar">
                  <nav class="navbar navbar-expand-lg navbar-light">
                     <div class="full">
                        <button  class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                        <!-- <div class="logo_section"> -->
                           <!-- <a href="index.html"> -->
                           <!-- <img class="img-responsive" src="admin/images/logo/logo.png" alt="#" /></a> -->
                        <!-- </div> -->
                        <div class="right_topbar">
                           <div class="icon_info">
                              <ul>
                                 <!-- <li><a href="#"><i class="fa fa-bell-o"></i><span class="badge"></span></a></li> -->
                                <!--  <li><a href="#"><i class="fa fa-question-circle"></i></a></li>
                                 <li><a href="#"><i class="fa fa-envelope-o"></i><span class="badge"> --></span></a></li>
                              </ul>
                              <ul class="user_profile_dd">
                                 <li>
                                    <a class="dropdown-toggle" data-toggle="dropdown">
      <span class="name_user">ADMIN</span></a>
                                    <div class="dropdown-menu">
                                       <a class="dropdown-item" href="logout.php"><span>Log Out</span> <i class="fa fa-sign-out"></i></a>
                                    </div>
                                 </li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </nav>
               </div>
               <!-- end topbar -->
               <!-- dashboard inner -->
               <div></div>
               <div></div>
               <center>
               <div class="midde_cont">
                  <div class="container-fluid">
                    
                          
                              
                           </div>
                        </div>
                     </center>
                     </div>
                     
                  </div> 
               </div>
            </div>
         </div>
      </div>
      <!-- jQuery -->{literal}
      <script src="admin/js/jquery.min.js"></script>
      <script src="admin/js/popper.min.js"></script>
      <script src="admin/js/bootstrap.min.js"></script>
      <!-- wow animation -->
      <script src="admin/js/animate.js"></script>
      <!-- select country -->
      <script src="admin/js/bootstrap-select.js"></script>
      <!-- owl carousel -->
      <script src="admin/js/owl.carousel.js"></script> 
      <!-- chart js -->
      <script src="admin/js/Chart.min.js"></script>
      <script src="admin/js/Chart.bundle.min.js"></script>
      <script src="admin/js/utils.js"></script>
      <script src="admin/js/analyser.js"></script>
      <!-- nice scrollbar -->
      <script src="admin/js/perfect-scrollbar.min.js"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- custom js -->
      <script src="admin/js/custom.js"></script>
      <script src="admin/js/chart_custom_style1.js"></script>
      {/literal}
   </body>
</html>
