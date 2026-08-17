
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Wet Lab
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
#hidden_div {
    display: none;
}
#hidden_div1 {
    display: none;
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
#myform{
    color: black;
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

              
                   <?php $this->load->helper("form"); ?>
					  <div class="">
					  
					
                   
                    
                    <form id="myform" method="post" action=" " role="form" enctype="multipart/form-data" >
					  
                  
					   
					  <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom" style=""> Personal Info </h4> <hr/>
					  
		 
					  
                      <div class="row">
				  	  <div class="col-sm-6">
                           <div class="form-group">
                           <label for="drName">Dr Name<small style="color:red">*</small></label>
                            <input name="drName"  id="drName" type="text" value="" class="form-control" required>
                              
                          </div>
                        </div>
						
						 
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="lmno">LM OR LMW Number<small style="color:red">*</small></label>
                          <input id="lmno" name="lmno" type="text" placeholder="" class="form-control" required>

						 </div>
                        </div>
                      </div>
                 
                      <div class="row">
				     <div class="col-sm-6">
                          <div class="form-group">
                            <label for="email">Email:<small style="color:red">*</small>  </label>
                            <input type="email" id="email" name="email" type="text" placeholder=" " class="form-control" required>
                          </div>
                        </div>
                        
                        
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label for="mobile">Mobile Number<small style="color:red">*</small></label>
                          <input id="mobile" name="mobile" type="tel" placeholder="" class="form-control"  required>

						 </div>
                        </div>
                      </div>
                      
 
                      <div class="row">
				     <div class="col-sm-6">
                          <div class="form-group">
                            <label for="conference">Conference registration number:<small style="color:red">*</small>  </label>
                            <input type="text" id="conference" name="conference" type="text" placeholder=" " class="form-control" required>
                          </div>
                        </div>
                         
                      
                      </div>
                      
                      <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom" style=""> Sessions </h4> <hr/>
                     <div class="row">
                        
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="The crux of the matter - Back to basics in Squint" class="myCheckBox">
                            <label for="pro_consent"> The crux of the matter - Back to basics in Squint </label>
                          </div>
                        </div>			
						<div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Tame the pressure - Learn Trabeculectomy" class="myCheckBox">
                            <label for="pro_consent"> Tame the pressure - Learn Trabeculectomy </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Master the skill - Hands on Phaco" class="myCheckBox">
                            <label for="pro_consent"> Master the skill - Hands on Phaco </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Must know technique- Learn SICS" class="myCheckBox">
                            <label for="pro_consent"> Must know technique- Learn SICS </label>
                          </div>
                        </div>
						<div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Stitch in time saves nine - Suturing techniques" class="myCheckBox">
                            <label for="pro_consent"> Stitch in time saves nine - Suturing techniques </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Test your tears - Ocular surface diagnostics" class="myCheckBox">
                            <label for="pro_consent"> Test your tears - Ocular surface diagnostics </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Save the eye - Intravitreal injections" class="myCheckBox">
                            <label for="pro_consent"> Save the eye - Intravitreal injections </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Laser to the rescue - Lasers" class="myCheckBox">
                            <label for="pro_consent"> Laser to the rescue - Lasers </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="It's a vascular matter - OCT angiography" class="myCheckBox">
                            <label for="pro_consent"> It's a vascular matter - OCT angiography </label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="session[]" id="pro_consent" value="Folding and unfolding - Break the curve - Foldable IOL loading" class="myCheckBox">
                            <label for="pro_consent"> Folding and unfolding - Break the curve - Foldable IOL loading </label>
                          </div>
                        </div>
                      </div> 
			 
					  					  
                      <div class="row">
                        <div class="col-sm-2">
                          <div class="form-group">
                            <input id="form_botcheck" name="form_botcheck" class="form-control" type="hidden" value="">
                            <button type="submit" class="btn btn-block btn-dark btn-theme-colored btn-sm mt-20 pt-10 pb-10" data-loading-text="Please wait..." name="submit" >Submit</button>
                          </div>
                        </div>
                     
                     </div>
                     </form>
                </div>
            </div>
           
        </div>    
    </section>
    
</div>
