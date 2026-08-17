<style>

.red-tooltip + .tooltip > .tooltip-inner {background-color: #f00;}
.red-tooltip + .tooltip > .tooltip-arrow { border-bottom-color:#f00; }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Abstract Registration  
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
  
		  <!-- <div class="col-xs-2 text-right" style="float:right">-->
    <!--            <div class="form-group">-->
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>-->
    <!--                <a class="btn btn-primary" href="<?php echo base_url(); ?>downloadallabstracts"><i class="fa fa-plus"></i> Download</a>-->
    <!--               <a class="btn btn-primary" href="<?php echo base_url(); ?>downloaddailyabstracts"><i class="fa fa-plus"></i> Daily Abstracts Download</a>-->
				
				<!--</div>-->
    <!--        </div>-->
    
        <div class="col-xs-12 text-right">
            <a class="btn btn-primary" href="<?php echo base_url(); ?>downloadallabstracts">
                <i class="fa fa-plus"></i> Download
            </a>
            <a class="btn btn-primary" href="<?php echo base_url(); ?>downloaddailyabstracts">
                <i class="fa fa-plus"></i> Daily Abstracts Download
            </a>
        </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    <h3 class="box-title">This Year Sender List</h3>
                    <div class="box-tools">
                        <form action="<?php echo base_url() ?>allabstracts" method="POST" id="searchList">
                            <div class="input-group">
                              <input type="text" name="searchText" value="<?php echo $searchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search"/>
                              <div class="input-group-btn">
                                <button class="btn btn-sm btn-default searchList"><i class="fa fa-search"></i></button>
                              </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                    <tr>
                        	<th>S.NO</th>
					<th>Abstract Id</th>
                      <th>Chief Author</th>
                      <th>Abstract Sent By(Email)</th>
                      <th>Submitted To</th>
                     
                    
					  <th>Submitted Date</th>
					 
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
					<td><?php echo $record->printno ?></td>
					<td><?php echo $record->Chief_Author ?></td>
                     
                      <td><?php echo $record->email_officer ?></td>
                     	<td>
						
			<?php
			if(!$record->papersession == "")
			{
				
			echo  "P Ramchander Free Paper Session";
			}
			if(!$record->grand_rounds == "")
			{
				
			 echo "V V Ramana Rao Grand Rounds";
			}
			
			if(!$record->poster_session == "")
			{
				
			echo "Manoj Mathur Poster Session";
			}
			
			if(!$record->residents_only == "")
			{
				
			echo "N Subramanya Reddy Free Paper Session for Residents";
			}
			
			if(!$record->video_session == "")
			{
				
				 echo "Swarup Video Session";
			}
			
			if(!$record->non_competitive == "")
			{
				
			echo "Non-competitive Free Paper Session";
			}
			
			if(!$record->Instruction_Course == "")
			{
				
				echo "Instruction Course";
			}
			
			if(!$record->Skills_transfer_course == "")
			{
				
					echo "Skills Transfer Course";
			}
		
			
			
			?>
			
			</td>
            
                     
                      <td>
					  <?php echo $record->curr_date;?>
					  </td>
					  
					 
					   <?php 
					if($record->status == '1')
					{
							echo '<td><span class="label label-success">Approved</span> <!--<a href="reply.php?random='.$record->status.'" class="label label-success"> Reply </a> -->'; ?>|
							<a class="btn btn-sm btn-primary" href="<?= base_url().'abstracthistory/'.$record->id; ?>" title="Abstract history"><i class="fa fa-eye"></i></a></td>
			    	<?php	}	
					else{
					
					if($record->status == '0')
					{
					    ?>
					    <td>
					        <a class="btn btn-sm btn-primary" href="<?= base_url().'abstracthistory/'.$record->id; ?>" title="Abstract history"><i class="fa fa-eye"></i></a>
					 |
					         <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record->id ?>" title="Send mail" href=""><i class="fa fa-envelope" aria-hidden="true"></i></a>
					    </td>
					   
					
					<?php
					}
					else if($record->status == '-1')
					{
					   echo '<td><span class="label label-danger">Rejected</span>'; ?>
					   |
							<a class="btn btn-sm btn-primary" href="<?= base_url().'abstracthistory/'.$record->id; ?>" title="Abstract history"><i class="fa fa-eye"></i></a></td>
					   
					    	
				<?php	}
					
					
					
					
					?>
					
				  
                     
						 

<div class="modal fade" id="<?php echo $record->id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record->id ?>(<?php echo $record->email ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'forabstractemail/'.$record->id; ?>" role="form">
	    <div class="modal-body">
	   <span>Abstract Title</span></br>
        <textarea id="textareaID"  class="form-control" readonly><?php echo $record->abstracttitle ?></textarea>
      </div>
	  <!--<span>Subject</span></br>-->
        <input id="textareaID" type="hidden" name="subject" value="Your TOS Abstract Submission 2026" class="form-control" >
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea id="textareaID" name="msg" class="form-control" required></textarea>
      </div>
       <div class="modal-body">
	   <span>Status</span></br>
         <select value="" name="status" class="form-control" required> 
					  
						<option value=""> -- Select Status -- </option>
						<option value="1"> Approved </option>
						<option value="-1"> Rejected </option>
					  
					  
					  </select>
      </div>
      
      
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 	
					
					
					
				<?php	
					
					
					
					
					
					
					
					
					
					
					
					
					
					}
			?>
				
                     
                    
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