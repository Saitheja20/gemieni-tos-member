
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Doctor Profile
        <small>Add / Edit User</small>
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
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
              <!-- general form elements -->
                
                
                
                <div class="box box-primary">
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

<div id="pageloader">
   <img src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="myform" action="<?php echo base_url() ?>addDoctorProfile" method="post" role="form" enctype="multipart/form-data">
                        <div class="box-body">
						<div class="box-header">
                        <h3 class="box-title">Personal Details</h3>
                    </div><!-- /.box-header --><br>
					<div class="">
                            <div class="col-md-6" style="padding-left:0px">
                                <div class="">                                
                                    <div class="form-group">
                                        <label for="fname">Full Name</label>
                                        <input type="text" class="form-control" value="<?php echo $name; ?>" id="fname" name="name" maxlength="128">
                                    </div>
                                    
                                </div>
                                 <div class="">                                
                                   
                                    
                                    
                                    
                                     <div class="form-group">
                                        <label for="fname">Fathers Name / Husband Name</label>
                                        <input type="text" class="form-control required" value="" id="fname" name="fname" maxlength="128">
                                    </div>
                                </div>
					
                            </div>



					   
                            <div class="col-md-6" style="">
                                <div class="col-sm-7 col-xs-7" style="padding-left:0px">                                
                                    
                                      <div class="form-group">
                                        <label for="fname">membership No</label>
                                        <input type="text" class="form-control " value="<?php echo $userRecords['memberid']; ?>" id="fname" name="memberid" maxlength="128" readonly>
                                    </div>
                                    
                               <div class="form-group">
		                                  <label for="date" >Date Of Birth</label>
		                                 
	 		                             <input type="text" id="datepicker" class="form-control" placeholder="Select date of birth" name="dateofbirth">
		                                
	                             </div>
                                </div>
								  <div class="col-sm-5 col-xs-5" style="    text-align: -webkit-center;color: #bc3c3c;">  
								  	 <?php
					  if($forphoto['photo'] ==''){
					      ?>
					        <img id="image-preview"  style="height:100px; width:100px;"  src="<?php echo base_url(); ?>/assets/images/photo.png" class="img-responsive" alt="User Image" >
                        <input style="display:block;opacity: 0;" name="photo" id="input-image-hidden" onchange="document.getElementById('image-preview').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a  style="background:#222d32 !important;;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;"onclick="HandleBrowseClick('input-image-hidden');">UPLOAD PHOTO</a>
					        <?php
						
					  }
					  else{?> <img src="../../../membership-form/uploads/photo/<?php echo $forphoto['photo'] ?>"style="width:100px;height:120px">
					  <?php } ?>
								 
								 
								  </div>
					
                            </div>
							<div class="clearfix"></div>
							    <div class="row">
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="fname">Gender</label>
                                       	<select class="form-control" name="gender" >
									<option value="">- - Select Option - - </option>
									<option value="Male" id="male">Male</option>
									<option value="Female" id="female">Female </option> 
									
		</select>
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    		<div class="form-group">
                                        <label for="fname">E-mail</label>
                                        <input type="text" class="form-control" value="<?php echo $userRecords['email']; ?>" id="fname" name="email" required>
                                    </div>
                                </div>
					
                            </div>
							
							    <div class="row">
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="fname">Mobile</label>
                                        <input type="text" class="form-control" value="<?php echo $userRecords['Mobile']; ?>" id="fname" name="mobile" maxlength="128">
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    	<div class="form-group">
                                        <label for="fname">Alternate Mobile</label>
                                        <input type="text" class="form-control"  id="fname" name="alternatemobile" maxlength="128">
                                    </div>
                                </div>
					
                            </div>
							
							
							
							 <div class="box-header">
                        <h3 class="box-title">Educational Details</h3>
                    </div><!-- /.box-header --><br>
							<div class="row">
                                <div class="col-md-4">                                
                                    <div class="form-group">
                                        <label for="fname">MBBS University</label>
                                       <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="mbbsuniversity" maxlength="128">
                                    
                                    
                                </div>
								</div>
                                <div class="col-md-4">
                                    	<div class="form-group">
                                        <label for="fname">MBBS College</label>
                                        <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="mbbscollege" maxlength="128">
                                    </div>
                                </div>
								<div class="col-md-4">
                                    	<div class="form-group">
                                        <label for="fname">MBBS Passing Year</label>
                                        <input type="text" class="form-control" value="<?php echo $userRecords['mbbs_year']; ?>" id="fname" name="mbbsyear" maxlength="128">
                                    </div>
                                </div>
					
                            </div>
							
							<div class="row">
                                <div class="col-md-4">                                
                                    <div class="form-group">
                                        <label for="fname">PG University</label>
                                       <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="pguniversity" maxlength="128">
                                    
                                    
                                </div>
								</div>
                                <div class="col-md-4">
                                    	<div class="form-group">
                                        <label for="fname">PG College</label>
                                        <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="pgcollege" maxlength="128">
                                    </div>
                                </div>
								<div class="col-md-4">
                                    	<div class="form-group">
                                        <label for="fname">PG Passing Year</label>
                                        <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="pgyear" maxlength="128">
                                    </div>
                                </div>
					
                            </div>
                            
                            
                            
							 <div class="box-header">
                        <h3 class="box-title">Address for Communication</h3>
                    </div><!-- /.box-header --><br>
							<div class="row">
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="fname">Native District</label>
                                        <select class="form-control" name="distric">
									<option value="">- - Select Option - - </option>
									<option value="Adilabad" id="selectOpt1"> Adilabad</option>
									<option value="Bhadradri-Kothagudem" id="selectOpt2"> Bhadradri-Kothagudem</option>
									<option value="Hyderabad" id="selectOpt1"> Hyderabad</option>
									<option value="Jagtial" id="selectOpt2"> Jagtial</option>
									
									<option value="Jangaon" id="selectOpt1"> Jangaon</option>
									<option value="Jayashankar Bhoopalpally" id="selectOpt2"> Jayashankar Bhoopalpally</option>
									
									<option value="Jogulamba-Gadwal" id="selectOpt1"> Jogulamba-Gadwal</option>
									<option value="Kamareddy" id="selectOpt2"> Kamareddy</option>
									
									<option value="Karimnagar" id="selectOpt1"> Karimnagar</option>
									<option value="Khammam" id="selectOpt2"> Khammam</option>
									
									<option value="Komaram Bheem Asifabad" id="selectOpt1"> Komaram Bheem Asifabad</option>
									<option value="Mahabubabad" id="selectOpt2"> Mahabubabad</option>
									
									<option value="Mahabubnagar" id="selectOpt1"> Mahabubnagar</option>
									<option value="Mancherial" id="selectOpt2"> Mancherial</option>
									
									<option value="Medchal" id="selectOpt1"> Medchal</option>
									<option value="Medak" id="selectOpt2"> Medak</option>
									
									<option value="Nagarkurnool" id="selectOpt1"> Nagarkurnool</option>
									<option value="Nalgonda" id="selectOpt2"> Nalgonda</option>
									
									<option value="Nirmal" id="selectOpt1"> Nirmal</option>
									<option value="Nizamabad" id="selectOpt2"> Nizamabad</option>
									
									<option value="Peddapalle" id="selectOpt1"> Peddapalle</option>
									<option value="Rajanna Sircilla" id="selectOpt2"> Rajanna Sircilla</option>
									 
									 <option value="Ranga Reddy" id="selectOpt1"> Ranga Reddy</option>
									<option value="Sangareddy" id="selectOpt2"> Sangareddy</option>
									
									 <option value="Siddipet" id="selectOpt1"> Siddipet</option>
									<option value="Suryapet" id="selectOpt2"> Suryapet</option>
									
									 <option value="Vikarabad" id="selectOpt1"> Vikarabad</option>
									<option value="Wanaparthy" id="selectOpt2"> Wanaparthy</option>
									
									 <option value="Warangal (Rural)" id="selectOpt1"> Warangal (Rural)</option>
									<option value="Warangal (Urban)" id="selectOpt2"> Warangal (Urban)</option>
									<option value="Yadadri-Bhuvanagiri" id="selectOpt2"> Yadadri-Bhuvanagiri</option>
									
							</select>
                                    
                                </div>
								</div>
                                <div class="col-md-6">
                                    	<div class="form-group">
                                        <label for="fname">Pin Code</label>
                                        <input type="text" class="form-control" value="<?php echo set_value('fname'); ?>" id="fname" name="pincode" maxlength="128">
                                    </div>
                                </div>
					
                            </div>
							  <div class="row">
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="fname">Present Address</label>
                                        <textarea id="address_1" name="Present_Address" class="form-control irs-textarea" rows="4" placeholder="Present Address*" data-error="Message is ."><?php echo $userRecords['Present_Address']; ?></textarea>
                                  </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    	<div class="form-group">
										<span><input type="checkbox" id="toshipping_checkbox"></span>
                                        <label for="fname">Permanent Address</label>
                                        <textarea id="shipping_address_1" name="Permanent_Address" class="form-control irs-textarea" rows="4" placeholder="Permanent Address*" data-error="Message is ."><?php echo $userRecords['Permanent_Address']; ?></textarea>
                                    </div>
                                </div>
					
                            </div>
							
							
						 <div class="box-header">
                        <h3 class="box-title">Family Details</h3>
                    </div><!-- /.box-header --><br>	
							  <div class="row">
                                                               
                                    <div class="form-group">
                                     
	<div class="col-md-3"> 
		<label>Relationship : </label>
		<select class="form-control" name="Relationship1" >
									<option value="">- - Select Option - - </option>
									<option value="Father" id="selectOpt1">Father</option>
									<option value="Mother" id="selectOpt2">Mother </option> 
									<option value="Husband" id="selectOpt1">Husband </option>
									<option value="Wife" id="selectOpt1">Wife</option>
									<option value="Son" id="selectOpt1">Son</option>
									<option value="Daughter" id="selectOpt2">Daughter </option>
		</select>
	</div>
    <div class="col-md-3"> 
		<label>Name : </label>
		<input type='text' class="form-control" id='Rel_name' name='Rel_name1' >
	</div>
	<div class="col-md-3"> 
		<label>Qualification : </label>
		<input type='text' class="form-control" id='Rel_qualification' name='Rel_qualification1' >
	</div>
	<div class="col-md-3"> 
		<label>Designation : </label>
		<input type='text' class="form-control" id='Rel_designation'  name='Rel_designation1'>
		
	</div>
	
	
	</div>
	
	
	
	       <div class="form-group">
                                     
	<div class="col-md-3"> 
		<label>Relationship : </label>
		<select class="form-control" name="Relationship2" >
									<option value="">- - Select Option - - </option>
									<option value="Father" id="selectOpt1">Father</option>
									<option value="Mother" id="selectOpt2">Mother </option> 
									<option value="Husband" id="selectOpt1">Husband </option>
									<option value="Wife" id="selectOpt1">Wife</option>
									<option value="Son" id="selectOpt1">Son</option>
									<option value="Daughter" id="selectOpt2">Daughter </option>
		</select>
	</div>
    <div class="col-md-3"> 
		<label>Name : </label>
		<input type='text' class="form-control" id='Rel_name' name='Rel_name2' >
	</div>
	<div class="col-md-3"> 
		<label>Qualification : </label>
		<input type='text' class="form-control" id='Rel_qualification' name='Rel_qualification2' >
	</div>
	<div class="col-md-3"> 
		<label>Designation : </label>
		<input type='text' class="form-control" id='Rel_designation'  name='Rel_designation2'>
		
	</div>
	
	
	
	</div>
	
	       <div class="form-group">
                                     
	<div class="col-md-3"> 
		<label>Relationship : </label>
		<select class="form-control" name="Relationship3" >
									<option value="">- - Select Option - - </option>
									<option value="Father" id="selectOpt1">Father</option>
									<option value="Mother" id="selectOpt2">Mother </option> 
									<option value="Husband" id="selectOpt1">Husband </option>
									<option value="Wife" id="selectOpt1">Wife</option>
									<option value="Son" id="selectOpt1">Son</option>
									<option value="Daughter" id="selectOpt2">Daughter </option>
		</select>
	</div>
    <div class="col-md-3"> 
		<label>Name : </label>
		<input type='text' class="form-control" id='Rel_name' name='Rel_name3' >
	</div>
	<div class="col-md-3"> 
		<label>Qualification : </label>
		<input type='text' class="form-control" id='Rel_qualification' name='Rel_qualification3' >
	</div>
	<div class="col-md-3"> 
		<label>Designation : </label>
		<input type='text' class="form-control" id='Rel_designation'  name='Rel_designation3'>
		
	</div>
		</div>
	

	
	
	
