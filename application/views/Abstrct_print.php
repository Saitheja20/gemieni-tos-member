
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Abstract Submission Print
        <small></small>
      </h1>
    </section>
    <style>
	hr {
    margin-top: 20px;
    margin-bottom: 20px;
    border: 0;
    border-top: 1px solid #807373;
}
#pageloader
{
  background: rgba( 255, 255, 255, 0.8 );
  display: none;
  height: 100%;
  position: fixed;
  width: 100%;
  z-index: 9999;
}

#pageloader img
{
  left: 50%;
  margin-left: -32px;
  margin-top: -32px;
  position: absolute;
  top: 50%;
}
.p-form {
    height: auto;
    width: 100%;
    margin: 0px 0px;
    padding: 10px 10px;
    border: 1px solid #eee;
}

	</style>
    <section class="content">
    
        <div class="row" style="margin:0px">
            <!-- left column -->
            <div class="col-md-12" >
              <!-- general form elements -->
                
                <?php 
if($this->session->flashdata('message_name')) {
?>

<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('message_name'); ?>                    
                </div>

<?php
}
?>
  
                
                <div class="box box-primary" style="padding:20px">
				<div class="row">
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
                    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

<div id="pageloader">
   <img src="http://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
					  <div class="" id="printableArea">
					  
					 
                    
					  
					  <div class="p-form">
                    <form name="FC" id="myForm" action="#" method="POST" enctype="multipart/form-data">
                    <div class="session">
                       <div class="comp-session">
					   <h4></h4>
					   </div>
                        <div class="author">				
						<div class="">
						
                  <table style="width:100%">
                 <tr>
				 <td style="">
				 <table class="table table-hover">
                   
                    <tr>
					<th>Abstract Submission to</th>
					<td>
						 <?php
$papersession = $userRecords['papersession'];
$grand_rounds = $userRecords['grand_rounds'];
$poster_session = $userRecords['poster_session'];
$residents_only = $userRecords['residents_only'];
$video_session = $userRecords['video_session'];
$non_competitive = $userRecords['non_competitive'];
$Instruction_Course = $userRecords['Instruction_Course'];
$Skills_transfer_course = $userRecords['Skills_transfer_course'];
 
 if($papersession=='P.Ramchanders_Free_Paper_Session'){
 echo  "<b style='color:red'>P Ramchander Free Paper Session</b>";
 }
 
  if($grand_rounds=='V.V.Ramana_Rao_Grand_Rounds'){
		 echo "<b style='color:red'>V V Ramana Rao Grand Rounds</b>";
 }
 
  if($poster_session=='Manoj_Mathurs_Poster_Session'){
	 echo "<b style='color:red'>Manoj Mathur Poster Session</b>";
 }
  if($residents_only=='N_Subramanya_Reddys_Free_paper_Session_(Residents_only)'){
	 echo "<b style='color:red'>N Subramanya Reddy Free Paper Session for Residents</b>";
 }
  if($video_session=='Swarups_Video_Session'){
	 echo "<b style='color:red'>Swarup Video Session</b>";
 }
  if($non_competitive=='Non_Competitive_paper_session'){
 echo "<b style='color:red'>Non-competitive Free Paper Session</b>";
 }
 
 if($Skills_transfer_course=='Skills_transfer_course'){
 echo "<b style='color:red'>Skills Transfer Course</b>";
 }


 if($Instruction_Course=='Instruction_Course'){
	 echo "<b style='color:red'>Instruction Course</b>";
 }



?>				
</td>
<th>Abstract Id</th>
<td><?php echo $userRecords['printno'] ?> </td>
</tr>
<tr>
    <th style="align:center;color:#d809ef;">Cheif Author Details</th>
<td colspan="3"></td>
</tr>
<tr>
<th>Author / Instructor Information</th>
<td><?php echo $userRecords['Chief_Author'] ?> </td>
<th>TOS Membership Number</th>
<td><?php echo $userRecords['TOS_Membership_Number'] ?> </td>

</tr>

<tr>
<th>Adrress (*)</th>
<td><?php echo $userRecords['address'] ?> </td>
<th>Phone / Mobile Number</th>
<td><?php echo $userRecords['phone'] ?> </td>

</tr>

