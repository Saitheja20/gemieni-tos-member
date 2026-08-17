<div class="content-wrapper">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i>View Doctor Profile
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

.profis{
    display: block;
    width: 100%;
    float: left;
    background: #7777770d;
    padding: 8px;
}
.profis:nth-child(odd) {
    background: #7777770d;
}

.profis:nth-child(even) {
    background-color: red;
}

@media (min-width: 768px){
.modal-dialog {
    width: 829px;
    margin: 30px auto;
}
}
.heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
.heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
.content-quality{float:left;width:193px;}
.content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
.content-quality p span{display:block;}
.tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
.tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#222d32;font-size:30px;}
.tabtop li a:hover{color:#222d32 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#222d32 !important;color:#FFF !important;}
.margin-tops{margin-top:30px;}
.tabtop li a:last-child{padding:10px 22px;}
.thbada{padding:10px 28px !important;}
section p{font-family:'Lato', sans-serif;}
.margin-tops4{margin-top:20px;}
.tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
.services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
.services a:hover{color:#000;}
.services h1{margin-top:0px !important;}
.heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}

table.table.table-hover td {
    text-align: -webkit-center;
}

table.table.table-hover th {
    text-align: -webkit-center;
}
	</style>
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
              <!-- general form elements -->
                
  <?php 
if($this->session->flashdata('message_name')) {
?>
<div class="success" style="text-align:center">
<?php
echo $message = $this->session->flashdata('message_name');
?>
</div>
<?php
}
?>              
                
                <div class="box box-primary">
                    
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                   
                        <div class="box-body">
						<div class="box-header">
                        <h3 class="box-title">Personal Details</h3>
                    </div><!-- /.box-header --><br>
					<div class="">
                           



					   
                            <div class="col-md-2" style="text-align:center">
                               
								 <?php
					  if($forphoto['photo'] ==''){
					      ?>
					        <img id="image-preview2" style="height:100px; width:100px;" src="http://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
					        <?php
						echo "No Image";  
					  }
					  else{?> <img src="http://tsos.co.in/membership-form/uploads/photo/<?php echo $forphoto['photo'] ?>"style="width:100px;height:120px">
					  <?php } ?>
                            </div>
							
							    
                                <div class="col-md-5"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Full Name</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['FullName'];?></div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Fathers Name / Husband Name</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['FatherName'];?></div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Gender</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['Gender'];?></div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Mobile</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['Mobile'];?></div>
                                    </div>
									</div>
								
                                </div>
                               <div class="col-md-5"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>membership No</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['Memberid'];?></div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Date Of Birth</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['DateofBirth'];?></div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>E-mail</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['Email'];?></div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Alternate Mobile</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['AlternateMobile'];?></div>
                                    <br><br>
                                    </div>
									</div>
									
									
                                </div>
								 </td>
				  
      
     
							<div class="clearfix"></div><br><br>
							 <div class="box-header">
                        <h3 class="box-title">Educational Details</h3>
                    </div><!-- /.box-header --><br>
				 <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>Course</th>
					  <th >University</th>
					  <th>College</th>
					   <th>Passing Year</th>
                      
                    </tr>
					<tr>
					 <td>MBBS</td>
					  <td><?php echo $profile['MbbsUniversity'];?></td>
					  <td><?php echo $profile['MbbsCollege'];?></td>
					   <td><?php echo $profile['MbbsYear'];?></td>
                    </tr>
					<tr>
					 <td>PG</td>
					  <td><?php echo $profile['PgUniversity'];?></td>
					  <td><?php echo $profile['PgCollege'];?></td>
					   <td><?php echo $profile['PgYear'];?></td>
                    </tr>
					
                   
                  </table><BR>
                  
                </div><!-- /.box-body -->
				<div class="clearfix"></div>
				<div class="box-header">
                        <h3 class="box-title">Address for Communication</h3>
                    </div><!-- /.box-header --><br>
							
							 
						 <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Native District</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['NativeDistrict'];?></div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Present Address</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['PresentAddress'];?></div>
                                    </div>
									</div>
									  
                                </div>
                               <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Pin Code</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['Pincode'];?></div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Permanent Address</b></div><div class="col-xs-6 second"><span>:</span> <?php echo $profile['PermanentAddress'];?></div>
                                    </div>
									</div>
									  
									
                                </div>	
							
						 
						 
						 <div class="clearfix"></div>
						 <BR>
				  
				  
				   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b> </b></div><div class="col-xs-6 second"><span></span><a class="btn btn-sm btn-info" data-toggle="modal" data-target="#Personal" title="Send Email" href="">Update Profile</a></div>
                                    <br><br>
                                    </div>
									</div><br>
						 
		<div class="box-header">
                        <h3 class="box-title">Family Details</h3>
        </div><!-- /.box-header --><br>	<br>
       <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
                        <th>S.NO </th>
					<th>Relationship </th>
					  <th>Name </th>
					  <th>Qualification </th>
					   <th>Designation </th>
                     <th>Edit </th>
                     <th>Delete </th>
                    </tr>
                     <?php
                    if(!empty($family))
                    {$count=1;
                        foreach($family as $record)
                        {
                    ?>
					<tr>
					 <td><?php echo $count; ?></td>
					 <td><?php echo $record->Relation ?></td>
					  <td><?php echo $record->Name ?></td>
					  <td><?php echo $record->Qualification ?></td>
					  <td><?php echo $record->Designation ?></td>
					   <td>
					     <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record->id ?>" title="update family details" href=""><i class="fa fa-edit" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $record->id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record->id ?>(<?php echo $record->Memberid ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'editfamilydeatils/'.$record->id; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Relationship</span></br>
        	<select class="form-control" name="Relationship1" >
        	                     
									<option value="<?php echo $record->Relation; ?>"><?php echo $record->Relation; ?></option>
									<option value="Father" id="selectOpt1">Father</option>
									<option value="Mother" id="selectOpt2">Mother </option> 
									<option value="Husband" id="selectOpt1">Husband </option>
									<option value="Wife" id="selectOpt1">Wife</option>
									<option value="Son" id="selectOpt1">Son</option>
									<option value="Daughter" id="selectOpt2">Daughter </option>
		</select>
      </div>
     
      <div class="modal-body">
	   <span>Name</span></br>
        	<input type='text' class="form-control required" id='Rel_name' name='Rel_name1' value="<?php echo $record->Name; ?>" >
      </div>
       <div class="modal-body">
	   <span>Qualification</span></br>
         	<input type='text' class="form-control required" id='Rel_qualification' name='Rel_qualification1' value="<?php echo $record->Qualification; ?>">
      </div>
       <div class="modal-body">
	   <span>Designation</span></br>
         	<input type='text' class="form-control required" id='Rel_designation'  name='Rel_designation1' value="<?php echo $record->Designation; ?>">
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Update" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
					   </td>
					   <td>
					       <form method="POST" action="<?= base_url().'deletefamilydetails/'.$record->id; ?>" role="form">
					       <input type="submit" name="delete" value="Delete" class="btn btn-primary">
					       </form>
					   </td>
					   
                    </tr>
				<?php
					$count++;
                        }
                    }
                    ?>
					<tr>
					    <td colspan="6"></td>
					    <td>
					       
					             <a class="btn btn-warning" data-toggle="modal" data-target="<?php echo '#'.$profile['Memberid'] ?>" title="Add new family details" href=""><i class="fa fa-plus" aria-hidden="true"></i></a>
					       
					       
					   <div class="modal fade" id="<?php echo $profile['Memberid'] ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">(<?php echo $profile['Memberid'] ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'Addnewfamilydetails/'.$profile['Memberid'] ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Relationship</span></br>
        	<select class="form-control" name="Relationship" >
        	                     
									<option value="select">select</option>
									<option value="Father" id="selectOpt1">Father</option>
									<option value="Mother" id="selectOpt2">Mother </option> 
									<option value="Husband" id="selectOpt1">Husband </option>
									<option value="Wife" id="selectOpt1">Wife</option>
									<option value="Son" id="selectOpt1">Son</option>
									<option value="Daughter" id="selectOpt2">Daughter </option>
		</select>
      </div>
     
      <div class="modal-body">
	   <span>Name</span></br>
	   	
        	<input type='text' class="form-control required" id='Rel_name' name='Rel_name'>
      </div>
       <div class="modal-body">
	   <span>Qualification</span></br>
         	<input type='text' class="form-control required" id='Rel_qualification' name='Rel_qualification'>
      </div>
       <div class="modal-body">
	   <span>Designation</span></br>
         	<input type='text' class="form-control required" id='Rel_designation'  name='Rel_designation'>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Add" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
					       
					       
					       
					      
					    </td>
					</tr>
                   
                  </table>
					 
					  
					 

<div class="modal fade" id="Personal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">Personal Details</h4>
      </div>
	  
	  
	  <div class="modal-body" style="float: left;">
	      
		<form method="POST" action="<?= base_url().'Doctorprofileupdate/'.$profile['Memberid']; ?>" enctype="multipart/form-data" role="form">			
	      <div class="col-sm-6">
	   <div class="form-group">
                                        <label for="fname">Full Name</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['FullName'];?>" id="fname" name="name" maxlength="128">
                                    </div>
      </div>
	   
	       <div class="col-sm-6">
	   <div class="form-group">
                                        <label for="fname">membership No</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['Memberid'];?>" id="fname" name="memberid" maxlength="128" readonly>
                                    </div>
      </div>
      <div class="col-sm-6">
          <div class="form-group">
                                        <label for="fname">Fathers Name / Husband Name</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['FatherName'];?>" id="fname" name="fname" maxlength="128">
                                    </div>
      </div>
          <div class="col-sm-6">
	 <div class="form-group">
		                                  <label for="date" >Date Of Birth</label>
		                                 
	 		                             <input type="text" id="datepicker" class="form-control" placeholder="Select date of birth" value="<?php echo $profile['DateofBirth'];?>" name="dateofbirth">
		                                
	                             </div>
      </div>
      
      
          <div class="col-sm-6">
		  
		  <div class="form-group">
                                        <label for="fname">Gender</label>
                                       	<select class="form-control" name="gender" >
									<option value="<?php echo $profile['Gender'];?>"><?php echo $profile['Gender'];?></option>
									<option value="Male" id="male">Male</option>
									<option value="Female" id="female">Female </option> 
									
		</select>
                                    </div>
      </div>
      
      
          <div class="col-sm-6">
	
                                    		<div class="form-group">
                                        <label for="fname">E-mail</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['Email'];?>" id="fname" name="email" readonly>
                                    </div>
                                
      </div>
      
          <div class="col-sm-6">
	    <div class="form-group">
                                        <label for="fname">Mobile</label>
                                        <input type="text" class="form-control required" readonly value="<?php echo $profile['Mobile'];?>" id="fname" name="mobile" maxlength="128">
                                    </div>
      </div>
      
          <div class="col-sm-6">
	 	<div class="form-group">
                                        <label for="fname">Alternate Mobile</label>
                                        <input type="text" class="form-control required" VALUE="<?php echo $profile['AlternateMobile'];?>" id="fname" name="alternatemobile" maxlength="128">
                                    </div>
      </div>
	     <div class="col-sm-6">
	   <div class="form-group">
                                        <label for="fname">Native District</label>
                                        <select class="form-control" name="distric" required="">
									<option value="<?php echo $profile['AlternateMobile'];?>"><?php echo $profile['AlternateMobile'];?> </option>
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
	  
	    <div class="col-sm-6">
	 	<div class="form-group">
                                        <label for="fname">Pin Code</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['Pincode'];?>" id="fname" name="pincode" maxlength="128">
                                    </div>
      </div>
	  
	  
	    <div class="col-sm-6">
	 	   <div class="form-group">
                                        <label for="fname">Present Address</label>
                                        <textarea id="address_1" name="Present_Address" class="form-control irs-textarea" rows="4" value="<?php echo $profile['PresentAddress'];?>" placeholder="Present Address*" data-error="Message is ." required=""><?php echo $profile['PresentAddress'];?></textarea>
                                  </div>
      </div>  <div class="col-sm-6">
	 		<div class="form-group">
										<span><input type="checkbox" id="toshipping_checkbox"></span>
                                        <label for="fname">Permanent Address</label>
                                        <textarea id="shipping_address_1" name="Permanent_Address" class="form-control irs-textarea" value="<?php echo $profile['PermanentAddress'];?>" rows="4" placeholder="Permanent Address*" data-error="Message is ." required=""><?php echo $profile['PermanentAddress'];?></textarea>
                                    </div>
      </div>  
      
           <div class="col-sm-12">
	   <div class="form-group">
	       <label for="fname">Profile</label>
                                        <input type="file" class="form-control"  name="photo" maxlength="128">
</div></div>
	   
 <div class="col-sm-4">
	 	<div class="form-group">
                                        <label for="fname">MBBS College</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['MbbsCollege'];?>" id="fname" name="mbbscollege" maxlength="128">
                                    </div>
      </div>
	    <div class="col-sm-4">
	 	   <div class="form-group">
                                        <label for="fname">MBBS University</label>
                                       <input type="text" class="form-control required" value="<?php echo $profile['MbbsUniversity'];?>" id="fname" name="mbbsuniversity" maxlength="128">
                                    
                                    
                                </div>
      </div>
	  
	  
	    <div class="col-sm-4">
	 		<div class="form-group">
                                        <label for="fname">MBBS Passing Year</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['MbbsYear'];?>" id="fname" name="mbbsyear" maxlength="128">
                                    </div>
      </div>  
      <div class="col-sm-4">
	 	<div class="form-group">
                                        <label for="fname">PG College</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['PgCollege'];?>" id="fname" name="pgcollege" maxlength="128">
                                    </div>
      </div>
      <div class="col-sm-4">
	   <div class="form-group">
                                        <label for="fname">PG University</label>
                                       <input type="text" class="form-control required" value="<?php echo $profile['PgUniversity'];?>" id="fname" name="pguniversity" maxlength="128">
                                    
                                    
                                </div>
      </div> 
	
	<div class="col-md-4">
                                    	<div class="form-group">
                                        <label for="fname">PG Passing Year</label>
                                        <input type="text" class="form-control required" value="<?php echo $profile['PgYear'];?>" id="fname" name="pgyear" maxlength="128">
                                    </div>
                                </div>	
      </div>
	

 <div class="clearfix"></div>
      <div class="modal-footer text-center">
       
        <input type="submit" name="submit" value="Update" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->	

			 <div class="clearfix"></div><br>
						 
		<div class="box-header">
                        <h3 class="box-title">Family Photos</h3>
        </div><!-- /.box-header --><br>	<br>

<div class="row">
 <div class="form-group">
  <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#1</label>
                                        
								  <?php
					  if($familyphoto['pic1'] ==''){
					      ?>
					       <img id="image-preview212" style="height:100px; width:100px;    " src="http://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
					      <?php
						echo "No Image";  
					  }
					  else{?> <img id="image-preview221" src="http://tsos.co.in/drprofile/admin/uploads/DoctorFamilyPhotos/<?php echo $familyphoto['pic1'] ?>"style="width:100px;height:120px;PADDING: 0PX 0PX 7PX;">
					  <?php } ?>
								 
						<form method="POST" id="EditFamilypic1" action="<?= base_url().'EditFamilypic1/'.$familyphoto['id'].'/'.$familyphoto['pic1'].'/1' ?>" role="form" enctype="multipart/form-data">		
                        <input style="display:block;opacity: 0;position: absolute;" name="familypic1" id="pic1"  type="file" accept="image/jpeg, image/png">
                         
                         <a style="background:#bc3c3c;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" >UPDATE</a>
								 </form>
								 <script>
	document.getElementById("pic1").onchange = function() {
    document.getElementById("EditFamilypic1").submit();
                                             }                  
                                </script>
							
                                    </div>
                                   
 
   <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#2</label>
                                        
								    <?php
					  if($familyphoto['pic2'] ==''){
					      ?>
					        <img id="image-preview2" style="height:100px; width:100px;    padding: 0px 0px 3px;" src="http://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
					        <?php
						echo "No Image";  
					  }
					  else{?> <img id="image-preview211" src="http://tsos.co.in/drprofile/admin/uploads/DoctorFamilyPhotos/<?php echo $familyphoto['pic2'] ?>"style="width:100px;height:120px;PADDING: 0PX 0PX 7PX;">
					  <?php } ?>
								 
								<form method="POST" id="EditFamilypic2" action="<?= base_url().'EditFamilypic1/'.$familyphoto['id'].'/'.$familyphoto['pic2'].'/2' ?>" role="form" enctype="multipart/form-data">		
                        <input style="display:block;opacity: 0;position: absolute;" name="familypic2" id="pic2"  type="file" accept="image/jpeg, image/png">
                         
                         <a style="background:#bc3c3c;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" >UPDATE</a>
								 </form>
								 <script>
	document.getElementById("pic2").onchange = function() {
    document.getElementById("EditFamilypic2").submit();
                                             }                  
                                </script>
                                    </div>
	  <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#3</label>
                                        
								  
								 
								  <?php
					  if($familyphoto['pic3'] ==''){
					      ?>
					        <img id="image-preview2" style="height:100px; width:100px;    padding: 0px 0px 3px;" src="http://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
					        <?php
						echo "No Image";  
					  }
					  else{?> <img id="image-preview31" src="http://tsos.co.in/drprofile/admin/uploads/DoctorFamilyPhotos/<?php echo $familyphoto['pic3'] ?>"style="width:100px;height:120px;PADDING: 0PX 0PX 7PX;">
					  <?php } ?>
     	<form method="POST" id="EditFamilypic3" action="<?= base_url().'EditFamilypic1/'.$familyphoto['id'].'/'.$familyphoto['pic3'].'/3' ?>" role="form" enctype="multipart/form-data">		
                        <input style="display:block;opacity: 0;position: absolute;" name="familypic3" id="pic3"  type="file" accept="image/jpeg, image/png">
                         
                         <a style="background:#bc3c3c;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" >UPDATE</a>
								 </form>
								 <script>
	document.getElementById("pic3").onchange = function() {
    document.getElementById("EditFamilypic3").submit();
                                             }                  
                                </script>                  </div>
                                      <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#4</label>
                                        
								  
								 
								  <?php
					  if($familyphoto['pic4'] ==''){
					      ?>
					        <img id="image-preview2" style="height:100px; width:100px;    padding: 0px 0px 3px;" src="http://tsos.co.in/drprofile/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
					        <?php
						echo "No Image";  
					  }
					  else{?> <img  id="image-preview7" src="http://tsos.co.in/drprofile/admin/uploads/DoctorFamilyPhotos/<?php echo $familyphoto['pic4'] ?>"style="width:100px;height:120px;PADDING: 0PX 0PX 7PX;">
						  <?php } ?> 
                               

  <form method="POST" id="EditFamilypic4" action="<?= base_url().'EditFamilypic1/'.$familyphoto['id'].'/'.$familyphoto['pic4'].'/4' ?>" role="form" enctype="multipart/form-data">		
                        <input style="display:block;opacity: 0;position: absolute;" name="familypic4" id="pic4"  type="file" accept="image/jpeg, image/png">
                         
                         <a style="background:#bc3c3c;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" >UPDATE</a>
								 </form>
								 <script>
	document.getElementById("pic4").onchange = function() {
    document.getElementById("EditFamilypic4").submit();
                                             }                  
                                </script>  
                                </div>
					</div>
					
					
						
					</div>
<section class="home-content-top">
  <div class="">
    
    <!--our-quality-shadow-->
    <div class="clearfix"></div>
   
    <div class="tabbable-panel margin-tops4 ">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop  tabsetting">
          <li class="active"> <a href="#tab_default_1" data-toggle="tab"> Hobbies</a> </li>
          <li> <a href="#tab_default_2" data-toggle="tab"> Professional Details</a> </li>
          <li> <a href="#tab_default_3" data-toggle="tab"> Publication/presentations </a> </li>
          <li> <a href="#tab_default_4" data-toggle="tab"> Awards/Rewards</a> </li>
           </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane active fade in" id="tab_default_1">
                  <p>  <?php echo $profile['hobbies'];?></p>
                
               <a class="btn btn-warning" data-toggle="modal" data-target="<?php echo '#'.$profile['Memberid'];echo '1'; ?>" title="Edit Hobbies" href=""> Edit Hobbies <i class="fa fa-edit" aria-hidden="true"></i></a>
					       
					       
					   <div class="modal fade" id="<?php echo $profile['Memberid'];echo '1'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">(<?php echo $profile['Memberid'] ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'editHobbies/'.$profile['Memberid'] ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Hobbies</span></br>
         <textarea id="Publication" name="hobbies1" class="form-control irs-textarea" rows="4" placeholder="Please Enter your Hobbies" required=""><?php echo $profile['hobbies'];?></textarea>
      </div>
     
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Update Hobbies" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->   
                
                
                
                
                
                
                
                
                
                
                  
          </div>
          <div class="tab-pane fade" id="tab_default_2">
                     <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
                        <th>S.NO  </th>
					<th>Sector  </th>
					  <th>Role </th>
					  <th>Hospital/University/College </th>
					   <th>From year</th>
                      <th>To year </th>
                      <th>Edit </th>
                      <th>Delete </th>
                    </tr>
					 <?php
                    if(!empty($profession))
                    {$count1=1;
                        foreach($profession as $record1)
                        {
                    ?>
					<tr>
					 <td><?php echo $count1; ?></td>
					 <td><?php echo $record1->sector ?></td>
					  <td><?php echo $record1->role ?></td>
					  <td><?php echo $record1->hospital ?></td>
					  <td><?php echo $record1->fromyear ?></td>
					  <td><?php echo $record1->toyear ?></td> 
					   <td>
					       
					       <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record1->id;echo 'profession'; ?>" title="update profession details" href=""><i class="fa fa-edit" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $record1->id;echo 'profession'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record1->id ?>(<?php echo $record1->memberid ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'editdoctorprofession/'.$record1->id; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Sector</span></br>
        	<select class="form-control" name="Sector" >
        	                     
									<option value="<?php echo $record1->sector; ?>"><?php echo $record1->sector; ?></option>
									<option value="Govt" id="selectOpt1">Govt</option>
									<option value="Private" id="selectOpt2">Private </option> 
		</select>
      </div>
     
      <div class="modal-body">
	   <span>Role</span></br>
        	 <input type="text" class="form-control required" value="<?php echo $record1->role; ?>" id="Role1" name="Role" maxlength="128">
      </div>
       <div class="modal-body">
	   <span>Hospital/University/College</span></br>
         	 <input type="text" class="form-control required" value="<?php echo $record1->hospital; ?>" id="Form_year" name="hospital" maxlength="128">
      </div>
       <div class="modal-body">
	   <span>From year</span></br>
         <input type="text" class="form-control required" value="<?php echo $record1->fromyear; ?>" id="Form_year" name="fromyear" maxlength="128" placeholder="2018">
      </div>
       <div class="modal-body">
	   <span>To year</span></br>
         <input type="text" class="form-control required" value="<?php echo $record1->toyear; ?>" id="Form_year" name="toyear" maxlength="128" placeholder="2018">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Update" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
					   </td> 
					   <td>
					         <form method="POST" action="<?= base_url().'deleteprofessiondetails/'.$record1->id; ?>" role="form">
					       <input type="submit" name="delete" value="Delete" class="btn btn-primary">
					       </form>
					   </td> 
                    </tr>
				<?php
					$count1++;
                        }
                    }
                    ?>
				<tr>
				    <td colspan="7">
				        
				    </td>
				    <td>
				        
				        <a class="btn btn-warning" data-toggle="modal" data-target="<?php echo '#'.$profile['Memberid'];echo 'newprofession'; ?>" title="Add new Profession details" href="">New<i class="fa fa-plus" aria-hidden="true"></i></a>
					       
					       
					   <div class="modal fade" id="<?php echo $profile['Memberid'];echo 'newprofession'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">(<?php echo $profile['Memberid'] ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'Addnewprofessiondetails/'.$profile['Memberid'] ?>" role="form">
	  
	   <div class="modal-body">
	  <span>Sector</span></br>
        	<select class="form-control" name="newSector" required>
        	                     
									<option value="select">select</option>
									<option value="Govt" id="selectOpt1">Govt</option>
									<option value="Private" id="selectOpt2">Private </option> 
		</select>
      </div>
     
      <div class="modal-body">
	   <span>Role</span></br>
        	 <input type="text" class="form-control required" value="" id="Role1" name="newRole" maxlength="128" required>
      </div>
       <div class="modal-body">
	   <span>Hospital/University/College</span></br>
         	 <input type="text" class="form-control required" value="" id="Form_year" name="newhospital" maxlength="128" required>
      </div>
       <div class="modal-body">
	   <span>From year</span></br>
         <input type="text" class="form-control required" value="" id="Form_year" name="newfromyear" maxlength="128" placeholder="2018" required>
      </div>
       <div class="modal-body">
	   <span>To year</span></br>
         <input type="text" class="form-control required" value="" id="Form_year" name="newtoyear" maxlength="128" placeholder="2018" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Add" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
					       
					       
					       
					      
					    </td>
				</tr>
                   
                  </table><BR>
	</div>	  
									
                                
          </div>
          <div class="tab-pane fade" id="tab_default_3">
		  
		   <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>S.no  </th>
					  <th>Description of Publication/presentations </th>
					  <th>Year</th>
					   <th>Edit</th>
					   <th>Delete</th>
                    </tr>
				 <?php
                    if(!empty($publications))
                    {$count2=1;
                        foreach($publications as $record2)
                        {
                    ?>
					<tr>
					 <td><?php echo $count2; ?></td>
					 <td><?php echo $record2->publication ?></td>
					  <td><?php echo $record2->year ?></td>
					<td>
					    <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record2->id;echo 'publications'; ?>" title="update publications details" href=""><i class="fa fa-edit" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $record2->id;echo 'publications'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record2->id ?>(<?php echo $record2->memberid ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'editdoctorpublication/'.$record2->id; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Description of Publication/presentations</span></br>
        <textarea id="Publication" name="publication" class="form-control irs-textarea" rows="4" placeholder="Please Enter your Hobbies" required=""><?php echo $record2->publication;?></textarea>
      </div>
     
       <div class="modal-body">
	   <span>Year</span></br>
         <input type="text" class="form-control required" value="<?php echo $record2->year; ?>" id="Form_year" name="publicationyear" maxlength="128" placeholder="2018">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Update" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
					</td>
					<td>
					     <form method="POST" action="<?= base_url().'deletepublicationdetails/'.$record2->id; ?>" role="form">
					       <input type="submit" name="delete" value="Delete" class="btn btn-primary">
					       </form>
					</td>
                    </tr>
				<?php
					$count2++;
                        }
                    }
                    ?>
				<tr>
				    <td colspan="4">
				        
				    </td>
				    <td>
				        <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$profile['Memberid'];echo 'newpublications'; ?>" title="New publications details" href="">Add<i class="fa fa-plus" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $profile['Memberid'];echo 'newpublications'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">(<?php echo $profile['Memberid'] ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'newdoctorpublication/'.$profile['Memberid']; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Description of Publication/presentations</span></br>
        <textarea id="Publication" name="newpublication" class="form-control irs-textarea" rows="4" placeholder="Please Enter your New Description of Publication/presentations " required=""></textarea>
      </div>
     
       <div class="modal-body">
	   <span>Year</span></br>
         <input type="text" class="form-control required" value="" id="Form_year" name="newpublicationyear" maxlength="128" placeholder="2018">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Add" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->  
				    </td>
				</tr>
					
                   
                  </table><BR>
	</div>	
          
          </div>
          <div class="tab-pane fade" id="tab_default_4">
            <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>S.no  </th>
					  <th>Award name </th>
					  <th>Year</th>
					    <th>Edit</th>
					     <th>Delete</th>
                    </tr>
				
				 <?php
                    if(!empty($awards))
                    {$count3=1;
                        foreach($awards as $record3)
                        {
                    ?>
					<tr>
					 <td><?php echo $count3; ?></td>
					 <td><?php echo $record3->award ?></td>
					  <td><?php echo $record3->year ?></td>
					<td>
					    <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record3->id;echo 'awards'; ?>" title="update award details" href=""><i class="fa fa-edit" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $record3->id;echo 'awards'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record3->id ?>(<?php echo $record3->memberid ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'editdoctorawards/'.$record3->id; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Awards/Rewards</span></br>
        <textarea id="Publication" name="award" class="form-control irs-textarea" rows="4" placeholder="Please Enter your awards" required=""><?php echo $record3->award;?></textarea>
      </div>
     
       <div class="modal-body">
	   <span>Year</span></br>
         <input type="text" class="form-control required" value="<?php echo $record3->year; ?>" id="Form_year" name="awardsyear" maxlength="128" placeholder="2018">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Update" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->  
					</td>
					<td>
					     <form method="POST" action="<?= base_url().'deleteawarddetails/'.$record3->id; ?>" role="form">
					       <input type="submit" name="delete" value="Delete" class="btn btn-primary">
					       </form>
					</td>
                    </tr>
				<?php
					$count3++;
                        }
                    }
                    ?>
						<tr>
				    <td colspan="4">
				        
				    </td>
				    <td>
				        <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$profile['Memberid'];echo 'award'; ?>" title="New award details" href="">Add<i class="fa fa-plus" aria-hidden="true"></i></a>
					   
					   <div class="modal fade" id="<?php echo $profile['Memberid'];echo 'award'; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red">(<?php echo $profile['Memberid'] ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'newdoctoraward/'.$profile['Memberid']; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Awards/Rewards</span></br>
        <textarea id="Publication" name="newaward" class="form-control irs-textarea" rows="4" placeholder="Please Enter your New award " required=""></textarea>
      </div>
     
       <div class="modal-body">
	   <span>Year</span></br>
         <input type="text" class="form-control required" value="" id="Form_year" name="newawardyear" maxlength="128" placeholder="2018">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Add" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->  
				    </td>
				</tr>
                   
                  </table><BR>
	</div>	
          </div>
          <div class="tab-pane fade" id="tab_default_5">
            
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



















	

							
							
								
							
							
                            </div>			
                         
                           
                        </div><!-- /.box-body -->
    
                      
               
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
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-3">'+'<label>Sector #'+ counter + ' : </label>' +
	      '<select class="form-control"  name="Sector' + counter + 
	      '" ><option value="">- - Select Option - - </option><option value="Govt" id="selectOpt1">Govt</option><option value="Private" id="selectOpt2">Private </option></select>'+
		  '</div>'+'<div class="col-md-3">'+'<label>Role #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Role' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+
		  '<div class="col-md-3">'+'<label>Form year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Form_year' + counter + 
	      '" id="Form_year' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-3">'+'<label>To year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="To_year' + counter + 
	      '" id="To_year' + counter + '" value="" >'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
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
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv2' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Description of Publication/presentations #'+ counter + ' : </label>' +
	      '  <textarea  name="Publication'+ counter +'" id="Publication'+ counter +'" class="form-control irs-textarea" rows="4" placeholder="" data-error="Message is ." required="">'+'</textarea>'+'</div>'+
		  '<div class="col-md-12">'+'<label>Form year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Form_year' + counter + 
	      '" id="Form_year' + counter + '" value="" >'+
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
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv3' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Award name  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Award_name' + counter + 
	      '" id="Award_name' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-12">'+'<label>Year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Award_Year' + counter + 
	      '" id="Award_Year' + counter + '" value="" >'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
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
<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>