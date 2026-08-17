<style>

.red-tooltip + .tooltip > .tooltip-inner {background-color: #f00;}
.red-tooltip + .tooltip > .tooltip-arrow { border-bottom-color:#f00; }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Membership  
        <small>Details</small>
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
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>-->
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>#"><i class="fa fa-plus"></i> Download</a>
              
				
				</div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    <h3 class="box-title">All Waiting members</h3>
                    
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                    <tr>
					<th>S.no</th>
                      <th>Name</th>
                      <th>Mobile</th>
                      <th>Email</th>
                      <th>membership</th>
					   <th>PG Year : Joined</th>
					   <th>PG Year : completed</th>
					  <th>PG College</th>
					  <th>Certificate</th>
					  
					  
                     
                      <th class="text-center">Actions</th>
                    </tr>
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
                    <tr class="tab">
					<td><?php echo $count ?></td>
					<td><?php echo $record->fname ?></td>
                     
                      <td><?php echo $record->Mobile ?></td>
					   <td><?php echo $record->email ?></td>
					   <td><?php echo $record->memberid ?></td>
					    <td>
					        <?php 
					        echo $record->pg_joined;
					        
					        ?></td>
                     	 <td>
					        <?php 
					        echo $record->pg_dnbyear;
					        
					        ?></td>
					        <td><?php echo $record->lmwpg_college ?></td>
					         <td><?php if(!$record->Pg_Certificate==''){
					             ?>
					              <a href="http://tsos.co.in/membership-form/uploads/pg/<?php echo $record->Pg_Certificate;?>" class="urlImg" target="_blank" title="<?php echo $record->Pg_Certificate;?>">
					         <i class="fa fa-cloud-download" aria-hidden="true"> </i>
					         </a>
					             <?php
					         }
					         ?>
					            </td>
						  <td>
						      <?php if(!$record->Pg_Certificate==''){
					             ?>
					              <a class="btn btn-sm btn-primary" href="<?= base_url().'approveAsLifeMember/'.$record->id.'/'.$record->memberid; ?>" title="Approve" onclick="validate1()"><i class="fa fa-edit"></i></a>
						       
					             <?php
						      }
						      ?>
						      </td>
                    </tr>
                    <?php
					$count++;
                        }
                    }
                    ?>
                  </table>
                  
                </div><!-- /.box-body -->
                <div class="box-footer clearfix">
                    </div>
				 <nav class="text-center">
    <ul class="pagination">
        <li class="pag_prev">
            <a href="#" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>
        <li class="pag_next">
            <a href="#" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
    </ul>
</nav>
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
     var r=confirm("Are you sure! want to Approve?")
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