</div>

	<br>
						
		                        
	<div class="box-header">
                        <h3 class="box-title">Family Photos</h3>
                    </div><!-- /.box-header --><br>	


 <div class="row">
 <div class="form-group">
  <div class="col-md-3"  style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#1</label>
                                        
								  
								 
								  <img id="image-preview1"  style="height:100px; width:100px;"  src="https://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image" >
                        <input style="display:block;opacity: 0;" name="familypic1" id="input-image-hidden1" onchange="document.getElementById('image-preview1').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png" >
                         <a  style="background:#222d32 !important;;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;"onclick="HandleBrowseClick('input-image-hidden1');">UPLOAD PHOTO</a>
								 
                                    </div>
 
   <div class="col-md-3"  style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#2</label>
                                        
								  
								 
								  <img id="image-preview2"  style="height:100px; width:100px;"  src="https://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image" >
                        <input style="display:block;opacity: 0;" name="familypic2" id="input-image-hidden2" onchange="document.getElementById('image-preview2').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png" >
                         <a  style="background:#222d32 !important;;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;"onclick="HandleBrowseClick('input-image-hidden2');">UPLOAD PHOTO</a>
								 
                                    </div>
	  <div class="col-md-3" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#3</label>
                                        
								  
								 
								  <img id="image-preview3"  style="height:100px; width:100px;"  src="https://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image" >
                        <input style="display:block;opacity: 0;" name="familypic3" id="input-image-hidden3" onchange="document.getElementById('image-preview3').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png" >
                         <a  style="background:#222d32 !important;;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;"onclick="HandleBrowseClick('input-image-hidden3');">UPLOAD PHOTO</a>
								 
                                    </div>
                                      <div class="col-md-3"  style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#4</label>
                                        
								  
								 
								  <img id="image-preview4"  style="height:100px; width:100px;"  src="https://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image" >
                        <input style="display:block;opacity: 0;" name="familypic4" id="input-image-hidden4" onchange="document.getElementById('image-preview4').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png" >
                         <a  style="background:#222d32 !important;;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;"onclick="HandleBrowseClick('input-image-hidden4');">UPLOAD PHOTO</a>
								 
                                    </div>
                               
                              	
								    
								<div class="col-md-12"><div class="clearfix">
					</div><hr/></div>

					</div>
					
					
						
					</div>
		
	<br>
						
		                        
	<div class="box-header">
                        <h3 class="box-title">Hobbies</h3>
                    </div><!-- /.box-header --><br>	


 <div class="row">
 <div class="form-group">
  <div class="col-md-12">
                                    	
                    <textarea id="Publication" name="hobbies" class="form-control irs-textarea" rows="4" placeholder="Please Enter your Hobbies"></textarea>
                                    </div>
 
                               
                              	
								    
								<div class="col-md-12"><div class="clearfix">
					</div><hr/></div>

					</div>
					
					
						
					</div>



                                  
                           <br>
      <div class="col-sm" style="margin-bottom:10px" id="profession">                         
	<div class="box-header">
                        <h3 class="box-title">Professional Details </h3>
                    </div><!-- /.box-header --><br>	


 <div class="row">
 <div class="form-group">
  <div id='TextBoxesGroup'>
	<div id="TextBoxDiv">
                              	<div class="col-md-2"> 
		<label>Sector : </label>
		<select class="form-control" name="Sector1" >
									<option value="">- - Select Option - - </option>
									<option value="Govt" id="selectOpt1">Govt</option>
									<option value="Private" id="selectOpt2">Private </option> 
									
		</select></div>
	
                                <div class="col-md-2">
                                    	
                                        <label for="fname">Role</label>
                                        <input type="text" class="form-control" value="" id="Role1" name="Role1" maxlength="128">
                                    </div>
                               <div class="col-md-4">
                                    	
                                        <label for="fname">Hospital/University/College</label>
                                        <input type="text" class="form-control" value="" id="Form_year" name="hospital1" maxlength="128">
                                    
                                </div>
								   <div class="col-md-2">
                                    	
                                        <label for="fname">From year</label>
                                        <input type="text" class="form-control" value="" id="Form_year" name="fromyear1" maxlength="128" placeholder="2018">
                                    
                                </div>
								   <div class="col-md-2">
                                    	
                                        <label for="fname">To year</label>
                                        <input type="text" class="form-control" value="" id="To_year" name="toyear1" maxlength="128" placeholder="2018">
                                    
                                </div> 
								<div class="col-md-12"><div class="clearfix">
					</div><hr/></div></div>
					</div>
					</div>
					
					
					<div class="col-md-12"> 
