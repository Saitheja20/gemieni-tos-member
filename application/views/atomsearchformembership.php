<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>

<style>

.red-tooltip + .tooltip > .tooltip-inner {background-color: #f00;}
.red-tooltip + .tooltip > .tooltip-arrow { border-bottom-color:#f00; }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Send Mail To Admin   
        <small></small><br>
      </h1>
    </section>
    <section class="content">
        <div class="row" style="margin-top: -41px;">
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
  
		   <div class="col-xs-2 text-right" style="float:right">
                <div class="form-group">
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>downloadallabstracts"><i class="fa fa-plus"></i> Download</a>-->
              
				
				</div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                 <br>
              <div class="box">
            
				<div class="col-sm-2"></div>
				<div class="col-sm-8">
				<form method="POST" action="<?= base_url().'AtomMembershiPaymentsearchdetails'; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Registerid (or) Mobile</span></br>
        <input id="textareaID" name="registerid" class="form-control" required>
      </div>
   
    
      
      
      <div class="modal-footer">
       
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
     </div>
     </div>
     <div class="col-sm-2"></div>
     
                <!-- /.box-body -->
               <div class="box-body ">
                  <table class="table table-hover">
                   
                    <?php
                    if(!empty($userRecords))
                    {   
				          $count=1;
                        foreach($userRecords as $record)
                        { 
                             $this->load->helper('text');
                             $Des=$record->email;
                             $email = character_limiter($Des,5);
                    ?>
                     <tr>
                         
                         <tr>
    <th>Register ID</th>
    <td><?php echo $record->register_id ?></td>

    <th>Amount</th>
    <td><?php echo $record->amt ?></td>
</tr>

<tr>
    <th>Name</th>
    <td><?php echo $record->full_name ?></td>

    <th>Email</th>
    <td><?php echo $record->Email ?></td>
</tr>

<tr>
    <th>Mobile</th>
    <td><?php echo $record->Mobile ?></td>

    <th>Bank Txn</th>
    <td><?php echo $record->bank_txn ?></td>
</tr>

<tr>
    <th>Status</th>
    <td><?php echo $record->status ?></td>

    <th>Date</th>
    <td><?php echo $record->date ?></td>
</tr>
				
       <!--               <th>Merchantid</th>-->
       <!--               <td><?php echo $record->Merchantid ?></td>-->
                      
       <!--               <th>Amount</th>-->
       <!--               	<td><?php echo $record->Amount ?></td>-->
       <!--               	</tr><tr>	-->
       <!--               <th class="">registerid</th>-->
       <!--               	<td><?php echo $record->registerid ?></td>-->
                      	
       <!--               <th class="">bank</th>-->
       <!--               	<td><?php echo $record->bank ?></td>-->
       <!--               	</tr><tr>	-->
       <!--               <th class="">name</th>-->
       <!--               	<td><?php echo $record->name ?></td>-->
                      	
       <!--               <th class="">email</th>-->
       <!--               	<td><?php echo $record->email ?></td>-->
       <!--               	</tr><tr>	-->
       <!--                <th class="">phone</th>-->
       <!--                	<td><?php echo $record->phone ?></td>-->
                       	
       <!--                <th class="">cardno</th>-->
       <!--                <td><?php echo $record->cardno ?></td>-->
       <!--                	</tr><tr>-->
       <!--                 <th class="">status</th>-->
       <!--                 <td><?php echo $record->status ?></td>-->
                        
       <!--             </tr>-->
       <!--               	<tr>-->
       <!--               	   <th>Txn_Date</th>-->
       <!--               	<td><?php echo $record->Txn_Date ?></td>-->
                      	
       <!--               <th>Bank_Name</th>-->
       <!--               	<td><?php echo $record->Bank_Name ?></td>-->
       <!--               		</tr><tr  style="color: #fff; background: #8BC34A;">-->
					  <!-- <th>Txn_Status</th>-->
					  <!-- 	<td><?php echo $record->Txn_Status ?></td>-->
					   	
					  <!--<th>Recon_Status</th>-->
					  <!--	<td><?php echo $record->Recon_Status ?></td>-->
					  <!--		</tr><tr>-->
					  <!--<th>Settlement_Date</th>-->
					  <!--	<td><?php echo $record->Settlement_Date ?></td>-->
					  	
       <!--              <th class="">card</th>-->
       <!--              	<td><?php echo $record->card ?></td>-->
       <!--              	</tr>-->
		          <tr style="background: indianred;"><th></th><th></th><th></th><th></th></tr>
                    <?php
					$count++;
                        }
                    }
                    ?>		<br>
                  </table>
                  
                </div><!-- /.box-body -->
                <div class="box-footer clearfix">
                    </div>
              </div><!-- /.box -->
            </div>
        </div>
    </section>
</div>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/common.js" charset="utf-8"></script>
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery('ul.pagination li a').click(function (e) {
            e.preventDefault();            
            var link = jQuery(this).get(0).href;            
            var value = link.substring(link.lastIndexOf('/') + 1);
            jQuery("#searchList").attr("action", baseURL + "userListing/" + value);
            jQuery("#searchList").submit();
        });
    });
</script>

<script>
$( document ).ready(function() { 
    

    pageSize = 20;
    pagesCount = $(".tab").length;
    var currentPage = 1;
    
    /////////// PREPARE NAV ///////////////
    var nav = '';
    var totalPages = Math.ceil(pagesCount / pageSize);
    for (var s=0; s<totalPages; s++){
        nav += '<li class="numeros"><a href="#">'+(s+1)+'</a></li>';
    }
    $(".pag_prev").after(nav);
    $(".numeros").first().addClass("active");
    //////////////////////////////////////

    showPage = function() {
        $(".tab").hide().each(function(n) {
            if (n >= pageSize * (currentPage - 1) && n < pageSize * currentPage)
                $(this).show();
        });
    }
    showPage();


    $(".pagination li.numeros").click(function() {
        $(".pagination li").removeClass("active");
        $(this).addClass("active");
        currentPage = parseInt($(this).text());
        showPage();
    });

    $(".pagination li.pag_prev").click(function() {
        if($(this).next().is('.active')) return;
        $('.numeros.active').removeClass('active').prev().addClass('active');
        currentPage = currentPage > 1 ? (currentPage-1) : 1;
        showPage();
    });

    $(".pagination li.pag_next").click(function() {
        if($(this).prev().is('.active')) return;
        $('.numeros.active').removeClass('active').next().addClass('active');
        currentPage = currentPage < totalPages ? (currentPage+1) : totalPages;
        showPage();
    });
});
</script>
<script>
$('#myModal').on('shown.bs.modal', function () {
    $('#textareaID').focus();
})
</script>
<script type="text/javascript">
function validate1()
{
     var r=confirm("Are you sure! if deligate attend the exhibition?")
    if (r==true)
      return true;
    else
      return false;
}

</script>
<script type="text/javascript">
function validate()
{
     var r=confirm("Are you sure! if deligate left the exhibition?")
    if (r==true)
      return true;
    else
      return false;
}

</script>
<script>
$(document).ready(function(){
    $("a").tooltip();
});
</script>