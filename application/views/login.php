<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>TSOS</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <link href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="login-page">
    <div class="login-box">
      <div class="login-logo">
        
		
      </div><!-- /.login-logo -->
      <div class="login-box-body">
       <a href="https://tsos.co.in" target="_blank" style="text-align: -webkit-center;display: block;"><b> <img src="https://tsos.co.in/drprofile/admin/assets/images/logo.png"  class="user-image" alt="User Image"/>
		
		
		</b></a>
		 <?php 
if($this->session->flashdata('message_name')) {
?>
<div class="success" style="text-align:center">

  <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php
echo $message = $this->session->flashdata('message_name');

?>                 
            </div>
</div>
<?php
}
?> 
		<br>
		<br>
        <?php $this->load->helper('form'); ?>
        <div class="row">
            <div class="col-md-12">
                <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
            </div>
        </div>
        <?php
        $this->load->helper('form');
        $error = $this->session->flashdata('error');
        if($error)
        {
            ?>
            <div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $error; ?>                    
            </div>
        <?php }
        $success = $this->session->flashdata('success');
        if($success)
        {
            ?>
            <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $success; ?>                    
            </div>
        <?php } ?>
        
        <form action="<?php echo base_url(); ?>loginMe" method="post">
          <div class="form-group has-feedback">
            <input type="text" class="form-control" placeholder="LM Number(Example:LM123)" name="email" required />
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" class="form-control" placeholder="Registered Mobile Number / Password" name="password" required />
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-8">    
             
                <a href='https://tsos.co.in/memberDirectory' target='_blank'>
                   Know your Member id
                </a>
                <br>
                <a class="" data-toggle="modal" data-target="#mail" title="Send Email" href="">Know your Register Mobile</a> 
					  </td>
					  
					 


              </div>                        
          
            <div class="col-xs-4">
              <input type="submit" class="btn btn-primary btn-block btn-flat" value="Sign In" />
            </div><!-- /.col -->
            </div><!-- /.col -->
          </div>
        </form>
        <div class="modal fade" id="mail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">Send Mail to Chairmen</h4>
      </div>
	  <form method="POST" action="<?php echo base_url(); ?>knowmobile" role="form">
	   <div class="modal-body">
	  <span>LM no</span></br>
        <input name="lm" class="form-control" required>
      </div>
        <div class="modal-body">
	  <span>Email</span></br>
        <input  TYPE="email" name="email1" class="form-control" required>
      </div>
	  <div class="modal-body">
	  <span>Subject</span></br>
        <input name="subject" class="form-control" required>
      </div>
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea  name="msg" class="form-control" required> </textarea>
      </div>
    
      
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="mail" value="mail" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

       <!-- <a href="<?php echo base_url() ?>forgotPassword">Forgot Password</a>-->
        
      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <script src="<?php echo base_url(); ?>assets/js/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    
  </body>
</html>