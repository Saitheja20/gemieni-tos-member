
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Change Password
        <small></small>
      </h1>
    </section>
    <style>
	hr {
    margin-top: 20px;
    margin-bottom: 20px;
    border: 0;
    border-top: 1px solid #807373;
}
#pageloader
{
  background: rgba( 255, 255, 255, 0.8 );
  display: none;
  height: 100%;
  position: fixed;
  width: 100%;
  z-index: 9999;
}

#pageloader img
{
  left: 50%;
  margin-left: -32px;
  margin-top: -32px;
  position: absolute;
  top: 50%;
}
	</style>
    <section class="content">
    
        <div class="row" style="margin:0px">
            <!-- left column -->
            <div class="col-md-12" >
              <!-- general form elements -->
                
                <?php 
if($this->session->flashdata('message_name')) {
?>

<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('message_name'); ?>                    
                </div>

<?php
}
?>
  
                
                <div class="box box-primary" style="padding:20px">
				<div class="row">
				 <div class="col-md-4">
                <?php
                    $this->load->helper('form');
                    $error = $this->session->flashdata('error');
                    if($error)
                    {
                ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('error'); ?>                    
                </div>
                <?php } ?>
                <?php  
                    $success = $this->session->flashdata('success');
                    if($success)
                    {
                ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
                <?php } ?>
                
                <div class="row">
                    <div class="col-md-12">
                        <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
                    </div>
                </div>
            </div>
			</div>
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

<div id="pageloader">
   <img src="http://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
					  <div class="">
					  <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Enter Details</h3>
                    </div>
					 
                    <form role="form" id="myform" action="<?php echo base_url() ?>AdminPasswordchange" method="post" role="form" enctype="multipart/form-data">
                    
					  <h5 style="padding-top:-25px;">Please provide the deatils to change the password</h5>
                    
                 
                        
                      
                          <div class="form-group">
                            <label for="city">Old Password <small style="color:red">*</small>  <span id="error" style="color: Red; display: none">* </span> </label>
                            <input name="oldPassword" type="text" placeholder="Enter old password"  class="form-control" id="text1" required>
                          </div>
                      
                      
					
                        
                      
                          <div class="form-group">
                            <label for="city">New Password <small style="color:red">*</small>  <span id="error" style="color: Red; display: none">* </span> </label>
                            <input name="newPassword" type="text" placeholder="Enter new password"  class="form-control" id="text1" required>
                          </div>
                      
                     
						
                        
                      
                          <div class="form-group">
                            <label for="city">Confirm Password <small style="color:red">*</small>  <span id="error" style="color: Red; display: none">* </span> </label>
                            <input name="cNewPassword" type="text" placeholder="Enter confirm password"  class="form-control" id="text1" required>
                          </div>
                      
                     <div class="box-footer">
                            <input type="submit" class="btn btn-primary" value="Submit" />
                           
                        </div>
                       </form> 
                       </div>
                      </div>
                     
					  					  
                     
                </div>
            </div>
           
        </div>    
    </section>
    
</div>


<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>function confirmSubmission(){if (confirm("Are you sure you want to submit this information?")){return true;}else{return false;}}</script>


<script>
    $(document).ready(function(){
  $("#myform").on("submit", function(){
    $("#pageloader").fadeIn();
  });//submit
});//document ready
</script>

 
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

