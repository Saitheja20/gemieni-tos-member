<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i>View Doctor Profile
        <small>Add / Edit User</small>
      </h1>
    </section>
    <style>
	hr {
    margin-top: 20px;
    margin-bottom: 20px;
    border: 0;
    border-top: 1px solid #807373;
}

.profis{
    display: block;
    width: 100%;
    float: left;
    background: #7777770d;
    padding: 8px;
}
.profis:nth-child(odd) {
    background: #7777770d;
}

.profis:nth-child(even) {
    background-color: red;
}


.heading4{font-size:18px;font-weight:400;font-family:'Lato', sans-serif;color:#111111;margin:0px 0px 5px 0px;}
.heading1{font-size:30px;line-height:20px;font-family:'Lato', sans-serif;text-transform:uppercase;color:#1b2834;font-weight:900;}
.content-quality{float:left;width:193px;}
.content-quality p{margin-left:10px;font-family:'Open Sans', sans-serif;font-size:14px;font-weight:600;line-height:17px;}
.content-quality p span{display:block;}
.tabtop li a{font-family:'Lato', sans-serif;font-weight:700;color:#1b2834;border-radius:0px;margin-right:22.008px;border:1px solid #ebebeb !important;}
.tabtop .active a:before{content:"♦";position:absolute;top:15px;left:82px;color:#222d32;font-size:30px;}
.tabtop li a:hover{color:#222d32 !important;text-decoration:none;}
.tabtop .active a:hover{color:#fff !important;}
.tabtop .active a{background-color:#222d32 !important;color:#FFF !important;}
.margin-tops{margin-top:30px;}
.tabtop li a:last-child{padding:10px 22px;}
.thbada{padding:10px 28px !important;}
section p{font-family:'Lato', sans-serif;}
.margin-tops4{margin-top:20px;}
.tabsetting{border-top:5px solid #ebebeb;padding-top:6px;}
.services{background-color:#d4d4d4;min-height:710px;padding:65px 0 27px 0;}
.services a:hover{color:#000;}
.services h1{margin-top:0px !important;}
.heading-container p{font-family:'Lato', sans-serif;text-align:center;font-size:16px !important;text-transform:uppercase;}
	</style>
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
              <!-- general form elements -->
                
                
                
                <div class="box box-primary">
                    
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addUser" action="<?php echo base_url() ?>addNewUser" method="post" role="form">
                        <div class="box-body">
						<div class="box-header">
                        <h3 class="box-title">Personal Details</h3>
                    </div><!-- /.box-header --><br>
					<div class="">
                           



					   
                            <div class="col-md-2" style="text-align:center">
                               
								  <img id="image-preview" style="" src="http://tsos.co.in/tsos_AdminPanel/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
                        <input style="display:block;opacity: 0;" name="photo" id="input-image-hidden" onchange="document.getElementById('image-preview').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a style="background:#6f0707bf;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" onclick="HandleBrowseClick('input-image-hidden');" required="" aria-required="true">UPDATE</a>
					
                            </div>
							
							    
                                <div class="col-md-5"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Full Name</b></div><div class="col-xs-6 second"><span>:</span> nagaraju</div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Fathers Name / Husband Name</b></div><div class="col-xs-6 second"><span>:</span> nagaraju</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Gender</b></div><div class="col-xs-6 second"><span>:</span> Maile</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Mobile</b></div><div class="col-xs-6 second"><span>:</span> 999999999</div>
                                    </div>
									</div>
                                </div>
                               <div class="col-md-5"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>membership No</b></div><div class="col-xs-6 second"><span>:</span> Lm123</div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Date Of Birth</b></div><div class="col-xs-6 second"><span>:</span> 12/02/1992</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>E-mail</b></div><div class="col-xs-6 second"><span>:</span> kas@gmail.com</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Alternate Mobile</b></div><div class="col-xs-6 second"><span>:</span> 999999999</div>
                                    <br><br></div>
									</div>
									
                                </div>
					
                            
							
							<div class="clearfix"></div><br><br>
							 <div class="box-header">
                        <h3 class="box-title">Educational Details</h3>
                    </div><!-- /.box-header --><br>
				 <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>Course</th>
					  <th>University</th>
					  <th>College</th>
					   <th>Passing Year</th>
                      
                    </tr>
					<tr>
					 <td>MBBS</td>
					  <td>University</td>
					  <td>College</td>
					   <td>Passing Year</td>
                    </tr>
					<tr>
					 <td>PG</td>
					  <td>University</td>
					  <td>College</td>
					   <td>Passing Year</td>
                    </tr>
					
                   
                  </table><BR>
                  
                </div><!-- /.box-body -->
				<div class="clearfix"></div>
				<div class="box-header">
                        <h3 class="box-title">Address for Communication</h3>
                    </div><!-- /.box-header --><br>
							
							 
						 <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Native District</b></div><div class="col-xs-6 second"><span>:</span> Hyderabad</div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Present Address</b></div><div class="col-xs-6 second"><span>:</span> 8-2-326/A/6, Road No.3, Banjara Hills,Hyderabad, 500034</div>
                                    </div>
									</div>
									  
                                </div>
                               <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Pin Code</b></div><div class="col-xs-6 second"><span>:</span> Lm123</div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Permanent Address</b></div><div class="col-xs-6 second"><span>:</span> 8-2-326/A/6, Road No.3, Banjara Hills,Hyderabad, 500034</div>
                                    </div>
									</div>
									  
									
                                </div>	
							
						 
						 
						 <div class="clearfix"></div><br>
						 
		<div class="box-header">
                        <h3 class="box-title">Family Details</h3>
        </div><!-- /.box-header --><br>	<br>
       <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>Relationship </th>
					  <th>Name </th>
					  <th>Qualification </th>
					   <th>Designation </th>
                      <th>Profile </th>
                    </tr>
					<tr>
					 <td>Father</td>
					  <td>Janardhan</td>
					  <td>10th</td>
					   <td>Farmer</td>
					   <td>Profile </td>
                    </tr>
					<tr>
					 <td>Father</td>
					  <td>Janardhan</td>
					  <td>10th</td>
					   <td>Farmer</td>
					   <td>Profile </td>
                    </tr>
					
                   
                  </table><BR>
	</div>



			 <div class="clearfix"></div><br>
						 
		<div class="box-header">
                        <h3 class="box-title">Family Photos</h3>
        </div><!-- /.box-header --><br>	<br>

<div class="row">
 <div class="form-group">
  <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#1</label>
                                        
								  
								 
								  <img id="image-preview1" style="height:100px; width:100px;" src="http://tsos.co.in/tsos_AdminPanel/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
                        <input style="display:block;opacity: 0;" name="familypic1" id="input-image-hidden1" onchange="document.getElementById('image-preview1').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a style="background:#6f0707bf;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" onclick="HandleBrowseClick('input-image-hidden1');" required="" aria-required="true">UPDATE</a>
								 
                                    </div>
 
   <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#2</label>
                                        
								  
								 
								  <img id="image-preview2" style="height:100px; width:100px;" src="http://tsos.co.in/tsos_AdminPanel/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
                        <input style="display:block;opacity: 0;" name="familypic2" id="input-image-hidden2" onchange="document.getElementById('image-preview2').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a style="background:#6f0707bf;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" onclick="HandleBrowseClick('input-image-hidden2');" required="" aria-required="true">UPDATE</a>
								 
                                    </div>
	  <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#3</label>
                                        
								  
								 
								  <img id="image-preview3" style="height:100px; width:100px;" src="http://tsos.co.in/tsos_AdminPanel/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
                        <input style="display:block;opacity: 0;" name="familypic3" id="input-image-hidden3" onchange="document.getElementById('image-preview3').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a style="background:#6f0707bf;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" onclick="HandleBrowseClick('input-image-hidden3');" required="" aria-required="true">UPDATE</a>
								 
                                    </div>
                                      <div class="col-xs-3 col-sm-2" style="text-align: -webkit-center;">
                                    	
                                        <label for="fname">Family Photo#4</label>
                                        
								  
								 
								  <img id="image-preview4" style="height:100px; width:100px;" src="http://tsos.co.in/tsos_AdminPanel/admin/assets/images/photo.png" class="img-responsive" alt="User Image">
                        <input style="display:block;opacity: 0;" name="familypic4" id="input-image-hidden4" onchange="document.getElementById('image-preview4').src = window.URL.createObjectURL(this.files[0])" type="file" accept="image/jpeg, image/png">
                         <a style="background:#6f0707bf;padding:2px 5px;color:#fff;font-size:15px;border-radius:5px;cursor: pointer;" onclick="HandleBrowseClick('input-image-hidden4');" required="" aria-required="true">UPDATE</a>
								 
                                    </div>
                               

					</div>
					
					
						
					</div>
<section class="home-content-top">
  <div class="">
    
    <!--our-quality-shadow-->
    <div class="clearfix"></div>
   
    <div class="tabbable-panel margin-tops4 ">
      <div class="tabbable-line">
        <ul class="nav nav-tabs tabtop  tabsetting">
          <li class="active"> <a href="#tab_default_1" data-toggle="tab"> Hobbies</a> </li>
          <li> <a href="#tab_default_2" data-toggle="tab"> Professional Details</a> </li>
          <li> <a href="#tab_default_3" data-toggle="tab"> Publication/presentations </a> </li>
          <li> <a href="#tab_default_4" data-toggle="tab"> Awards/Rewards</a> </li>
           </ul>
        <div class="tab-content margin-tops">
          <div class="tab-pane active fade in" id="tab_default_1">
                  <p>  Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
          </div>
          <div class="tab-pane fade" id="tab_default_2">
                     <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>Sector  </th>
					  <th>Role </th>
					  <th>Hospital/University/College </th>
					   <th>From year</th>
                      <th>To year </th>
                    </tr>
					<tr>
					 <td>Govt</td>
					  <td>Doctor</td>
					  <td>Hospital</td>
					   <td>2008</td>
					   <td>2018 </td>
                    </tr>
					<tr>
					 <td>Govt</td>
					  <td>Doctor</td>
					  <td>Hospital</td>
					   <td>2008</td>
					   <td>2018 </td>
                    </tr>
				
					
                   
                  </table><BR>
	</div>	  
									
                                
          </div>
          <div class="tab-pane fade" id="tab_default_3">
		  
		   <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>S.no  </th>
					  <th>Description of Publication/presentations </th>
					  <th>Year</th>
					   
                    </tr>
					<tr>
					 <td>1</td>
					  <td>Description of Publication/presentations</td>
					  
					   <td>2008</td>
					 
                    </tr>
					<tr>
					 <td>2</td>
					  <td>Description of Publication/presentations</td>
					  
					   <td>2008</td>
					   
                    </tr>
				
					
                   
                  </table><BR>
	</div>	
          
          </div>
          <div class="tab-pane fade" id="tab_default_4">
            <div class="box-body table-responsive no-padding">
                  <table class="table table-hover">
                 
                   
                    <tr>
					<th>S.no  </th>
					  <th>Award name </th>
					  <th>Year</th>
					   
                    </tr>
					<tr>
					 <td>1</td>
					  <td>Award name</td>
					  
					   <td>2008</td>
					 
                    </tr>
					<tr>
					 <td>2</td>
					  <td>Award name</td>
					  
					   <td>2008</td>
					   
                    </tr>
				
					
                   
                  </table><BR>
	</div>	
          </div>
          <div class="tab-pane fade" id="tab_default_5">
            
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



















	

							
							
								
							
							
                            </div>			
                         
                           
                        </div><!-- /.box-body -->
    
                      
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <?php
                    $this->load->helper('form');
                    $error = $this->session->flashdata('error');
                    if($error)
                    {
                ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('error'); ?>                    
                </div>
                <?php } ?>
                <?php  
                    $success = $this->session->flashdata('success');
                    if($success)
                    {
                ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
                <?php } ?>
                
                <div class="row">
                    <div class="col-md-12">
                        <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
                    </div>
                </div>
            </div>
        </div>    
    </section>
    
</div>
<script type="text/javascript">
 $("#toshipping_checkbox").on("click",function(){
    var ship = $(this).is(":checked");
    $("[id^='shipping_']").each(function(){
      var tmpID = this.id.split('shipping_')[1];
      $(this).val(ship?$("#"+tmpID).val():"");
    });
});
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton").click(function () {
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-3">'+'<label>Sector #'+ counter + ' : </label>' +
	      '<select class="form-control"  name="Sector' + counter + 
	      '" ><option value="">- - Select Option - - </option><option value="Govt" id="selectOpt1">Govt</option><option value="Private" id="selectOpt2">Private </option></select>'+
		  '</div>'+'<div class="col-md-3">'+'<label>Role #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Role' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+
		  '<div class="col-md-3">'+'<label>Form year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Form_year' + counter + 
	      '" id="Form_year' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-3">'+'<label>To year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="To_year' + counter + 
	      '" id="To_year' + counter + '" value="" >'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup");

				
	counter++;
     });

     $("#removeButton").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv" + counter).remove();
			
     });
		
     $("#getButtonValue").click(function () {
		
	var msg = '';
	for(i=1; i<counter; i++){
   	  msg += "\n Textbox #" + i + " : " + $('#textbox' + i).val();
	}
    	  alert(msg);
     });
  });
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton1").click(function () {
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv2' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Description of Publication/presentations #'+ counter + ' : </label>' +
	      '  <textarea  name="Publication'+ counter +'" id="Publication'+ counter +'" class="form-control irs-textarea" rows="4" placeholder="" data-error="Message is ." required="">'+'</textarea>'+'</div>'+
		  '<div class="col-md-12">'+'<label>Form year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Form_year' + counter + 
	      '" id="Form_year' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup1");

				
	counter++;
     });

     $("#removeButton1").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv2" + counter).remove();
			
     });
		
    
  });
</script>


<script type="text/javascript">

$(document).ready(function(){

    var counter = 2;
		
    $("#addButton2").click(function () {
				
	if(counter>10){
            alert("Only 10 textboxes allow");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv3' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Award name  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Award_name' + counter + 
	      '" id="Award_name' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-12">'+'<label>Year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control required" name="Award_Year' + counter + 
	      '" id="Award_Year' + counter + '" value="" >'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
		  );
            
	newTextBoxDiv.appendTo("#TextBoxesGroup2");

				
	counter++;
     });

    $("#removeButton2").click(function () {
	if(counter==1){
          alert("No more textbox to remove");
          return false;
       }   
        
	counter--;
			
        $("#TextBoxDiv3" + counter).remove();
			
     });
	
  });
</script>
<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>