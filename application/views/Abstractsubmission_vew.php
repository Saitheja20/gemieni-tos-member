<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Abstracts   
        <small>List</small>
      </h1>
    </section>
    <section class="content">
        <div class="row">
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
  		<div class="col-xs-10 text-left">
		

<!-- Modal -->

		  
		  

		  </div>
		   <div class="col-xs-2 text-right">
                <div class="form-group">
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>award-history"><i class="fa fa-plus"></i> Download</a>-->
              
				
				</div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Abstracts List</h3>
                    <div class="box-tools">
                        <!--<form action="<?php echo base_url() ?>awardhview" method="POST" id="searchList">
                            <div class="input-group">
                              <input type="text" name="searchText" value="<?php echo $searchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search"/>
                              <div class="input-group-btn">
                                <button class="btn btn-sm btn-default searchList"><i class="fa fa-search"></i></button>
                              </div>
                            </div>
                        </form>-->
                    </div>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                    <tr>
					<th>S.no</th>
                      <th>ID</th>
                      <th>Abstract Submission To</th>
					 
                     
					  <th>Received date</th>
					  <th>Status</th>
                      <th class="text-center">Actions</th>
                    </tr>
                    <?php
                    if(!empty($userRecords))
                    {   
				          $count=1;
                        foreach($userRecords as $record)
                        {
                    ?>
                    <tr class="tab">
					<td><?php echo $count ?></td>
					<td><?php echo $record->printno ?></td>
                     
                      <td>
					  
					  
					  <?php
$papersession = $record->papersession;
$grand_rounds = $record->grand_rounds;
$poster_session = $record->poster_session;
$residents_only = $record->residents_only;
$video_session = $record->video_session;
$non_competitive = $record->non_competitive;
$Instruction_Course = $record->Instruction_Course;
$Skills_transfer_course = $record->Skills_transfer_course;
 if($papersession=='P.Ramchanders_Free_Paper_Session'){
	echo  "P Ramchander Free Paper Session";
 }
 
  if($grand_rounds=='V.V.Ramana_Rao_Grand_Rounds'){
		 echo "V V Ramana Rao Grand Rounds";
 }
 
  if($poster_session=='Manoj_Mathurs_Poster_Session'){
	 echo "Manoj Mathur Poster Session";
 }
  if($residents_only=='N_Subramanya_Reddys_Free_paper_Session_(Residents_only)'){
 echo "N Subramanya Reddy Free Paper Session for Residents";
 }
  if($video_session=='Swarups_Video_Session'){
		 echo "Swarup Video Session";
 }
  if($non_competitive=='Non_Competitive_paper_session'){
	echo "Non-competitive Free Paper Session";
 }

  if($Skills_transfer_course=='Skills_transfer_course'){
	echo "Skills Transfer Course";
 }


 if($Instruction_Course=='Instruction_Course'){
	echo "Instruction Course";
 }


?>
					  
					  
					  
					  
					  
					  
					  
					  </td>
					
                     
					  <td><?php echo $record->curr_time ?></td> 
					   <td><?php 
					   $satus=$record->status;
					   if($satus=="0"){
						   echo "Pending";
					   }else if($satus=="1"){
						   echo "accepted";
					   }else{
						    echo "Rejected";
					   }
					   
					   ?></td> 
                     
                      <td class="text-center"><!--<?= base_url().'abstracts_history/'.$record->printno; ?>-->
                          <a class="btn btn-sm btn-primary" href="<?= base_url().'abstracts_history/'.$record->printno; ?>" title="Login history"><i class="fa fa-eye"></i></a>  
                       
						    
						  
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