<tr>
<th>Email (*)</th>
<td><?php echo $userRecords['email'] ?> </td>
<th>Date of Birth (*)</th>
<td><?php echo $userRecords['dob'] ?> </td>
</tr>
<tr>
  <th colspan="3">Are you currently a postgraduate student or a resident in a DO/MS/MD/DNB Course (*)</th>
<td><?php echo $userRecords['postgraduate'] ?> </td>  
</tr>
<tr>
  <th colspan="3">Medical Council Registration No.</th>
<td><?php echo $userRecords['councilno'] ?> </td>  
</tr>
<tr>
    <th style="align:center;color:#d809ef;">Co-Author Details</th>
<td colspan="3"></td>
</tr>
 <tr>

					   <th>co_authors_name</th>

                      <td>: <?php echo $userRecords['co_authors_name'] ?></td>

                    

					   <th>membership_number</th>

                      <td>: <?php echo $userRecords['membership_number'] ?></td>

                    </tr>

					

					<?php

					if($userRecords['co_authors_name1']==""){

					}else{?>

					<tr>

					   <th>co_authors_name1</th>

                      <td>: <?php echo $userRecords['co_authors_name1'] ?></td>

                    

					   <th>membership_number1</th>

                      <td>: <?php echo $userRecords['membership_number1'] ?></td>

                    </tr>

					<?php } ?>

					

						<?php

					if($userRecords['co_authors_name2']==""){

					}else{?>

					<tr>

					   <th>	co_authors_name2</th>

                      <td>: <?php echo $userRecords['co_authors_name2'] ?></td>

                    

					   <th>	membership_number2</th>

                      <td>: <?php echo $userRecords['membership_number2'] ?></td>

                    </tr>

					<?php } ?>

						<?php

					if($userRecords['co_authors_name3']==""){

					}else{?>

					<tr>

					   <th>	co_authors_name3</th>

                      <td>: <?php echo $userRecords['co_authors_name3'] ?></td>

                    

					   <th>	membership_number3</th>

                      <td>: <?php echo $userRecords['membership_number3'] ?></td>

                    </tr>

					<?php } ?>

						<?php

					if($userRecords['co_authors_name4']==""){

					}else{?>

					<tr>

					   <th>	co_authors_name4</th>

                      <td>: <?php echo $userRecords['co_authors_name4'] ?></td>

                    

					   <th>	membership_number4</th>

                      <td>: <?php echo $userRecords['membership_number4'] ?></td>

                    </tr>

					<?php } ?>

						<?php

					if($userRecords['co_authors_name5']==""){

					}else{?>

						<tr>

					   <th>	co_authors_name5</th>

                      <td>: <?php echo $userRecords['co_authors_name5'] ?></td>

                    

					   <th>	membership_number5</th>

                      <td>: <?php echo $userRecords['membership_number5'] ?></td>

                    </tr>

					<?php } ?>




<tr>
    <th style="align:center;color:#d809ef;">Abstract Details</th>
<td colspan="3"></td>
</tr>
<tr>
<th colspan="1">Abstract Title</th>
<td colspan="3"><?php echo $userRecords['abstracttitle'] ?> </td>

</tr>
<tr>
<th colspan="1">Abstract Description</th>
<td colspan="3"><?php echo $userRecords['description'] ?> </td>

</tr>

<tr>
    <th style="align:center;color:#d809ef;">Abstract Status</th>
<td colspan="3"></td>
</tr>

<tr>
<th >Submission Date</th>
<td><?php echo $userRecords['curr_date'] ?> </td>

  <th>	status	</th>

                      <td>: <?php 

					   $satus=$userRecords['status'];

					   if($satus=="0"){

						   echo "Pending";

					   }else if($satus=="1"){

						   echo "Accept";

					   }else{

						    echo "Reject";

					   }

					   

					   ?></td>

                    

</tr>



</table>
</td>
</tr>
</table>
						</div>
                     
					  </div>
						
												
					  
					  </div>
					 		  
                      
