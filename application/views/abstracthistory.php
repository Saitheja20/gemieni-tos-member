<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> <?php 
        $Name=$userRecords1['Name'];
					     $lastname=$userRecords1['lastname'];
					     $fullname=$Name." ".$lastname;
        echo $fullname;?>
        <small>Details</small>
      </h1>
       <a href="<?php echo base_url(); ?>allabstracts" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
               
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                      <?php
                       if($userRecords['mnnumber']=='NO')
					  {
					     $Name=$userRecords1['Name'];
					     $lastname=$userRecords1['lastname'];
					     $fullname=$Name." ".$lastname;
                      ?>
                 <tr>
                     <th colspan="4">
                          <div class="box-header">
                    
					<h3 class="box-title">Abstract Sent By</h3>
                   
					
					
					<div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                     </th>
                    
                 </tr>
                
                   <tr>
                       <th>Name</th>
                       <td><?php echo $fullname;?></td> 
                       <th>Email</th>
                       <td><?php echo $userRecords1['email'];?></td>
                   </tr>
                   <tr>
                       <th>Mobile</th>
                       <td><?php echo $userRecords1['mobile'];?></td> 
                       <th>City</th>
                       <td><?php echo $userRecords1['City'];?></td>
                   </tr>
                    <?php
					  }
					  ?>
                    <tr>
					  <th>Abstract Submission Sent for</th>
					 
                      <td style="color: red;font-weight: bold;">
					  <?php 
					  if(!$userRecords['papersession']=='')
					  {
						 echo  "P Ramchander Free Paper Session";
					  }
					  if(!$userRecords['grand_rounds']=='')
					  {
						 echo "V V Ramana Rao Grand Rounds";
					  }
					  if(!$userRecords['poster_session']=='')
					  {
						  echo "Manoj Mathur Poster Session";
					  }
					  if(!$userRecords['residents_only']=='')
					  {
						 echo "N Subramanya Reddy Free Paper Session for Residents";
					  }
					  if(!$userRecords['video_session']=='')
					  {
						  echo "Swarup Video Session";
					  }
					  if(!$userRecords['non_competitive']=='')
					  {
						echo "Non-competitive Free Paper Session";
					  }
					  if(!$userRecords['Instruction_Course']=='')
					  {
						 	echo "Instruction Course";
					  }
					  if(!$userRecords['Skills_transfer_course']=='')
					  {
						echo "Skills Transfer Course";
					  }
					  
					  ?>
					   </tr>
					   <tr>
					   <th colspan="4"><div class="box-header">
                    
					<h3 class="box-title">( Author / Instructor Information )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr>
					 
					 
					
                     <tr>
					  <th>Chief_Author</th>
                      <td><?php echo $userRecords['Chief_Author'] ?></td>
                     
                       <th>Membership Number</th>
					 
                      <td><?php echo $userRecords['TOS_Membership_Number'] ?></td>
					
                      
					  
                      </tr>
                     
				 <tr>
                       <th>address</th>
					 
                      <td><?php echo $userRecords['address'] ?></td>
                       <th>Phone</th>
                      <td><?php echo $userRecords['phone'] ?></td>

                      </tr>
                      	 <tr>
                       <th>Email</th>
					 
                      <td><?php echo $userRecords['email'] ?></td>
                      <th>DateOfBirth</th>
					 
                      <td><?php echo $userRecords['dob'] ?></td>

                      </tr>
					    <tr>
                       <th colspan="2">Are you currently a postgraduate student or a resident in a DO/MS/MD/DNB Course</th>
					 
                      <td colspan="2"><?php echo $userRecords['postgraduate'] ?></td>
                      

                      </tr>
					  <?php if($userRecords['postgraduate']=='YES'){?> 
					  <tr>
                       <th>Name of the college</th>
					 
                      <td><?php echo $userRecords['pgCollegeName'] ?></td>
                      <th>currently which  Year of PG</th>
					 
                      <td><?php echo $userRecords['pgyear'] ?></td>

                      </tr>
					  <?php } ?>
					                       <tr>
					  <th colspan="2">Medical Council Registration No.</th>
                      <td colspan="2">: <?php echo $userRecords['councilno']	 ?></td>
					 
					 
                     </tr>
					   <tr>
					   <th colspan="4"><div class="box-header">
                    
					<h3 class="box-title">( Co-Authors / Co-Instructors )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr>
					  <tr>
                      
                       <th>1.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number'] ?></td>
                      </tr>
					  <tr>
                      
                       <th>2.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name1'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number1'] ?></td>
                      </tr>
					  <tr>
                      
                       <th>3.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name2'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number2'] ?></td>
                      </tr>
					  <tr>
                      
                       <th>4.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name3'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number3'] ?></td>
                      </tr>
					  <tr>
                      
                       <th>5.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name4'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number4'] ?></td>
                      </tr>
					  <tr>
                      
                       <th>6.co-authors-name</th>
                      <td><?php echo $userRecords['co_authors_name5'] ?></td>
                      <th>Membership-number</th>
					 
                      <td><?php echo $userRecords['membership_number5'] ?></td>
                      </tr>
                     
                      <tr>
					   <th colspan="4"><div class="box-header">
                    
					<h3 class="box-title">( Abstract Details )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr> 
				
					    
					  <tr>
					   <th colspan="1">Abstract Title</th>
                      <td colspan="3">
					 
					  <?php echo $userRecords['abstracttitle'];
                       
					  ?>
					  </td>
                    </tr>
                      
					  <tr>
					   <th colspan="1">Abstract Description</th>
                      <td colspan="3">
					 
					  <?php echo $userRecords['description'];
                       
					  ?>
					  </td>
                    </tr> 
                    <?php if(!$userRecords['video_session']=='')
					  {
						  ?>
					<tr>
					   <th colspan="1">Link of Video Session</th>
                      <td colspan="3">
					 <a href="<?php echo $userRecords['sessionlink'];?>" target="_blank"><?php echo $userRecords['sessionlink'];?></a>
					  
					  </td>
                    </tr> 	  
						  <?php
					  } ?>
                    <tr>
					   <th colspan="1">Abstract Sent Date</th>
                      <td colspan="3">
					 
					  <?php echo $userRecords['curr_time'];
                       
					  ?>
					  </td>
                    </tr>
					  
				
				
					 <tr>
					   <th colspan="4"><div class="box-header">
                    
					<h3 class="box-title">( Approve Details )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr>
				
					   
					   
					   
					  <tr>
					   <th>Approved</th>
                      <td>
					 
					  <?php if($userRecords['status']=="1"){
                        echo "Approved";
					  }
					  elseif($userRecords['status']=="-1")
					  {
						  
						  echo "Rejected";
					  }
					  else
					  {
						  
						  echo "Not Approved";
					  }
					  ?>
					  </td>
                    </tr>
					 <tr>
					   <th>Approved Date</th>
                      <td><?php if($userRecords['approveddate']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['approveddate'];
					  }
					  ?></td>
                    </tr>
					
					
                   
                  </table>
                  
                </div><!-- /.box-body -->
                <div class="box-footer clearfix">
                      </div>
              </div><!-- /.box -->
            </div>
        </div>
    </section>
</div>
<script src="<?php echo base_url(); ?>assets/plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery('ul.pagination li a').click(function (e) {
            e.preventDefault();            
            var link = jQuery(this).get(0).href;
            jQuery("#searchList").attr("action", link);
            jQuery("#searchList").submit();
        });

        jQuery('.datepicker').datepicker({
          autoclose: true,
          format : "dd-mm-yyyy"
        });
    });
</script>
