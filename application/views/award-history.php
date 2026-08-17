<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<style>
.table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td {
    border-top: 1px solid #f4f4f4;
    width: 25%;
    text-align: justify;
}
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Award
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['Full_Name'] ?> )</h3>
					<a href="<?php echo base_url(); ?>awardhview" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
                  
					<a href="http://weasummit.org/uploads/award/<?php echo $userRecords['photo'] ?>" target="_blank" style="    float: right;"> <button type="button" class="btn btn-success">Download Profile</button></a>
					  
                    <div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Award Id</th>
					 
                      <td>: <?php echo $userRecords['awradreg_id'] ?></td>
                      <th>Name</th>
                      <td>: <?php echo $userRecords['Full_Name'] ?></td>					  
					   </tr>
					  <tr>
					  <th>Mobile</th>
                      <td>: <?php echo $userRecords['Contact'] ?></td>
					 
					  <th>Email</th>
                      <td>: <?php echo $userRecords['Email'] ?></td>
					   </tr>
					  <tr>
					  <th>Award Category</th>
                      <td>: <?php echo $userRecords['Award_Category']	 ?></td>
					 
					   <th>Salutation	</th>
                      <td>: <?php echo $userRecords['Salutation'] ?></td>
                     </tr>
					  <tr>
					   <th>Dob</th>
                      <td>: <?php echo $userRecords['Dob'] ?></td>
                    
					   <th>Designation</th>
                      <td>: <?php echo $userRecords['Designation'] ?></td>
                    </tr>
					 <tr>
					   <th>Photo</th>
                        <td>: <?php
					  if($userRecords['profile'] ==''){
						echo "No Image";  
					  }
					  else{?> <img src="http://weasummit.org/uploads/award_photo/<?php echo $userRecords['profile'] ?>"style="width:100px;height:120px">
					  <?php } ?>
					   </td>
					   <th>Official Address</th>
                      <td>: <?php echo $userRecords['address'] ?></td>
                   
					  
                     </tr>
					 <?php 
					  $this->load->helper('date');
					  $curr_date=$userRecords['curr_date'];
					  $curr_date1 = nice_date($curr_date, 'dmy').'<br>';
					  $change_date = '31-07-18';
                      $updated_date = nice_date($change_date, 'dmy');
					 if($updated_date > $curr_date1 or $change_date <= $curr_date   ){
						
						 ?>
					<tr>
					   <th>Website Address</th>
                      <td>: <?php echo $userRecords['Website_Address'] ?></td>
                     <th>WHAT IGNITED A SPARK TO START A NEW BUSINESS VENTURE OR MAKING A MAJOR CHANGE IN THE EXISTING BUSINESS?</th>
                      <td>: <?php echo $userRecords['start_new_business41'] ?></td>
                    
					    </tr>
					<tr>
					   <th>	WHAT WERE SOME OF THE CHALLENGES THAT YOU FACED DURING YOUR ENTREPRENEURIAL JOURNEY? WHAT WERE SOME OF THE BIGGEST BREAKTHROUGH AND ACHIEVEMENTS YOU FACED AS AN ENTREPRENEUR?</th>
                      <td>: <?php echo $userRecords['achievements_entrepreneur5'] ?></td>
                    
					   <th>NO. OF EMPLOYEES</th>
                      <td>: <?php echo $userRecords['No_of_employees6'] ?></td>
                    </tr>
					
						<tr>
					   <th>	COMPANIES VISION AND MISSION</th>
                      <td>: <?php echo $userRecords['vision_mission7'] ?></td>
                    
					   <th>ABOUT THE COMPANY -HERE YOU CAN INCLUDE AN OVERVIEW OF WHAT THE COMPANY DOES – PRODUCTS AND SERVICES OFFERED, UNIQUE SELLING POINTS OF THE COMPANY.</th>
                      <td>: <?php echo $userRecords['Company_overview8'] ?></td>
                    </tr>
					
					<tr>
					   <th>WHERE DO YOU SEE YOUR COMPANY IN THE NEXT 5 YEARS? WHAT ARE THE PLANS TO GROW THE COMPANY? HOW DO YOU MOTIVATE YOUR EMPLOYEES TO SHARE YOUR VISION? WHAT STEPS HAVE YOU TAKEN TO BUILD YOUR TALENT POOL?</th>
                      <td>: <?php echo $userRecords['company_next9'] ?></td>
                    
					   <th>HAS THERE BEEN ANY PRODUCT / SERVICE INNOVATION IN THE COMPANY? HAS THERE BEEN ANY BUSINESS SYSTEMS INNOVATION TO CONSTANTLY IMPROVE THE ORGANIZATION’S WORK PROCESSES? (SEARCH FOR NEW WAYS TO IMPROVE TECHNOLOGY / SYSTEMS / BUSINESS STRUCTURE ETC.) HOW DO YOU INCULCATE INNOVATION IN YOUR ORGANIZATION?</th>
                      <td>: <?php echo $userRecords['innovation_organization10'] ?></td>
                    </tr>
					
					
					<tr>
					   <th>	WHAT ARE SOME MEASURES TAKEN TO IMPROVE PRODUCTIVITY IN THE COMPANY (PROCESS/OPERATIONS / TRAINING / TECHNOLOGY INVESTMENT)? ARE THERE STEPS TAKEN TO TRAIN YOUR EMPLOYEES TO KEEP THEM PRODUCTIVE AND RELEVANT?</th>
                      <td>: <?php echo $userRecords['improve_productivity11'] ?></td>
                    
					   <th>Register date</th>
                      <td>: <?php echo $userRecords['curr_date'] ?></td>
                    </tr>
					 <?php } 
					 
					  /*Naari udyamita Puraskar*/
					   $this->load->helper('date');
					   $curr_date=$userRecords['curr_date'];
					   $curr_date1 = nice_date($curr_date, 'dmy').'<br>';
					   $change_date = '31-07-18';
                       $updated_date = nice_date($change_date, 'dmy');
					   if($userRecords['Award_Category']=='Naari udyamita Puraskar' and $updated_date < $curr_date1 ){
						
						 ?>
					<tr>
					   <th>Website Address</th>
                      <td>: <?php echo $userRecords['Website_Address'] ?></td>
                     <th>WHAT IGNITED A SPARK TO START A NEW BUSINESS VENTURE OR MAKING A MAJOR CHANGE IN THE EXISTING BUSINESS?</th>
                      <td>: <?php echo $userRecords['start_new_business41'] ?></td>
                    
					    </tr>
					<tr>
					   <th>	WHAT WERE SOME OF THE CHALLENGES THAT YOU FACED DURING YOUR ENTREPRENEURIAL JOURNEY? WHAT WERE SOME OF THE BIGGEST BREAKTHROUGH AND ACHIEVEMENTS YOU FACED AS AN ENTREPRENEUR?</th>
                      <td>: <?php echo $userRecords['achievements_entrepreneur5'] ?></td>
                    
					   <th>NO. OF EMPLOYEES</th>
                      <td>: <?php echo $userRecords['No_of_employees6'] ?></td>
                    </tr>
					
						<tr>
					   <th>	COMPANIES VISION AND MISSION</th>
                      <td>: <?php echo $userRecords['vision_mission7'] ?></td>
                    
					   <th>ABOUT THE COMPANY -HERE YOU CAN INCLUDE AN OVERVIEW OF WHAT THE COMPANY DOES – PRODUCTS AND SERVICES OFFERED, UNIQUE SELLING POINTS OF THE COMPANY.</th>
                      <td>: <?php echo $userRecords['Company_overview8'] ?></td>
                    </tr>
					
					<tr>
					   <th>WHERE DO YOU SEE YOUR COMPANY IN THE NEXT 5 YEARS? WHAT ARE THE PLANS TO GROW THE COMPANY? HOW DO YOU MOTIVATE YOUR EMPLOYEES TO SHARE YOUR VISION? WHAT STEPS HAVE YOU TAKEN TO BUILD YOUR TALENT POOL?</th>
                      <td>: <?php echo $userRecords['company_next9'] ?></td>
                    
					   <th>HAS THERE BEEN ANY PRODUCT / SERVICE INNOVATION IN THE COMPANY? HAS THERE BEEN ANY BUSINESS SYSTEMS INNOVATION TO CONSTANTLY IMPROVE THE ORGANIZATION’S WORK PROCESSES? (SEARCH FOR NEW WAYS TO IMPROVE TECHNOLOGY / SYSTEMS / BUSINESS STRUCTURE ETC.) HOW DO YOU INCULCATE INNOVATION IN YOUR ORGANIZATION?</th>
                      <td>: <?php echo $userRecords['innovation_organization10'] ?></td>
                    </tr>
					
					
					<tr>
					   <th>	WHAT ARE SOME MEASURES TAKEN TO IMPROVE PRODUCTIVITY IN THE COMPANY (PROCESS/OPERATIONS / TRAINING / TECHNOLOGY INVESTMENT)? ARE THERE STEPS TAKEN TO TRAIN YOUR EMPLOYEES TO KEEP THEM PRODUCTIVE AND RELEVANT?</th>
                      <td>: <?php echo $userRecords['improve_productivity11'] ?></td>
                    
					   <th>Register date</th>
                      <td>: <?php echo $userRecords['curr_date'] ?></td>
                    </tr>
					 <?php }  
					 
					 
					  /*NAARI PARATIBHA PURASKAR*/
					  $this->load->helper('date');
					  $curr_date=$userRecords['curr_date'];
					  $curr_date1 = nice_date($curr_date, 'dmy');
					  $change_date = '31-07-18';
                      $updated_date = nice_date($change_date, 'dmy');
					 if($userRecords['Award_Category']=='Naari Pratibha Puaraskar' and $updated_date < $curr_date1 ){
						 
						 ?>
						 <tr>
					   <th>	Organisation</th>
                      <td>: <?php echo $userRecords['Company_Name'] ?></td>
                    
					   <th>Website Address</th>
                      <td>: <?php echo $userRecords['Website_Address'] ?></td>
                    </tr>
					 <tr>
					   <th>	Type of Entity</th>
                      <td>: <?php echo $userRecords['Entity'] ?></td>
                    
					   <th>Area/ Skill</th>
                      <td>: <?php echo $userRecords['skill'] ?></td>
                    </tr>
					
					<tr>
					   <th>	Tell us why you deserve this award?</th>
                      <td>: <?php echo $userRecords['why_deserve'] ?></td>
                    
					   <th>Please Share the milestones of your journey</th>
                      <td>: <?php echo $userRecords['milestones'] ?></td>
                    </tr>
						<tr>
					   <th>	Achievements</th>
                      <td>: <?php echo $userRecords['Achievements'] ?></td>
                    
					   <th>Other recognitions and awards</th>
                      <td>: <?php echo $userRecords['recognitions'] ?></td>
                    </tr>
					<tr>
					<th> register date</th>
                      <td>: <?php echo $userRecords['curr_date'] ?></td>
                 
					</tr>
						<?php } 
						
						/*Naari Chetna Puraskar*/
					  $this->load->helper('date');
					  $curr_date=$userRecords['curr_date'];
					  $curr_date1 = nice_date($curr_date, 'dmy');
					  $change_date = '31-07-18';
                      $updated_date = nice_date($change_date, 'dmy');
					 if($userRecords['Award_Category']=='Naari Chetna Puraskar' and $updated_date < $curr_date1 ){
						 
						 ?>
						 <tr>
					   <th>	Organisation</th>
                      <td>: <?php echo $userRecords['Company_Name'] ?></td>
                    
					   <th>Website Address</th>
                      <td>: <?php echo $userRecords['Website_Address'] ?></td>
                    </tr>
					 <tr>
					   <th>	Type of Entity</th>
                      <td>: <?php echo $userRecords['Entity'] ?></td>
                    
					   <th>No. of beneficiaries</th>
                      <td>: <?php echo $userRecords['beneficiaries'] ?></td>
                    </tr>
					
					<tr>
					   <th>	Social Issues you are addressing through your projects</th>
                      <td>: <?php echo $userRecords['social_issue'] ?></td>
                    
					   <th> Tell us why you deserve this award?</th>
                      <td>: <?php echo $userRecords['why_deserve'] ?></td>
                    </tr>
						<tr>
					   <th>	Please Share the milestones of your journey</th>
                      <td>: <?php echo $userRecords['milestones'] ?></td>
                    
					   <th> What is the impact made by you</th>
                      <td>: <?php echo $userRecords['impact_made'] ?></td>
					   </tr>
					<tr>
					<th> Organisation profile</th>
                      <td>:  <a href="http://weasummit.org/uploads/award_orgprofile/<?php echo $userRecords['org_profile'] ?>" target="_blank" > <i class="fa fa-download fa-lg" aria-hidden="true"></i></a></td>
					  <th> register date</th>
                      <td>: <?php echo $userRecords['curr_date'] ?></td>
                    </tr>
						<?php } ?> 
					<tr>
					<th>
					
					  <div class="box-header">
                      <h3 class="box-title">( Payment Details )</h3>
                       <div class="box-tools">
					
                    </div>
				    </div>
                    </th>
					<th></th>
					<th></th>
					<th></th>
					</tr>
					  <tr>
					   <th>Amount</th>
                      <td>:
					 
					  <?php if($userRecords['amount']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['amount'];
					  }
					  ?>
					  </td>
					  <th>Payment Mode</th>
                      <td>: <?php if($userRecords['paymentmode']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['paymentmode'];
					  }
					  ?></td>
                    </tr>
					 
					 <tr>
					   <th>Payment Status</th>
                      <td>: <?php if($userRecords['status']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['status'];
					  }
					  ?></td>
                   
					   <th>Transaction date</th>
                      <td>:
					  <?php if($userRecords['transactiondate']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['transactiondate'];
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