</div>
</form></div>
					  
 	        <div class="row">
                        <div class="col-sm-12">
						<br>
                          <div class="form-group-56 text-right">
                            <button type="submit" class="hari" data-loading-text="Please wait..." onclick="printDiv('printableArea')">Print </button>
                             <button type="submit" class="hari" data-loading-text="Please wait..."><a href="<?php echo base_url(); ?>Abstractsubmissionview">Close</a></button>
         
                          </div>
                        </div>
						
						 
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
				
	if(counter>4){
            alert("You can add Your addditional Profeesion Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-2">'+'<label>Sector #'+ counter + ' : </label>' +
	      '<select class="form-control"  name="Sector' + counter + 
	      '" ><option value="">- - Select Option - - </option><option value="Govt" id="selectOpt1">Govt</option><option value="Private" id="selectOpt2">Private </option></select>'+
		  '</div>'+'<div class="col-md-2">'+'<label>Role #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Role' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+'<div class="col-md-4">'+'<label>Hospital/University/College #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="hospital' + counter + 
	      '" id="Role' + counter + '" value="" >'+'</div>'+
		  '<div class="col-md-2">'+'<label>From year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="fromyear' + counter + 
	      '" id="Form_year' + counter + '" value="" placeholder="2018">'+
		  '</div>'+'<div class="col-md-2">'+'<label>To year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="toyear' + counter + 
	      '" id="To_year' + counter + '" value="" placeholder="2018">'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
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
				
	if(counter>4){
            alert("You can add Your Publication/presentations Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv2' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Description of Publication/presentations #'+ counter + ' : </label>' +
	      '  <textarea  name="Publication'+ counter +'" id="Publication'+ counter +'" class="form-control irs-textarea" rows="4" placeholder="" data-error="Message is .">'+'</textarea>'+'</div>'+
		  '<div class="col-md-12">'+'<label> year  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control" name="Publication_Year' + counter + 
	      '" id="Form_year' + counter + '" value="" placeholder="2018">'+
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
				
	if(counter>4){
            alert("You can add Your Awards/Rewards Details in view Profile");
            return false;
	}   
		
	var newTextBoxDiv = $(document.createElement('div'))
	     .attr("id", 'TextBoxDiv3' + counter);
                
	newTextBoxDiv.after().html('<div class="col-md-12">'+'<label>Award name  #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Award_name' + counter + 
	      '" id="Award_name' + counter + '" value="" >'+
		  '</div>'+'<div class="col-md-12">'+'<label>Year #'+ counter + ' : </label>' +
	      '<input type="text" class="form-control " name="Award_Year' + counter + 
	      '" id="Award_Year' + counter + '" value="" placeholder="2018">'+'</div>'+'<div class="col-md-12">'+'<div class="clearfix">'+'</div>'+'<hr/>'+'</div>'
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
<script>function confirmSubmission(){if (confirm("Are you sure you want to submit this information?")){return true;}else{return false;}}</script>

<script type="text/javascript">
function HandleBrowseClick(input_image)
{
    var fileinput = document.getElementById(input_image);
    fileinput.click();
}     
</script>
<script>
    $(document).ready(function(){
  $("#myform").on("submit", function(){
    $("#pageloader").fadeIn();
  });//submit
});//document ready
</script>
<script>
	function valthis() {
var checkBoxes = document.getElementsByClassName( 'myCheckBox' );
var isChecked = false;
    for (var i = 0; i < checkBoxes.length; i++) {
        if ( checkBoxes[i].checked ) {
            isChecked = true;
        };
    };
    if ( !isChecked ) {
        alert( 'Check At least one Checkbox of Competitive Sessions or Instruction Course' );
        }   
}
  </script>
  
  <script>
  $('input[type="checkbox"]').on('change', function() {
   $('input[type="checkbox"]').not(this).prop('checked', false);
});
  
  
  </script>
  <script type="text/javascript">
        var specialKeys = new Array();
        specialKeys.push(8); //Backspace
        function IsNumeric(e) {
            var keyCode = e.which ? e.which : e.keyCode
            var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
            document.getElementById("error").style.display = ret ? "none" : "inline";
            return ret;
        }
    </script>
	  <script type="text/javascript">
        var specialKeys = new Array();
        specialKeys.push(8); //Backspace
        function IsNumeric(e) {
            var keyCode = e.which ? e.which : e.keyCode
            var ret = ((keyCode >= 48 && keyCode <= 57) || specialKeys.indexOf(keyCode) != -1);
            document.getElementById("error1").style.display = ret ? "none" : "inline";
            return ret;
        }
    </script>
	<script>
		$(document).ready(function(){
    $("a").tooltip();
});
	
</script>
 <script>

function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}

</script>