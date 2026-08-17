<div class="content-wrapper">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <!-- Content Header (Page header) -->
    <section class="content-header">
     <!-- <h1>
        <i class="fa fa-users"></i>View Doctor Profile
        <small>Add / Edit User</small>
      </h1>-->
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

@media (min-width: 768px){
.modal-dialog {
    width: 829px;
    margin: 30px auto;
}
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

table.table.table-hover td {
    text-align: -webkit-center;
}

table.table.table-hover th {
    text-align: -webkit-center;
}
	</style>
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
              <!-- general form elements -->
                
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
                
                <div class="box box-primary">
                    
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                   
                        <!--<div class="box-body">
						<div class="box-header">
                        <h3 class="box-title text-center">Telangana Ophthalmological Society</h3>
                    </div> /.box-header --><br>
					<div class="">
                           



					   
                            <div class="col-md-12" style="text-align:-webkit-center">
                                 <h2 class="box-title text-center">TELANGANA OPHTHALMOLOGICAL SOCIETY</h2>
								  <h4 class="box-title text-center"><br></h4>
								 <?php
					  if($profile['Photo'] ==''){
					      ?>
					        <img id="image-preview2" style="height:100px; width:100px;" src="<?php echo base_url(); ?>assets/images/photo.png" class="img-responsive" alt="User Image">
					        <?php
						echo "<br><br>";  
					  }
					  else{?> <img src="<?php echo base_url(); ?>/uploads/DoctorPhotos/<?php echo $profile['Photo'] ?>"style="width:100px;height:120px">
					  
					  <?php } ?>
                            </div>
							
							    
                                <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Full Name</b></div><div class="col-xs-6 second"><span>:</span> 
									<?php
                                     if($profile['FullName']==''){
                                      echo   $forphoto['fname'];
									 }else{
										 echo $profile['FullName'];
									 }?></div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Fathers Name / Husband Name</b></div><div class="col-xs-6 second"><span>:</span>
                                     <?php
                                     if($profile['FatherName']==''){
                                      echo   $forphoto['father_husband'];
									 }else{
										 echo $profile['FatherName'];
									 }?>


									</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Gender</b></div><div class="col-xs-6 second"><span>:</span> 
									<?php
                                     if($profile['Gender']==''){
                                      echo   $forphoto['gender'];
									 }else{
										 echo $profile['Gender'];
									 }?>
									
									</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Mobile</b></div><div class="col-xs-6 second"><span>:</span> 
									
									<?php
                                     if($profile['Mobile']==''){
                                      echo   $forphoto['Mobile'];
									 }else{
										 echo $profile['Mobile'];
									 }?></div>
                                    </div>
									</div>
								
                                </div>
                               <div class="col-md-6"> 
								    <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>membership No</b></div><div class="col-xs-6 second"><span>:</span> 
									
									<?php
                                     if($profile['Memberid']==''){
                                      echo   $forphoto['memberid'];
									 }else{
										 echo $profile['Memberid'];
									 }?>
									
									</div>
                                    </div>
									</div>
									
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Date Of Birth</b></div><div class="col-xs-6 second"><span>:</span> 
									<?php
                                     if($profile['DateofBirth']==''){
                                      echo   $forphoto['dob'];
									 }else{
										 echo $profile['DateofBirth'];
									 }?>
									
									</div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>E-mail</b></div><div class="col-xs-6 second"><span>:</span> 
									
									<?php
                                     if($profile['Email']==''){
                                      echo   $forphoto['email'];
									 }else{
										 echo $profile['Email'];
									 }?></div>
                                    </div>
									</div>
									   <div class="row">
									<div class="profis">
                                    <div class="col-xs-6 first"><b>Alternate Mobile</b></div><div class="col-xs-6 second"><span>:</span> 
									
									
									<?php
                                     if($profile['AlternateMobile']==''){
                                      echo   $forphoto['Mobile'];
									 }else{
										 echo $profile['AlternateMobile'];
									 }?></div>
                                    <br><br>
                                    </div>
									</div>
									
									
                                </div>
								 </td>
				  
      
     
							<div class="clearfix"></div><br><br>
							<div class="box-body table-responsive no-padding">
                
                  
                </div><!-- /.box-body -->
				
							
						 
					
				  
		
						 
		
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
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    
    $(function() {
        $( "#datepicker" ).datepicker({
            dateFormat : 'mm/dd/yy',
            changeMonth : true,
            changeYear : true,
            yearRange: '-100y:c+nn',
            maxDate: '-1d'
        });
    });
</script>
<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>