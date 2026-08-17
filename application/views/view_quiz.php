
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Quiz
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
#hidden_div {
    display: none;
}
#hidden_div1 {
    display: none;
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

               <!--<div><h1>&ldquo;Abstract Submissions Are Closed ..&rdquo;</h1>
              <h2>&mdash;  Telangana Ophthalmological Society</h2></div>-->
                    <!-- form start -->
                   <?php $this->load->helper("form"); ?>
					  <div class="">
					  
					
                    <!--<form id="myform" method="post" role="form" enctype="multipart/form-data" onsubmit="return valthis(this)">-->
                    
                    <form id="myform" method="post" action="" role="form" enctype="multipart/form-data" >
					  
                  
					  
					  <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom" style=""> PARTICIPANTS DETAILS</h4> <hr/>
					  
					  
					  <div class="row">
					      <div class="col-sm-12">
                          <div class="form-group"> 
                            <label for="collegeName">College Name<small style="color:red">*</small></label>
                            <textarea style="width:100%;height:50px;" name="collegeName"  id="collegeName" required><?php echo $userRecords['collegeName']; ?></textarea>
                           
                            </div>
                          </div>
                        </div>
					  
                      <div class="row">
					  <div class="col-sm-3">
                          <div class="form-group">
                            <label for="studentName1">1. Student Name:<small style="color:red">*</small></label>
                            <input id="studentName1" name="studentName1" class="form-control required" type="text" value="<?php echo $userRecords['studentName1']; ?>" required>
                          </div>
                        </div>
						
						
				
					  
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="email1">Email:<small style="color:red">*</small>  </label>
                            <input type="email" id="email1" name="email1" type="text" placeholder=" " class="form-control" required value="<?php echo $userRecords['email1']; ?>">
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="mobile1">Mobile Number<small style="color:red">*</small></label>
                          <input id="mobile1" name="mobile1" type="text" placeholder="" class="form-control" value="<?php echo $userRecords['mobile1']; ?>" onkeypress="return IsNumeric(event);" required>

						 </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="year1">Year of PG<small style="color:red">*</small></label>
                          <input id="year1" name="year1" type="text" placeholder="" class="form-control" value="<?php echo $userRecords['year1']; ?>" onkeypress="return IsNumeric(event);" required>

						 </div>
                        </div>
                      </div>
                      <div class="row">
					  <div class="col-sm-3">
                          <div class="form-group">
                            <label for="studentName2">2. Student Name:<small style="color:red">*</small></label>
                            <input id="studentName2" name="studentName2" class="form-control required" type="text" required value="<?php echo $userRecords['studentName2']; ?>">
                          </div>
                        </div>
						
						
				
					  
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="email2">Email:<small style="color:red">*</small>  </label>
                            <input id="email2" name="email2" type="text" placeholder="" class="form-control" required value="<?php echo $userRecords['email2']; ?>">
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="mobile2">Mobile Number<small style="color:red">*</small></label>
                          <input id="mobile2" name="mobile2" type="text" placeholder="" class="form-control" onkeypress="return IsNumeric(event);" required value="<?php echo $userRecords['mobile2']; ?>">

						 </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="year2">Year of PG<small style="color:red">*</small></label>
                          <input id="year2" name="year2" type="text" placeholder="" class="form-control" onkeypress="return IsNumeric(event);" required value="<?php echo $userRecords['year2']; ?>">

						 </div>
                        </div>
                      </div>
                      <div class="row">
					  <div class="col-sm-3">
                          <div class="form-group">
                            <label for="studentName3">3. Student Name:<small style="color:red">*</small></label>
                            <input id="studentName3" name="studentName3" class="form-control required" type="text" required value="<?php echo $userRecords['studentName3']; ?>">
                          </div>
                        </div>
						<div class="col-sm-3">
                          <div class="form-group">
                            <label for="email3">Email:<small style="color:red">*</small>  </label>
                            <input id="email3" name="email3" type="text" placeholder="" class="form-control" required value="<?php echo $userRecords['email3']; ?>">
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="mobile3">Mobile Number<small style="color:red">*</small></label>
                          <input id="mobile3" name="mobile3" type="text" placeholder="" class="form-control" onkeypress="return IsNumeric(event);" required value="<?php echo $userRecords['mobile3']; ?>">

						 </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="year3">Year of PG<small style="color:red">*</small></label>
                          <input id="year3" name="year3" type="text" placeholder="" class="form-control" onkeypress="return IsNumeric(event);" required value="<?php echo $userRecords['year3']; ?>">

						 </div>
                        </div>
                      </div>
                      
                      	
                      
				
				  <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom">Guidelines:</h4> 
					  
                      
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="form-group">                  
                           1. Each team will have three members, all of whom must still be postgraduate students from the same institution at the time of the 2024 conference .<br>

						   </div>					   
						
                        </div>
                      </div>
					  					  
                      <div class="row">
                        <div class="col-sm-2">
                          <div class="form-group">
                            <input id="form_botcheck" name="form_botcheck" class="form-control" type="hidden" value="">
                            <button type="submit" class="btn btn-block btn-dark btn-theme-colored btn-sm mt-20 pt-10 pb-10" data-loading-text="Please wait..." name="submit" >Submit</button>
                          </div>
                        </div>
                     
                     </div>
                     </form>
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
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="//code.jquery.com/jquery-1.10.2.js"></script>
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<script>
/**
 * Calculates human age in years given a birth day. Optionally ageAtDate
 * can be provided to calculate age at a specific date
 *
 * @param string|Date Object birthDate
 * @param string|Date Object ageAtDate optional
 * @returns integer Age between birthday and a given date or today
 */