<input type='button' value='Add More' id='addButton'>
<input type='button' value='Remove' id='removeButton'>

                            </div>
						
					</div>
			</div>				
<div class="col-sm-6" style="padding:0px">						
<div class="box-header">
                        <h3 class="box-title">Publication/presentations </h3>
                    </div><!-- /.box-header --><br>	

	<div class="row">
	
 <div class="form-group">
  <div id='TextBoxesGroup1'>
	<div id="TextBoxDiv2">
                              
	
                                
                              
								   <div class="col-sm-12">
                                    	
                                        <label for="fname">Description of Publication/presentations</label>
                                        <textarea id="Publication" name="Publication1" class="form-control irs-textarea" rows="2" placeholder="" data-error="Message is ."></textarea>
                                  
                                </div>
								<div class="col-sm-12">
                                    	
                                        <label for="fname">Year</label>
                                        <input type="text" class="form-control" value="" id="Publication_Year" name="Publication_Year1" maxlength="128" placeholder="2018">
                                    </div>
								   
<div class="col-md-12">
					<div class="clearfix">
					</div><hr/></div>								</div>
					</div>
					</div>
					<div class="col-md-12"> 
<input type='button' value='Add More' id='addButton1'>
<input type='button' value='Remove' id='removeButton1'>
</div>
					
                            </div>
							
							</div>
							
							
							<div class="col-sm-6">
			<div class="box-header">
                        <h3 class="box-title">Awards/Rewards </h3>
                    </div><!-- /.box-header --><br>	

	<div class="row">
 <div class="form-group">
 	
  <div id='TextBoxesGroup2'>
	<div id="TextBoxDiv3">
                                
                              
								   <div class="col-md-12">
                                    	
                                        <label for="fname">Award name</label>
                                        <input type="text" class="form-control" value="" id="Award_name" name="Award_name1" maxlength="128">
                               
                                </div>
								<div class="col-md-12">
                                    	
                                        <label for="fname">Year</label>
                                        <input type="text" class="form-control" value="" id="Award_Year1" name="Award_Year1" maxlength="128" placeholder="2018">
                                    </div>
								   
                    <div class="col-md-12">
					<div class="clearfix"></div><br>
					<hr/></div>	
					</div>
					</div>
					
						<div class="col-md-12"> 
