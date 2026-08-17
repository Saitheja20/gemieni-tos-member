<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Pitch Members  
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
        <div class="row">
          <div class="col-xs-5 text-left">
       <p> <a class="btn btn-xs btn-danger" ><i class="fa fa-close"></i></a> <b style="color:red">&#8660;  Not attend to event  </b> &nbsp;<a class="btn btn-xs btn-primary" ><i class="fa fa-check"></i></a> <b style="color:green">&#8660; Attended to event  </b>&nbsp;<a class="btn btn-xs btn-info" ><i class="fa fa-envelope"></i></a> <b style="color:#00c0ef">&#8660; send mail & Sms  </b></p>
	   <p> </p>
	 
		</div>
	
		<div class="col-xs-5 text-left">
		

<!-- Modal -->
 <a class="btn btn-sm btn-primary" href="" data-toggle="modal" data-target="#myModal" title="Login history">Send mail & Sms to paid members</i></a>  
       
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Modal title</h4>
      </div>
	  <form method="POST" action="<?= base_url().'pitch-emailpaid'; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Subject</span></br>
        <input id="textareaID" name="subject" class="form-control" required>
      </div>
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea id="textareaID" name="msg" class="form-control" required></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
		  
		  
<!--un paid members Modal -->		  
<a class="btn btn-sm btn-danger" href="" data-toggle="modal" data-target="#myModal1" title="Login history">Send mail & Sms to unpaid members</a>  
        
<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Send mail to unpaid members</h4>
      </div>
	  <form method="POST" action="<?= base_url().'pitch-emailunpaid'; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Subject</span></br>
        <input id="textareaID" name="subject" class="form-control" required>
      </div>
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea id="textareaID" name="msg" class="form-control" required></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
		  </div>
		
            <div class="col-xs-2 text-right">
                <div class="form-group">
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>-->
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>pitch-history"><i class="fa fa-plus"></i> Download</a>
              
				
				</div>
            </div>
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
        </div>
        <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Members List</h3>
                    <div class="box-tools">
                        <form action="<?php echo base_url() ?>pitchview" method="POST" id="searchList">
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
                      <th>Pitch ID</th>
                      <th>Name</th>
                      <th>Mobile</th>
                      <th>Email</th>
                      <th>Company Product name</th>
					  <th>website</th>
					  <th>Payment Status</th>
                      <th class="text-center">Actions</th>
                    </tr>
                    <?php
                    if(!empty($userRecords))
                    {$count=1;
                        foreach($userRecords as $record)
                        {
                    ?>
                    <tr class="tab">
					 <td><?php echo $count; ?></td>
                      <td><?php echo $record->pitch_regid ?></td>
                      <td><?php echo $record->Full_Name ?></td>
                      <td><?php echo $record->Phone ?></td>
                      <td><?php echo $record->Email ?></td>
                      <td><?php echo $record->Company_Product_name ?></td>
					  <td><a href="<?php echo $record->Company_product_website ?>" target="_blank"><?php echo $record->Company_product_website ?></a></td>
					  <td><?php echo $record->paymentstatus; ?></td> 
                     
                      <td class="text-center">
                          <a class="btn btn-sm btn-primary" href="<?= base_url().'pitch-history/'.$record->pitch_regid; ?>" title="Login history"><i class="fa fa-download fa-lg" aria-hidden="true"></i></a>  
                         | 
						  <?php
						  if ($record->attend=='YES')
						  {
							  ?>
							<a class="btn btn-sm btn-info" href="<?php echo base_url().'pitchleft/'.$record->pitch_regid; ?>" title="Edit" onclick="return(validate());"><i class="fa fa-check"></i></a>  
						 <?php

						 }
						 else{
							 ?>
							 <a class="btn btn-sm btn-danger" href="<?php echo base_url().'pitchattend/'.$record->pitch_regid; ?>" title="Edit" onclick="return(validate1());"><i class="fa fa-close" ></i></a>  
							 <?php
						 }
						  ?>
						    |
						    
						     <!-- Modal -->
						  <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record->pitch_regid ?>" title="Login history" href=""><i class="fa fa-envelope" aria-hidden="true"></i></a>  
                     
						 

<div class="modal fade" id="<?php echo $record->pitch_regid ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record->pitch_regid ?>(<?php echo $record->Email ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'pitch-singleemail/'.$record->pitch_regid; ?>" role="form">
	  
	  <div class="modal-body">
	  <span>Subject</span></br>
        <input id="textareaID" name="subject" class="form-control" required>
      </div>
     
      <div class="modal-body">
	   <span>Type Message</span></br>
        <textarea id="textareaID" name="msg" class="form-control" required></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <input type="submit" name="submit" value="Send" class="btn btn-primary">
     </form>
	 </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
						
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


<script>
$( document ).ready(function() { 
    

    pageSize = 10;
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
<script type="text/javascript">
function validate1()
{
     var r=confirm("Are you sure! if deligate attend the Pitch?")
    if (r==true)
      return true;
    else
      return false;
}

</script>
<script type="text/javascript">
function validate()
{
     var r=confirm("Are you sure! if deligate left the Pitch?")
    if (r==true)
      return true;
    else
      return false;
}

</script>