function gregorianAge(birthDate, ageAtDate) {
  // convert birthDate to date object if already not
  if (Object.prototype.toString.call(birthDate) !== '[object Date]')
    birthDate = new Date(birthDate);

  // use today's date if ageAtDate is not provided
  if (typeof ageAtDate == "undefined")
    ageAtDate = new Date();

  // convert ageAtDate to date object if already not
  else if (Object.prototype.toString.call(ageAtDate) !== '[object Date]')
    ageAtDate = new Date(ageAtDate);

  // if conversion to date object fails return null
  if (ageAtDate == null || birthDate == null)
    return null;


  var _m = ageAtDate.getMonth() - birthDate.getMonth();

  // answer: ageAt year minus birth year less one (1) if month and day of
  // ageAt year is before month and day of birth year
  return (ageAtDate.getFullYear()) - birthDate.getFullYear() 
  - ((_m < 0 || (_m === 0 && ageAtDate.getDate() < birthDate.getDate())) ? 1 : 0)
}

// Below is for the attached snippet

function showAge() {
  $('#age').text(gregorianAge($('#dob').val()))
    document.getElementById('age1').value=gregorianAge($('#dob').val())
}

$(function() {
 
  showAge();
});
</script>
<script>
    $(function() {
        $( "#dob" ).datepicker({
            dateFormat : 'mm/dd/yy',
            changeMonth : true,
            changeYear : true,
            yearRange: '-100y:c+nn',
            maxDate: '-1d'
        });
    });
</script>
<script>
   $(document).ready(function() {
    $("#word_count").on('keyup', function() {
        var words = this.value.match(/\S+/g).length;
        if (words > 200) {
            // Split the string on first 200 words and rejoin on spaces
            var trimmed = $(this).val().split(/\s+/, 200).join(" ");
            // Add a space at the end to keep new typing making new words
            $(this).val(trimmed + " ");
        }
        else {
            $('#display_count').text(words);
            $('#word_left').text(200-words);
        }
    });
 }); 
</script>
<script type="application/javascript">

  function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }

</script>
<script type="text/javascript">
var $state = $('#membership1'),
    $province = $('#pro_name1');
$state.change(function() {
    if ($state.val() != 'Non-Member') {
        $province.removeAttr('disabled');
    } else {
        $province.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
var $state1 = $('#membership2'),
    $province1 = $('#pro_name2');
$state1.change(function() {
    if ($state1.val() != 'Non-Member') {
        $province1.removeAttr('disabled');
    } else {
        $province1.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
var $state2 = $('#membership3'),
    $province2 = $('#pro_name3');
$state2.change(function() {
    if ($state2.val() != 'Non-Member') {
        $province2.removeAttr('disabled');
    } else {
        $province2.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
var $state3 = $('#membership4'),
    $province3 = $('#pro_name4');
$state3.change(function() {
    if ($state3.val() != 'Non-Member') {
        $province3.removeAttr('disabled');
    } else {
        $province3.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
var $state4 = $('#membership5'),
    $province4 = $('#pro_name5');
$state4.change(function() {
    if ($state4.val() != 'Non-Member') {
        $province4.removeAttr('disabled');
    } else {
        $province4.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
var $state5 = $('#membership6'),
    $province5 = $('#pro_name6');
$state5.change(function() {
    if ($state5.val() != 'Non-Member') {
        $province5.removeAttr('disabled');
    } else {
        $province5.attr('disabled', 'disabled').val('');
    }
}).trigger('change');  </script>
<script type="text/javascript">
function showDiv(select){
   if(select.value=='YES'){
    document.getElementById('hidden_div').style.display = "block";
    document.getElementById("pgCollegeName").required = true;
    document.getElementById("pgyear").required = true;
   } else{
    document.getElementById('hidden_div').style.display = "none";
    document.getElementById("pgCollegeName").required = false;
    document.getElementById("pgyear").required = false;
   }
}   </script>