<input type='button' value='Add More' id='addButton2'>
<input type='button' value='Remove ' id='removeButton2'>
 </div>
					
					
					</div>
					
			
                            </div>				
							
							
						
						
						
						
						
						
						
						
						
						
							
							
				</div>			
				<br>
				
								
                            </div>			
                         
                           
                      </div>     
                           
                           
                        	<br>
						
		   <div class="col-sm" style="margin-bottom:10px;margin-left: 10px;
    margin-right: 10px;">                         
	<div class="box-header">
                        <h3 class="box-title">Uploads/Confirmation</h3>
                    </div><!-- /.box-header --><br>	


 <div class="row">
 <div class="form-group">
  <div class="col-md-6">
                                    	
                                        <label for="fname">Upload Profile</label>
                                         <input  id='mbbsCertificate' name="profile" type="file" placeholder="profile" class="form-control">
                                    </div>
 
 
                              	<div class="col-md-6"> 
		<label>Do you want your profile to be viewed by another asscociate doctor's? </label>
		<select class="form-control" name="viewed" >
									<option value="">- - Select Option - - </option>
									<option value="yes" id="viewd1">YES</option>
									<option value="no" id="viewd1">NO </option> 
									
		</select></div>
	
                               
                              	
								    
								<div class="col-md-12"><div class="clearfix">
					</div><hr/></div>

					</div>
					
					
						
					</div>
			</div>	   
                           
                           
                           
                           
                           
                           
                           
                           
                        </div><!-- /.box-body -->
    
    
    
    
    
    
    
                        <div class="box-footer">
                             
                            <input type="submit" class="btn btn-primary" value="Submit" />
                            <input type="reset" class="btn btn-default" value="Reset" />
                        </div>
                    </form>
                </div>
            </div>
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
    </section>
    
