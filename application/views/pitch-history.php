<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Pitch
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['Full_Name'] ?> )</h3>
                    <a href="<?php echo base_url(); ?>pitchview" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
					
					<div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Pitch Id</th>
					 
                      <td>: <?php echo $userRecords['pitch_regid'] ?></td>
                      <th>Name</th>
                      <td>: <?php echo $userRecords['Full_Name'] ?></td>					  
					   </tr>
					  <tr>
					  <th>Mobile</th>
                      <td>: <?php echo $userRecords['Phone'] ?></td>
					 
					  <th>Email</th>
                      <td>: <?php echo $userRecords['Email'] ?></td>
					   </tr>
					  <tr>
					  <th>Company Product name</th>
                      <td>: <?php echo $userRecords['Company_Product_name']	 ?></td>
					 
					   <th>Company product website	</th>
                      <td>: <?php echo $userRecords['Company_product_website'] ?></td>
                     </tr>
					  <tr>
					   <th>One sentence pitch? GO!</th>
                      <td>: <?php echo $userRecords['one_sentence'] ?></td>
                    
					   <th>revenue model</th>
                      <td>: <?php echo $userRecords['revenue_model'] ?></td>
                    </tr>
					 <tr>
					   <th>Main competitors</th>
                      <td>: <?php echo $userRecords['Main_competitors'] ?></td>
                   
					   <th>Amount of investment sought</th>
                      <td>: <?php echo $userRecords['Amount_investment'] ?></td>
                     </tr>
					<tr>
					   <th>pitch video Url</th>
                      <td>: <?php echo $userRecords['video_Url'] ?></td>
                    
					   <th>Pitch Desk</th>
                      <td>: <a href="http://weasummit.org/uploads/images/<?php echo $userRecords['Pitch_Desk'] ?>" target="_blank" > <i class="fa fa-download fa-lg" aria-hidden="true"></i></a></td>
                    </tr>
					<tr>
					   <th>investment round</th>
                      <td>: <?php echo $userRecords['Legal_Structure'] ?></td>
                    
					   <th>Name and designation of the management team</th>
                      <td>: <?php echo $userRecords['Name_designation'] ?></td>
                    </tr>
					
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
