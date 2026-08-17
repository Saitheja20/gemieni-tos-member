<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css" />
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Event Ticket
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['name'] ?> )</h3>
                    <a href="<?php echo base_url(); ?>userListing" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
					
					
					<div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Member Id</th>
					 
                      <td><?php echo $userRecords['memberid'] ?></td></tr>
                      <th>Name</th>
                      <td><?php echo $userRecords['name'] ?></td>					  
					  </tr>
					  <tr>
					   
					  </tr>
					  <tr>
					  <th>Mobile</th>
                      <td><?php echo $userRecords['mobile'] ?></td>
					  </tr>
					  <tr>
					  <th>Email</th>
                      <td><?php echo $userRecords['email'] ?></td>
					  </tr>
					  <tr>
					  <th>Company name</th>
                      <td><?php echo $userRecords['companyname']	 ?></td>
					  </tr>
					  <tr>
					   <th>Address</th>
                      <td><?php echo $userRecords['address'] ?></td>
                    </tr>
					 <tr>
					   <th>Position</th>
                      <td><?php echo $userRecords['position'] ?></td>
                    </tr>
					<tr>
					   <th>Ticket type</th>
                      <td><?php $userRecords1['bookingtype'];
					  
    $rs=$userRecords1['bookingtype'];
    switch ($rs) {
        case 1:
            echo "EARLY BIRD OFFER";
            break;
        case 2:
            echo "STARTUP DELEGATE";
            break;
		case 3:
            echo "SUPER SAVER";
            break;
		case 4:
            echo "STARTUP PITCH";
            break;
			
        echo $rs; // The output should be: 0.7
    }





					  ?></td>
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
