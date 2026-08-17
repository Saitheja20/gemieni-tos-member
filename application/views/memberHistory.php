<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Member
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['fname'] ?> )</h3>
                    <a href="<?php echo base_url(); ?>allmembers" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
					
					
					<div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Membership</th>
					 
                      <td><?php echo $userRecords['membership'] ?></td>
                       <th>Member Id</th>
                      <td><?php echo $userRecords['memberid'] ?></td>
                      </tr>
                     <tr>
                       <th>Name</th>
					 
                      <td><?php echo $userRecords['fname'] ?></td>
                       <th>Father/Husband</th>
                      <td><?php echo $userRecords['father_husband'] ?></td>

                      </tr>
                      <tr>
                       <th>Age</th>
					 
                      <td><?php echo $userRecords['age'] ?></td>
                       <th>Gender</th>
                      <td><?php echo $userRecords['gender'] ?></td>

                      </tr>
				 <tr>
                       <th>DateofBirth</th>
					 
                      <td><?php echo $userRecords['dob'] ?></td>
                       <th>District</th>
                      <td><?php echo $userRecords['distric'] ?></td>

                      </tr>
                      	 <tr>
                       <th>Mobile</th>
					 
                      <td><?php echo $userRecords['Mobile'] ?></td>
                       <th>Email</th>
                      <td><?php echo $userRecords['email'] ?></td>

                      </tr>
                      </tr>
                      	 <tr>
                       <th>photo</th>
					 
                      <td>
                          
                          <?php
					  if($userRecords['photo'] ==''){
						echo "No Image";  
					  }
					  else{?> <img src="http://tsos.co.in/membership-form/uploads/photo/<?php echo $userRecords['photo'] ?>"style="width:100px;height:120px">
					  <?php } ?>
                          
                          
                          
                      </td>
                       <th>Signature</th>
                      <td>
                          
                           <?php
					  if($userRecords['sign'] ==''){
						echo "No Image";  
					  }
					  else{?> <img src="http://tsos.co.in/membership-form/uploads/sign/<?php echo $userRecords['sign'] ?>"style="width:100px;height:120px">
					  <?php } ?>
                          
                          
                          
                          </td>

                      </tr>
                      
                      
                      
                      
					  <tr>
					   
					  </tr>
					  <tr>
					  <th>Present Address</th>
                      <td><?php echo $userRecords['Present_Address'] ?></td>
				
					  <th>Permanent Address</th>
                      <td><?php echo $userRecords['Permanent_Address'] ?></td>
					  </tr>
					  <tr>
					   <th><div class="box-header">
                    
					<h3 class="box-title">( Academic details  )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr>
					 <tr>
					  <th>Qualification</th>
                      <td><?php echo $userRecords['Academic_qualification'] ?></td>
				
					  <th>MBBS / PG Year</th>
                      <td>
                         <?php
                         if($userRecords['mbbs_year']=='')
                         {
                            echo $userRecords['pg_dnbyear']; 
                         }
                         else
                         {
                             echo $userRecords['mbbs_year'];  
                         }
                         
                         ?>
                          
                          
                         
					  </tr>
				
				     	 <tr>
					  <th>MBBS Certificate</th>
                      <td>
                        <?php 
                        if(!$userRecords['mbbs_Certificate']=='')
                        {
                            
                            ?>
                            <a href="http://tsos.co.in/membership-form/uploads/mbbs/<?php echo $userRecords['mbbs_Certificate'] ;?>" class="urlImg" title="<?php echo $userRecords['mbbs_Certificate'];?>">
					         <i class="fa fa-cloud-download" aria-hidden="true"> </i>
					         </a>  
                            <?php
                        }
                        ?>
                        
                      </td>
				
					  <th> PG Certificate</th>
                      <td>
                      <?php
                       if(!$userRecords['Pg_Certificate']=='')
                        {
                            
                            ?>
                     
                      <a href="http://tsos.co.in/membership-form/uploads/mbbs/<?php echo $userRecords['Pg_Certificate'];?>" class="urlImg" title="<?php echo $userRecords['Pg_Certificate'];?>">
					         <i class="fa fa-cloud-download" aria-hidden="true"> </i>
					         </a>  
                     <?php
                        }
                        ?>
                     
                     
					  </td>
					  </tr>
				 <tr>
					  <th>PG Done Year</th>
                      <td><?php echo $userRecords['pg_dnbyear'] ?></td>
				
					  <th>Designation</th>
                      <td>
                       
                        <?php echo $userRecords['Designation'] ?>
                        </td>
				</tr>
				
				
					 <tr>
					   <th><div class="box-header">
                    
					<h3 class="box-title">( Payment details )</h3>
                    <div class="box-tools">
					
                    </div>
                </div></th>
					   <th></th>
					   </tr>
					  <tr>
					   <th>Amount</th>
                      <td>
					 
					  <?php if($userRecords['amount']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['amount'];
					  }
					  ?>
					  </td>
                    </tr>
					 <tr>
					   <th>Payment Status</th>
                      <td><?php if($userRecords['payment_status']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['payment_status'];
					  }
					  ?></td>
                    </tr>
					<tr>
					   <th>Transaction date</th>
                      <td>
					  <?php if($userRecords['payment_status']==""){
                        echo "NILL";
					  }else{
						  
						  echo $pay['curr_date'];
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
