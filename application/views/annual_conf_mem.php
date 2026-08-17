<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i>Annual Conference Member
        <small>Details</small>
      </h1>
    </section>
    <section class="content">

        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">

					<h3 class="box-title">( <?php echo $userRecords['Name'] ?> )</h3>
                   
					<button type="button" onclick="history.back();"style="float: right;" class="btn btn-danger">Back</button><a style="    float: right;">&nbsp;&nbsp;</a>


					<div class="box-tools">

                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">


                    <tr>
					  <th>Mobile</th>

                      <td><?php echo $userRecords['Mobile'] ?></td>
                       <th>Registration Id</th>
                      <td><?php echo $userRecords['random_id'] ?></td>
                      </tr>
                     <tr>
                       <th>Name</th>

                      <td><?php echo $userRecords['Name'] ?></td>
                       <th>Email</th>
                      <td><?php echo $userRecords['Email'] ?></td>

                      </tr>
                      <tr>
                       <th>Address</th>

                      <td><?php echo $userRecords['Address'] ?></td>
                       <th>Accomany Delegate</th>
                      <td><?php echo $userRecords['Accompany_delegate'] ?></td>

                      </tr>
				 
                      
                      	 <tr>
                       <th>photo</th>

                      <td>

                          <?php
					  if($userRecords['Photograph'] ==''){
						echo "No Image";
					  }
					  else{?> <img src="https://tsos.co.in/toscon-2024/Registrations/uploads/reg/<?php echo $userRecords['Photograph'] ?>"style="width:100px;height:120px">
					  <?php } ?>



                      </td>
                      <td></td>

                      </tr>
					<tr>
					   <th><div class="box-header">

					<h3 class="box-title">(Delegates List)</h3>
                    <div class="box-tools">

                    </div>
                </div></th>
					   <th></th>
					   </tr>
					<tr>
					   <th>Delegate </th>
                      <td>

					  <?php echo ($userRecords['Delegate']=="")?"":$userRecords['Delegate']; 
							echo ($userRecords['Delegate1']=="")?"":' ,'.$userRecords['Delegate1'];	
							echo ($userRecords['Delegate2']=="")?"":' ,'.$userRecords['Delegate2'];							
					  ?>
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

					  <?php echo ($userRecords['Amount']=="")?"NILL":$userRecords['Amount']; ?>
					  </td>
                    </tr>
					 <tr>
					   <th>Payment Status</th>
                      <td><?php echo ($userRecords['payment_status']=='YES')?"Paid":"Yet To Pay"; ?></td>
                    </tr>
					<tr>
					   <th>Transaction date</th>
                      <td>
					  <?php echo ($userRecords['payment_status']=='0')?'':$userRecords['curr_date'];?></td>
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
