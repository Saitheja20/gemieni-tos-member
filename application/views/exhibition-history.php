<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Exhibition
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['Full_Name'] ?> )</h3>
                    <a href="<?php echo base_url(); ?>exhibitionview" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
					
					<div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Exhibition Id</th>
					 
                      <td><?php echo $userRecords['exhibition_reg'] ?></td></tr>
                      <th>Name</th>
                      <td><?php echo $userRecords['Full_Name'] ?></td>					  
					  </tr>
					  <tr>
					   
					  </tr>
					  <tr>
					  <th>Mobile</th>
                      <td><?php echo $userRecords['Phone'] ?></td>
					  </tr>
					  <tr>
					  <th>Email</th>
                      <td><?php echo $userRecords['Email'] ?></td>
					  </tr>
					  <tr>
					  <th>Company name</th>
                      <td><?php echo $userRecords['Company_name']	 ?></td>
					  </tr>
					  <tr>
					   <th>Designation</th>
                      <td><?php echo $userRecords['Designation'] ?></td>
                    </tr>
					<tr>
					   <th>Brief Description</th>
                      <td><?php echo $userRecords['Brief_Description'] ?></td>
                    </tr>
					 <tr>
					   <th>Quotation</th>
                      <td><?php echo $userRecords['Quotation'] ?></td>
                    </tr>
					 <tr>
					   <th>Option</th>
                      <td><?php echo $userRecords['Option'] ?></td>
                    </tr>
					<tr><th>
					
					<div class="box-header">
                    
					<h3 class="box-title">( Payment Details )</h3>
                    <div class="box-tools">
					
                    </div>
					<th></th>
                </div>
                    </th></tr>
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
					   <th>Payment Mode</th>
                      <td><?php if($userRecords['paymentmode']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['paymentmode'];
					  }
					  ?></td>
                    </tr>
					 <tr>
					   <th>Payment Status</th>
                      <td><?php if($userRecords['status']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['status'];
					  }
					  ?></td>
                    </tr>
					<tr>
					   <th>Transaction date</th>
                      <td>
					  <?php if($userRecords['transdate']==""){
                        echo "NILL";
					  }else{
						  
						  echo $userRecords['transdate'];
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
