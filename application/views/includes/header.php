<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>TSOS Admin</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.4 -->
    <link href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />    
    <!-- FontAwesome 4.3.0 -->
    <link href="<?php echo base_url(); ?>assets/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Ionicons 2.0.0 -->
    <link href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <style>
    	.error{
    		color:red;
    		font-weight: normal;
    	}
    </style>
    <!-- jQuery 2.1.4 -->
    <script src="<?php echo base_url(); ?>assets/js/jQuery-2.1.4.min.js"></script>
    <script type="text/javascript">
        var baseURL = "<?php echo base_url(); ?>";
    </script>
    
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="skin-blue sidebar-mini">
    <div class="wrapper">
      
      <header class="main-header">
        <!-- Logo -->
        <a href="#" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><b>TS</b>OS</span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><b> <img src="<?php echo base_url(); ?>assets/images/logo1.png" class="user-image" alt="User Image"/></b></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
             <!-- <li class="dropdown tasks-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                  <i class="fa fa-eye"></i>
                </a>
                <ul class="dropdown-menu">
                  <li class="header"> Last Login : <i class="fa fa-clock-o"></i> <?= empty($last_login) ? "First Time Login" : $last_login; ?></li>
                </ul>
              </li>-->
              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="https://tsos.co.in/drprofile/admin/assets/dist/img/doctoruser2.png" class="user-image" alt="User Image"/>
                  <span class="hidden-xs"><?php echo $name; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="https://tsos.co.in/drprofile/admin/assets/dist/img/doctoruser2.png" class="img-circle" alt="User Image" />
                    <p>
                      TSOS
                      <small><?php echo $name; ?></small>
                    </p>
                  </li>
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <!--<a href="<?php echo base_url(); ?>loadChangePass" class="btn btn-default btn-flat"><i class="fa fa-key"></i> Change Password</a>-->
                    </div>
                    <div class="pull-right">
                      <a href="<?php echo base_url(); ?>logout" class="btn btn-default btn-flat"><i class="fa fa-sign-out"></i> Sign out</a>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>
            <?php
             if($role == ROLE_ADMIN || $role==4 || $role==5)
            {
            ?>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>dashboard">
                <i class="fa fa-dashboard"></i> <span>Dashboard</span></i>
              </a>
            </li>
            <?php
            }
            
           
             if($role == ROLE_ADMIN)
            {
            ?>
			<li class="treeview">
              <a href="<?php echo base_url(); ?>allabstracts">
                <i class="fa fa-users"></i>
                <span>View Abstracts</span>
              </a>
            </li>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>viewWaitingList">
                <i class="fa fa-users"></i>
                <span>View Life Member requests</span>
              </a>
            </li>
        <?php
            }
                if($role == ROLE_ADMIN || $role == ROLE_ACADMIN)
            {
            ?>
      <li class="treeview">
              <a href="<?php echo base_url(); ?>conf_category">
                <i class="fa fa-users"></i>
                <span>View Conference Members</span>
              </a>
            </li>
        <li class="treeview">
              <a href="<?php echo base_url(); ?>QuizSubmissions">
                <i class="fa fa-users"></i>
                <span>View Quiz Submissions</span>
              </a>
            </li>    
        <?php
            }
           if($role == ROLE_ADMIN)
            {
            ?>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>sendEmailtomembers" target="_blank">
                <i class="fa fa-ticket"></i>
                <span>Email</span>
              </a>
            </li>
            <?php
            }
            if($role == ROLE_MANAGER)
            {
            ?>
            <li class="treeview">
                 
              <a href="<?php echo base_url(); ?>Profile" >
                <i class="fa fa-thumb-tack"></i>
                <span>Profile</span>
              </a>
			  </li>
			  <li>
            <li class="treeview">
                
              <a href="<?php echo base_url(); ?>ViewProfile" >
                <i class="fa fa-thumb-tack"></i>
                <span>ViewMemeberProfile</span>
              </a>
            </li>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>SendEmailToAdmin" >
                <i class="fa fa-upload"></i>
                <span>Send Email To Admin</span>
              </a>
            </li>
             <li class="treeview">
                
              <a href="<?php echo base_url(); ?>Quiz" >
                <i class="fa fa-thumb-tack"></i>
                <span>Quiz Submissions</span>
              </a>
            </li>
            <li class="treeview">
                
              <a href="<?php echo base_url(); ?>opensubmitAbstract2026" >
                            <!--<a href="<php echo base_url(); ?>opensubmitAbstract2026T" >-->
                <i class="fa fa-thumb-tack"></i>
                <span>Abstract Submission</span>
              </a>
            </li>
			<?php
			$lm_no = $this->session->userdata('lm_no');

if (strpos($lm_no, 'W') !== false) {
   ?>
   <li class="treeview">
              <a href="<?php echo base_url(); ?>becomeLifeMember" >
                <i class="fa fa-upload"></i>
                <span>Become Life Member </span>
              </a>
            </li>
   <?php
} 
			?>
			
			 <li class="treeview">
              <a href="<?php echo base_url(); ?>Abstractsubmissionview" >
                <i class="fa fa-upload"></i>
                <span>View Abstracts  </span>
              </a>
            </li>
        
             <li class="treeview">
              <a href="<?php echo base_url(); ?>ChangePassword" >
                <i class="fa fa-upload"></i>
                <span>Change Password</span>
              </a>
            </li>
            <?php
            }
          if($role == ROLE_ADMIN)
            {
            ?>
           <li class="treeview">
              <a href="<?php echo base_url(); ?>allmembers" >
                <i class="fa fa-thumb-tack"></i>
                <span>Membership Registrations</span>
              </a>
            </li>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>AdminChangePassword" >
                <i class="fa fa-upload"></i>
                <span>Change Password</span>
              </a>
            </li>
            <li class="treeview">
              <a href="<?php echo base_url(); ?>Atompaymentsearch" >
                <i class="fa fa-upload"></i>
                <span>Atom Conference Payment Check</span>
              </a>
            </li>
             <li class="treeview">
              <a href="<?php echo base_url(); ?>Atompaymentsearch2" >
                <i class="fa fa-upload"></i>
                <span>Atom Membership Payment Check</span>
              </a>
            </li>
            <?php
            }
            if($role == ROLE_ADMIN || $role == ROLE_MANAGER)
            {
            ?>
           
           <!-- <li class="treeview">
              <a href="<?php echo base_url(); ?>sponsors" >
                <i class="fa fa-upload"></i>
                <span>Change Password</span>
              </a>
            </li>-->
            <?php
            }
            
            
            ?>
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>