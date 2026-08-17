<style>

.red-tooltip + .tooltip > .tooltip-inner {background-color: #f00;}
.red-tooltip + .tooltip > .tooltip-arrow { border-bottom-color:#f00; }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Send Mail To All   
        <small>Members</small><br>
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
				<form method="POST" action="<?= base_url().'sendEmailToAll'; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Subject</span></br>
        <input id="textareaID" name="subject" class="form-control" required>
      </div>
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea id="textareaID" name="msg" class="form-control" required></textarea>
      </div>
    
      
      
      <div class="modal-footer">
       
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
     </div>
     </div>
     <div class="col-sm-2"></div>
     
                <!-- /.box-body -->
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