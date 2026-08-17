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
        <i class="fa fa-users"></i> Abstract submission
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php 
        $Name=$userRecords['Chief_Author'];
					    
        echo $Name;?> )</h3>
					<a href="<?php echo base_url(); ?>Abstractsubmissionview" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
                  
					  
                    <div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					 <th>	Abstract id</th>
                      <td>: <?php  echo $userRecords['printno']; ?></td>
                      <th>	Abstract Submission To</th>
                      <td>: 
					    <?php
$papersession = $userRecords['papersession'];
$grand_rounds = $userRecords['grand_rounds'];
$poster_session = $userRecords['poster_session'];
$residents_only = $userRecords['residents_only'];
$video_session = $userRecords['video_session'];
$non_competitive = $userRecords['non_competitive'];
$Instruction_Course = $userRecords['Instruction_Course'];
$Skills_transfer_course = $userRecords['Skills_transfer_course'];
 
 if($papersession=='P.Ramchanders_Free_Paper_Session'){
	echo  "<b style='color:red'>P Ramchander Free Paper Session</b>";
 }
 
  if($grand_rounds=='V.V.Ramana_Rao_Grand_Rounds'){
	 echo "<b style='color:red'>V V Ramana Rao Grand Rounds</b>";
 }
 
  if($poster_session=='Manoj_Mathurs_Poster_Session'){
	 echo "<b style='color:red'>Manoj Mathur Poster Session</b>";
 }
  if($residents_only=='N_Subramanya_Reddys_Free_paper_Session_(Residents_only)'){
	 	 echo "<b style='color:red'>N Subramanya Reddy Free Paper Session for Residents</b>";
 }
  if($video_session=='Swarups_Video_Session'){
	echo "<b style='color:red'>Swarup Video Session</b>";
 }
  if($non_competitive=='Non_Competitive_paper_session'){
 echo "<b style='color:red'>Non-competitive Free Paper Session</b>";
 }
 
 if($Skills_transfer_course=='Skills_transfer_course'){
	 echo "<b style='color:red'>Skills Transfer Course</b>";
 }


 if($Instruction_Course=='Instruction_Course'){
		 echo "<b style='color:red'>Instruction Course</b>";
 }



?></td>				
		  
					   </tr>
					   <tr>
					   <th colspan="4">
					    <div class="box-header">
                        <h3 class="box-title">Chief Author Details</h3>
                    </div>
					</th>
					</tr>
					  <tr>
					  <th>Chief_Author</th>
                      <td>: <?php echo $userRecords['Chief_Author'] ?></td>
					 
					  <th>TOS_Membership_Number</th>
                      <td>: <?php echo $userRecords['TOS_Membership_Number'] ?></td>
					   </tr>
					  <tr>
					  <th>Address</th>
                      <td>: <?php echo $userRecords['address']	 ?></td>
					 
					   <th>	email	</th>
                      <td>: <?php echo $userRecords['email'] ?></td>
                     </tr>
                     <tr>
					  <th>Phone</th>
                      <td>: <?php echo $userRecords['phone']	 ?></td>
					 
					   <th>	Date of Birth	</th>
                      <td>: <?php echo $userRecords['dob'] ?></td>
                     </tr>
                     <tr>
					  <th colspan="2">Are you currently a postgraduate student or a resident in a DO/MS/MD/DNB Course</th>
                      <td colspan="2">: <?php echo $userRecords['postgraduate']	 ?></td>
					 
					 
                     </tr>
                     <tr>
					  <th colspan="2">Medical Council Registration No.</th>
                      <td colspan="2">: <?php echo $userRecords['councilno']	 ?></td>
					 
					 
                     </tr>
					  <tr>
					   <th colspan="4">
					   <div class="box-header">
                        <h3 class="box-title">Co Authors Details</h3>
                    </div>
					</th>
					</tr>
					  <tr>
					   <th>co_authors_name</th>
                      <td>: <?php echo $userRecords['co_authors_name'] ?></td>
                    
					   <th>membership_number</th>
                      <td>: <?php echo $userRecords['membership_number'] ?></td>
                    </tr>
					
					<?php
					if($userRecords['co_authors_name1']==""){
					}else{?>
					<tr>
					   <th>co_authors_name1</th>
                      <td>: <?php echo $userRecords['co_authors_name1'] ?></td>
                    
					   <th>membership_number1</th>
                      <td>: <?php echo $userRecords['membership_number1'] ?></td>
                    </tr>
					<?php } ?>
					
						<?php
					if($userRecords['co_authors_name2']==""){
					}else{?>
					<tr>
					   <th>	co_authors_name2</th>
                      <td>: <?php echo $userRecords['co_authors_name2'] ?></td>
                    
					   <th>	membership_number2</th>
                      <td>: <?php echo $userRecords['membership_number2'] ?></td>
                    </tr>
					<?php } ?>
						<?php
					if($userRecords['co_authors_name3']==""){
					}else{?>
					<tr>
					   <th>	co_authors_name3</th>
                      <td>: <?php echo $userRecords['co_authors_name3'] ?></td>
                    
					   <th>	membership_number3</th>
                      <td>: <?php echo $userRecords['membership_number3'] ?></td>
                    </tr>
					<?php } ?>
						<?php
					if($userRecords['co_authors_name4']==""){
					}else{?>
					<tr>
					   <th>	co_authors_name4</th>
                      <td>: <?php echo $userRecords['co_authors_name4'] ?></td>
                    
					   <th>	membership_number4</th>
                      <td>: <?php echo $userRecords['membership_number4'] ?></td>
                    </tr>
					<?php } ?>
						<?php
					if($userRecords['co_authors_name5']==""){
					}else{?>
						<tr>
					   <th>	co_authors_name5</th>
                      <td>: <?php echo $userRecords['co_authors_name5'] ?></td>
                    
					   <th>	membership_number5</th>
                      <td>: <?php echo $userRecords['membership_number5'] ?></td>
                    </tr>
					<?php } ?>
					<tr>
					   <th colspan="4">
					 <div class="box-header">
                        <h3 class="box-title">Abstract Details</h3>
                    </div>
					</th>
					</tr>
						<tr>
					   
					   <th colspan="1">	Abstract Title</th>
                      <td colspan="3">: <?php echo $userRecords['abstracttitle'] ?></td>
                    </tr>
					<tr>
					   
					   <th colspan="1">	Description</th>
                      <td colspan="3">: <?php echo $userRecords['description'] ?></td>
                    </tr>
					<tr>
					   <th colspan="4">
					 <div class="box-header">
                        <h3 class="box-title">Abstract Status</h3>
                    </div>
					</th>
					</tr>
					<tr>
					   <th>	status	</th>
                      <td>: <?php 
					   $satus=$userRecords['status'];
					   if($satus=="0"){
						   echo "Pending";
					   }else if($satus=="1"){
						   echo "Accepted";
					   }else{
						    echo "Rejected";
					   }
					   
					   ?></td>
                    
					   <th>Approval Date</th>
                      <td>: <?php if($userRecords['approveddate']==''){
                         echo "Approval Pending";
					  }else{
                      echo $userRecords['approveddate'];
					  }						  ?></td>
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