</div>
<script type="text/javascript">
 $("#toshipping_checkbox").on("click",function(){
    var ship = $(this).is(":checked");
    $("[id^='shipping_']").each(function(){
      var tmpID = this.id.split('shipping_')[1];
      $(this).val(ship?$("#"+tmpID).val():"");
    });
});
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton").click(function () {
				
	if(counter>4){
            alert("You can add Your addditional Profeesion Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-2">'+'<label>Sector #'+ counter + ' : </label>' +
	      '<select class="form-control"  name="Sector' + counter + 
	      '" ><option value="">- - Select Option - - </option><option value="Govt" id="selectOpt1">Govt</option><option value="Private" id="selectOpt2">Private </option></select>'+
		  '</div>'+'<div class="col-md-2">'+'<label>Role #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Role' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+'<div class="col-md-4">'+'<label>Hospital/University/College #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="hospital' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+
		  '<div class="col-md-2">'+'<label>From year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="fromyear' + counter + 
	      '" id="Form_year' + counter + '" value="" placeholder="2018">'+
		  '</div>'+'<div class="col-md-2">'+'<label>To year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="toyear' + counter + 
	      '" id="To_year' + counter + '" value="" placeholder="2018">'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup");

				
	counter++;
     });

     $("#removeButton").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv" + counter).remove();
			
     });
		
     $("#getButtonValue").click(function () {
		
	var msg = '';
	for(i=1; i<counter; i++){
   	  msg += "\n Textbox #" + i + " : " + $('#textbox' + i).val();
	}
    	  alert(msg);
     });
  });
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton1").click(function () {
				
	if(counter>4){
            alert("You can add Your Publication/presentations Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv2' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Description of Publication/presentations #'+ counter + ' : </label>' +
	      '  <textarea  name="Publication'+ counter +'" id="Publication'+ counter +'" class="form-control irs-textarea" rows="4" placeholder="" data-error="Message is .">'+'</textarea>'+'</div>'+
		  '<div class="col-md-12">'+'<label> year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="Publication_Year' + counter + 
	      '" id="Form_year' + counter + '" value="" placeholder="2018">'+
		  '</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup1");

				
	counter++;
     });

     $("#removeButton1").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv2" + counter).remove();
			
     });
		
    
  });
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton2").click(function () {
				
	if(counter>4){
            alert("You can add Your Awards/Rewards Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv3' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Award name  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Award_name' + counter + 
	      '" id="Award_name' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-12">'+'<label>Year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Award_Year' + counter + 
	      '" id="Award_Year' + counter + '" value="" placeholder="2018">'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup2");

				
	counter++;
     });

    $("#removeButton2").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv3" + counter).remove();
			
     });
	
  });
</script>
<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    
    $(function() {
        $( "#datepicker" ).datepicker({
            dateFormat : 'mm/dd/yy',
            changeMonth : true,
            changeYear : true,
            yearRange: '-100y:c+nn',
            maxDate: '-1d'
        });
    });
</script>
<script>function confirmSubmission(){if (confirm("Are you sure you want to submit this information?")){return true;}else{return false;}}</script>

<script type="text/javascript">
function HandleBrowseClick(input_image)
{
    var fileinput = document.getElementById(input_image);
    fileinput.click();
}     
</script>
<script>
    $(document).ready(function(){
  $("#myform").on("submit", function(){
    $("#pageloader").fadeIn();
  });//submit
});//document ready
</script>
