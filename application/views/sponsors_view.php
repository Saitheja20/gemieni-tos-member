<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Sponsors | Partners
        <small>Details</small>
      </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-xs-4 text-left">
		&nbsp;<a class="btn btn-xs btn-info" ><i class="fa fa-envelope"></i></a> <b style="color:#00c0ef">&#8660; send mail & Sms  </b>
</div>
		<div class="col-xs-5 text-left">
		

<!-- Modal -->
 <a class="btn btn-sm btn-primary" href="" data-toggle="modal" data-target="#myModal" title="Login history">Send mail & Sms to members</i></a>  
       
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel">Modal title</h4>
      </div>
	  <form method="POST" action="<?= base_url().'sponsors-semail'; ?>" role="form">
	  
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
            <div class="col-xs-3 text-right">
                <div class="form-group">
                   <!-- <a class="btn btn-primary" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add New</a>-->
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>sponsors_history"><i class="fa fa-plus"></i> Download</a>
              
				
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
                    <h3 class="box-title">List</h3>
                    <div class="box-tools">
                        <form action="<?php echo base_url() ?>sponsors" method="POST" id="searchList">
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
					  <th>S.no</th>
                      <th>Register id</th>
                      <th>Name</th>
                      <th>Mobile</th>
                      <th>Email</th>
                      <th>Company_name</th>
					  <th>Designation</th>
					  <th>Become</th>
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
                      <td><?php echo $record->sponserid ?></td>
                      <td><?php echo $record->Full_Name ?></td>
                      <td><?php echo $record->Phone ?></td>
                      <td><?php echo $record->Email ?></td>
                      <td><?php echo $record->Company_name ?></td>
					  <td><?php echo $record->Designation ?></td>
					  <td><?php echo $record->Become ?></td> 
                     
                      <td class="text-center">
                          <a class="btn btn-sm btn-primary" href="<?= base_url().'sponsors_history/'.$record->sponserid; ?>" title="Login history"><i class="fa fa-eye"></i></a>  
                        |
						    
						     <!-- Modal -->
						  <a class="btn btn-sm btn-info" data-toggle="modal" data-target="<?php echo '#'.$record->sponserid ?>" title="Login history" href=""><i class="fa fa-envelope" aria-hidden="true"></i></a>  
                     
						 

<div class="modal fade" id="<?php echo $record->sponserid ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="text-align:left">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title" id="myModalLabel" style="color:red"><?php echo $record->sponserid ?>(<?php echo $record->Email ?>)</h4>
      </div>
	  <form method="POST" action="<?= base_url().'sponsers-singleemail/'.$record->sponserid; ?>" role="form">
	  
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
<!--|  <a class="btn btn-sm btn-info" href="<?php echo base_url().'editOld/'.$record->awradreg_id; ?>" title="Edit"><i class="fa fa-pencil"></i></a>
                          <a class="btn btn-sm btn-danger deleteUser" href="#" data-userid="<?php echo $record->awradreg_id; ?>" title="Delete"><i class="fa fa-trash"></i></a>
                      --></td>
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
