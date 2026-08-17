
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Abstract Submission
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
  
  
  
<!--  <div class="box box-primary" style="padding:20px; text-align:center;">-->
    
<!--    <div style="-->
<!--        background: #f8f9fa;-->
<!--        border: 2px solid #dc3545;-->
<!--        border-radius: 10px;-->
<!--        padding: 40px 20px;-->
<!--        margin: 20px auto;-->
<!--        max-width: 800px;-->
<!--    ">-->
<!--        <h2 style="color:#dc3545; font-weight:bold; margin-bottom:15px;">-->
<!--            Abstract Submission is Now Closed-->
<!--        </h2>-->

<!--        <p style="font-size:18px; color:#333; line-height:1.8;">-->
<!--            Thank you for your interest in submitting your abstract.-->
<!--        </p>-->

<!--        <p style="font-size:18px; color:#333; line-height:1.8;">-->
<!--            The abstract submission window has now been closed.-->
<!--        </p>-->

<!--        <p style="font-size:18px; color:#333; line-height:1.8;">-->
<!--            If you have any further queries or need assistance, please contact us at:-->
<!--        </p>-->

<!--        <p style="font-size:20px; font-weight:bold; color:#007bff;">-->
<!--            <a href="mailto:info@tsos.co.in">info@tsos.co.in</a>-->
<!--        </p>-->
<!--    </div>-->

<!--</div>-->
               
               
               
               
                
                
                <div class="box box-primary" style="padding:0; border:none; box-shadow:none; background:transparent;">
    
    <div class="abstract-closed-container">
        <div class="abstract-closed-card">
            
            <div class="icon-section">
                <i class="fa fa-lock"></i>
            </div>

            <h1>Abstract Submission Closed</h1>

            <p class="sub-text">
                Thank you for your interest in participating in the 
                <strong>Telangana Ophthalmological Society (TOS)</strong> scientific sessions.
            </p>

            <p class="description">
                The abstract submission portal is now officially closed.  
                We appreciate all participants who submitted their abstracts.
            </p>

            <div class="contact-box">
                <h4>Need Help?</h4>
                <p>
                    For any further queries regarding submissions, please contact:
                </p>

                <a href="mailto:info@tsos.co.in" class="contact-btn">
                    info@tsos.co.in
                </a>
            </div>

       

        </div>
    </div>

</div>


<style>
.abstract-closed-container {
    min-height: 70vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, #f8f9fc, #eef3ff);
}

.abstract-closed-card {
    background: #ffffff;
    width: 100%;
    max-width: 750px;
    padding: 50px 40px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0px 10px 35px rgba(0,0,0,0.08);
    border-top: 5px solid #1e73be;
}

.icon-section {
    width: 90px;
    height: 90px;
    margin: auto;
    background: #ffeaea;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
}

.icon-section i {
    font-size: 42px;
    color: #dc3545;
}

.abstract-closed-card h1 {
    font-size: 32px;
    font-weight: 700;
    color: #222;
    margin-bottom: 20px;
}

.sub-text {
    font-size: 18px;
    color: #555;
    line-height: 1.8;
    margin-bottom: 15px;
}

.description {
    font-size: 17px;
    color: #666;
    line-height: 1.8;
    margin-bottom: 30px;
}

.contact-box {
    background: #f8fbff;
    padding: 25px;
    border-radius: 12px;
    margin-top: 20px;
}

.contact-box h4 {
    font-size: 22px;
    margin-bottom: 10px;
    color: #1e73be;
}

.contact-box p {
    color: #666;
    margin-bottom: 20px;
}

.contact-btn {
    display: inline-block;
    background: #1e73be;
    color: #fff !important;
    padding: 12px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: 0.3s ease;
}

.contact-btn:hover {
    background: #155a96;
    text-decoration: none;
}

.footer-note {
    margin-top: 30px;
    font-size: 15px;
    color: #888;
}

@media (max-width: 768px) {
    .abstract-closed-card {
        padding: 30px 20px;
    }

    .abstract-closed-card h1 {
        font-size: 24px;
    }

    .sub-text,
    .description {
        font-size: 16px;
    }
}
</style>
               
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
            document.getElementById('myform').action = '<?php echo base_url() ?>submitAbstract';
            isChecked = true;
        };
    };
    if ( !isChecked ) {
        alert( 'Check At least one Checkbox of Competitive Sessions or Instruction Course' );
        document.getElementById('myform').action = '<?php echo base_url() ?>opensubmitAbstract2024';
        return false;
        }   
}
  </script>
  <script>
	function valthis1() {
var checkBoxes = document.getElementsByClassName( 'myCheckBox' );
var isChecked = false;
    for (var i = 0; i < checkBoxes.length; i++) {
        if ( checkBoxes[i].checked ) {
            document.getElementById('myform').action = '<?php echo base_url() ?>submitAbstract2026';
            isChecked = true;
        };
    };
    if ( !isChecked ) {
        alert( 'Check At least one Checkbox of Competitive Sessions or Instruction Course' );
        document.getElementById('myform').action = '<?php echo base_url() ?>opensubmitAbstract2026';
        return false;
        }   
}
  </script>
  <script>
  $('input[type="checkbox"]').on('change', function() {
      if ($(this).val() === "Swarups_Video_Session") {
                  document.getElementById('hidden_div1').style.display = "block";
                  //document.getElementById("sessionlink").required = true;
      }
      else
      {
                 document.getElementById('hidden_div1').style.display = "none";
                 //document.getElementById("sessionlink").required = false;
      }
   $('input[type="checkbox"]').not(this).prop('checked', false);
});
  </script>
  <script>
   $(document).ready(function() {
    $("#word_count1").on('keyup', function() {
        var words = this.value.match(/\S+/g).length;
        if (words > 30) {
            // Split the string on first 200 words and rejoin on spaces
            var trimmed = $(this).val().split(/\s+/, 30).join(" ");
            // Add a space at the end to keep new typing making new words
            $(this).val(trimmed + " ");
        }
        else {
            $('#display_count1').text(words);
            $('#word_left1').text(30-words);
        }
    });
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


