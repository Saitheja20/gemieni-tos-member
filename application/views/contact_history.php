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
        <i class="fa fa-users"></i> Contact
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
       
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    
					<h3 class="box-title">( <?php echo $userRecords['Full_Name'] ?> )</h3>
					<a href="<?php echo base_url(); ?>contact_view" target="_blank" style="    float: right;"> <button type="button" class="btn btn-danger">Back</button></a><a style="    float: right;">&nbsp;&nbsp;</a>
                  
						  
                    <div class="box-tools">
					
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					  <th>Contact Id</th>
					 
                      <td>: <?php echo $userRecords['cont_reg'] ?></td>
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
					  <th>Company name</th>
                      <td>: <?php echo $userRecords['Company_name']	 ?></td>
					 
					   <th>Designation</th>
                      <td>: <?php echo $userRecords['Designation']	 ?></td>
					 </tr>
					  <tr>
					 <th>Message</th>
                      <td>: <?php echo $userRecords['Message'] ?></td>
                    
					   <th>Register date</th>
                      <td>: <?php echo $userRecords['curr_date'] ?></td>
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
