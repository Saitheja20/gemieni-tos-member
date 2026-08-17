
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
                    
                    <form id="myform" method="post" role="form" enctype="multipart/form-data" onsubmit="return valthis1(this)">
					  <!--<h5 style="padding-top:-25px;"><a href="https://tsos.co.in/assets/TOS-ABSTRACT-SUBMISSION-AND-AWARDS-GUIDELINES2024_new.pdf" target="_blank">Click here for abstract submission guidelines and eligibility criteria for awards</a></h5>-->
                       
                     <h5 style="padding-top:-25px;"><a href="https://tsos.co.in/drprofile/admin/assets/pdf/TOS-ABSTRACT-SUBMISSION-AND-AWARDS-GUIDELINES2026_new.pdf" target="_blank">Click here for abstract submission guidelines and eligibility criteria for awards</a></h5>
  
                       
                        <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom">Competitive Sessions</h4> 
                        <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="PaperSession" value="P.Ramchanders_Free_Paper_Session" class="myCheckBox">
                            <label for="pro_consent"> P Ramchander Free Paper Session </label>
                          </div>
                        </div>					
						
                      </div>
					  <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="grand_rounds" value="V.V.Ramana_Rao_Grand_Rounds" class="myCheckBox">
                            <label for="pro_consent"> V V Ramana Rao Grand Rounds  </label>
                          </div>
                        </div>			
						
						
                      </div>
					  <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="poster_session" id="pro_consent" value="Manoj_Mathurs_Poster_Session" class="myCheckBox">
                            <label for="pro_consent"> Manoj Mathur Poster Session </label>
                          </div>
                        </div>			
						
						
                      </div>
					  <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="residents_only" id="pro_consent" value="N_Subramanya_Reddys_Free_paper_Session_(Residents_only)" class="myCheckBox" >
                            <label for="pro_consent" class="label_check" style="margin-left: 0px;    margin-top: -21px;    width: 100%;    float: right;"> N Subramanya Reddy Free Paper Session for Residents </label>
                          </div>
                        </div>			
						
						
                      </div>
					  <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="Video_session" id="pro_consent" value="Swarups_Video_Session" class="myCheckBox" onclick="getgoogleLink(this)">
                            <label for="pro_consent"> Swarup Video Session </label>
                          </div>
                        </div>			
						
						
                      </div>
					  
					  <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="non_competitive" id="pro_consent" value="Non_Competitive_paper_session" class="myCheckBox">
                            <label for="pro_consent"> Non-competitive Free Paper Session </label>
                          </div>
                        </div>			
						
						
                      </div>
						<h4 class="text-orange mt-0 pt-5 ml-15  line-bottom">Instruction Course</h4>
						<div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <input type="checkbox" name="Instruction_Course" value="Instruction_Course" class="myCheckBox">
                            <label for="pro_consent"> Instruction Course </label>
                          </div>
                        </div>					
						
                      </div>
					  <!--<div class="row">-->
       <!--                 <div class="col-sm-6">-->
       <!--                   <div class="form-group">-->
       <!--                     <input type="checkbox" name="Skills_transfer_course" value="Skills_transfer_course" class="myCheckBox">-->
       <!--                     <label for="pro_consent"> Skills Transfer Course </label>-->
       <!--                   </div>-->
       <!--                 </div>					-->
						
       <!--               </div>-->
					  
                  
					  
					  
					  
					  
                        
                        
                      </div>
					  
					  
					  
					  
					  
					  
					  
					  <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom" style="">AUTHOR / INSTRUCTOR INFORMATION</h4> <hr/>
					  
					  
					  
					  
					  
					  
					  
					  
					  
					  
                      <div class="row">
					  <div class="col-sm-4">
                          <div class="form-group">
                            <label for="form_name">Chief Author/ Chief Instructor Name:<small style="color:red">*</small></label>
                            <input id="mobile" name="Chief_Author" class="form-control required" type="text" value="<?php echo $userRecords['fname']; ?>"  placeholder="Chief Author/ Chief Instructor:" required>
                          </div>
                        </div>
						
						
				
					  
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="form_name">TOS Membership Number:<small style="color:red">*</small> <a href="https://tsos.co.in/memberDirectory" target="_blank" data-toggle="tooltip" data-placement="top"title="" data-original-title="Click On Question Mark To Search your LM Number"class="red-tooltip" style="font-size:15px;text-decoration:none;"><small>(?)</small></a><span id="error1" style="color: Red; display: none">* Input digits</span> </label>
                            <input id="phnoe_no" name="TOS_Membership_Number" type="text" placeholder="01234" class="form-control" onkeypress="return IsNumeric(event);"value="<?php echo $userRecords['memberid']; ?>" READONLY>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <div class="form-group">
                            <label for="form_name">Address<small style="color:red">*</small></label>
                            <textarea id="address" name="address" COLS="5" type="text" placeholder="Enter Address" value="" class="form-control"  required ><?php echo $userRecords['Present_Address']; ?></textarea>

						 </div>
                        </div>
                      </div>
                      <div class="row">
                        
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="city">Phone / Mobile: <small style="color:red">*</small>  <span id="error" style="color: Red; display: none">* Input digits (0 - 9)</span> </label>
                            <input name="phone" type="text" placeholder="Enter Phone / Mobile: " max-length="10" class="form-control" id="text1" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" value="<?php echo $userRecords['Mobile']; ?>" required>
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pin_code">E-mail address: <small style="color:red">*</small> </label>
                            <input id="pin_code" name="email" type="email" placeholder="Enter E-mail address" class="form-control" value="<?php echo $userRecords['email']; ?>" required>
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="city">Date of Birth: <small style="color:red">*</small>  <span id="error" style="color: Red; display: none">* Input digits (0 - 9)</span> </label>
                        <input  name="dob"  id="dob" class="datepicker form-control" onChange="showAge()" placeholder="Please select your date of birth"  required /> AGE AS ON YEAR: <span id="age" style="color:red;"><span>
                         
                          </div>
                        </div>
                        <input type="hidden"  name="age" id="age1"  class="form-control age"  value=""/> 
                      </div>
                      	 <div class="row">
                        
							
						  <div class="col-sm-4">
                            <label for="pin_code">Are you currently a postgraduate student or a resident in a DO/MS/MD/DNB Course  <small style="color:red">*</small> </label>
                             <select class="form-control" name="postgraduate" required id="postgraduate" onchange="showDiv(this)">
									<option value="">- - Select Option - - </option>
								
									<option value="YES" id="selectOpt1"> YES </option>
									<option value="NO" id="selectOpt2"> NO </option>
								
									
							</select>
                          
                        </div>
                         <div id="hidden_div">
                        <div class="col-sm-4">
                           
                          <div class="form-group">
                            <label for="pgCollegeName">Name of the college</label>
                            <input id="pgCollegeName" name="pgCollegeName" type="text" placeholder="Enter college name" class="form-control"  value="">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pgyear">currently which  Year of PG</label>
                            <input id="pgyear" name="pgyear" type="text" placeholder="Enter Year of PG" class="form-control"  value="">
                          </div>
                        </div>
                        </div>
                      </div>
                      <div class="row">
                          <div class="col-sm-4">
                            <label for="pin_code">Medical Council Registration No.  <small style="color:red">*</small> </label>
                             <input id="councilno" name="councilno" type="text" placeholder="Enter Council Registration No" required class="form-control"  value="">
                          
                        </div>
                          </div>
                      
                    
                        <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom">Co-Authors / Co-Instructors</h4>
						                      <hr>
					 <div class="row">
                       
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name</label>
                            <input id="pro_membership" name="co_authors_name" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
                        <div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control" name="membership1" id="membership1">
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
							</select>
                        </div>
                        <div id="info1">
						<div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number &nbsp;&nbsp;&nbsp;   </label>
                            <input id="pro_name1" name="membership_number" type="text" placeholder="01234" onkeypress="return isNumberKey(event)" class="form-control" value="">
                          </div>
                        </div>
						</div>
                      </div>
					  
					  <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name <small></small></label>
                            <input id="pro_membership" name="co_authors_name1" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
						<div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control" name="membership2" id="membership2">
						  
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
									
							</select>
                        </div>
						 <div id="info2">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number <small></small></label>
                            <input id="pro_name2" name="membership_number1" type="text" placeholder="Enter Membership Number" class="form-control" value="" onkeypress="return isNumberKey(event)">
                          </div>
                        </div>
                        </div>
                      </div>
					  
					  
					  <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name <small></small></label>
                            <input id="pro_membership" name="co_authors_name2" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
						
						<div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control"  name="membership3" id="membership3">
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
							</select>
                        </div>
						
						
						 <div id="info3">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number <small></small></label>
                            <input id="pro_name3" name="membership_number2" type="text" placeholder="Enter Membership Number" onkeypress="return isNumberKey(event)" class="form-control" value="">
                          </div>
                        </div>
                        </div>
                      </div>
					  
					  
					  
					  <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name <small></small></label>
                            <input id="pro_membership" name="co_authors_name3" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
						
						<div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control"  name="membership4" id="membership4">
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
							</select>
                        </div>
						
						
						 <div id="info4">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number <small></small></label>
                            <input id="pro_name4" name="membership_number3" type="text" placeholder="Enter Membership Number" onkeypress="return isNumberKey(event)" class="form-control" value="">
                          </div>
                        </div>
                        </div>
                      </div>
					  
					  
					  <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name <small></small></label>
                            <input id="pro_membership" name="co_authors_name4" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
						
						<div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control"  name="membership5" id="membership5">
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
							</select>
                        </div>
						
						
						
						
						
						 <div id="info5">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number <small></small></label>
                            <input id="pro_name5" name="membership_number4" type="text" placeholder="Enter Membership Number" class="form-control" value="" onkeypress="return isNumberKey(event)">
                          </div>
                        </div>
                        </div>
                      </div>
					  
					  
					  <div class="row">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_membership">Name <small></small></label>
                            <input id="pro_membership" name="co_authors_name5" type="text" placeholder="Enter Name" class="form-control" onblur="return funMemberShipInfo(this.value,1);" value=""><span id="memidsapn_valid"></span>
                          </div>
                        </div>
						
						<div class="col-sm-4">
						<label for="pro_name">Select Membership</label>
                          <select class="form-control"  name="membership6" id="membership6">
									<option value="">- - Select Option - - </option>
								
									<option value="LM" id="selectOpt1"> LM </option>
									<option value="NRLM" id="selectOpt2"> NRLM </option>
									<option value="LW" id="selectOpt2"> Member Waiting(MW) </option>
									<option value="Non-Member" id="selectOpt2"> Non-Member </option>
									
							</select>
                        </div>
						
						
						
						
						
						 <div id="info6">
                        <div class="col-sm-4">
                          <div class="form-group">
                            <label for="pro_name">Membership Number <small></small></label>
                            <input id="pro_name6" name="membership_number5" type="text" placeholder="Enter Membership Number" class="form-control" value="" onkeypress="return isNumberKey(event)">
                          </div>
                        </div>
                        </div>
                      </div>
				
				  <h4 class="text-orange mt-0 pt-5 ml-15  line-bottom">Guidelines:</h4> 
					  
                      
                      <div class="row">
                        <div class="col-sm-12">
                          <div class="form-group">                  
                           1. Abstracts should be limited to 200 words.<br>

                           2. Abstracts for P Ramchander Free Paper Session, N Subramanya Reddy Free Paper Session for Residents, Non-competitive Free Paper Session and Manoj Mathur Poster Session should be formatted under the headings - Purpose, Methods, Results, Conclusion.<br>

                           3. Abstracts for VV Ramana Rao Grand Rounds and Swarup Video Session should be formatted under the headings - Purpose, Synopsis.<br>

                           4. Abstracts for Instruction Course and Skills Transfer Course should be formatted under the headings - Objective, Course Content.<br>
                           5. A chief author can submit a maximum of two abstracts under each category of paper, poster or video <br>
                          6. A chief instructor can submit a maximum of two instruction courses and two skills transfer courses<br>
                          7. Each submission can have a maximum of 6 co-authors.
						   </div>					   
						<div class="col-sm-12">
                          <div class="form-group"> 
                            <label for="signature">Title of the Abstract<small style="color:red">*</small></label>
                            <textarea style="width:100%;height:50px;" name="abstracttitle"  id="word_count1" required></textarea>
                           <br>
Total word count: <span id="display_count1" style="color:green;font-weight: 600;">0</span> words. Words left: <span id="word_left1" style="color:red;font-weight: 600;">30</span>
                          </div>
                        </div> 
                        <div class="col-sm-12">
                          <div class="form-group">
                            <label for="signature">Abstract<small style="color:red">*</small></label>
                            <textarea style="width:100%;height:250px;" name="description"  id="word_count" required></textarea>
                           <br>
Total word count: <span id="display_count" style="color:green;font-weight: 600;">0</span> words. Words left: <span id="word_left" style="color:red;font-weight: 600;">200</span>
                          </div>
                        </div>            					   
						   <!--<div id="hidden_div1">-->
						   <!--    <div class="col-sm-12">-->
         <!--                 <div class="form-group"> -->
         <!--                   <label for="signature">Link of Video Session (optional)</label>-->
         <!--                   <textarea style="width:100%;height:50px;" name="sessionlink"  id="sessionlink" placeholder="Paste Google Drive link (set permission to “Anyone with the link can view”) "></textarea>-->
         <!--                  <br>-->
         <!--                   <span id="display_count1" style="color:red;font-weight: 600;">Provide Google Drive link with Full Permissions </span>-->
         <!--                 </div>-->
         <!--               </div> -->
						   <!--    </div>-->
                        </div>
                      </div>
					  					  
                      <div class="row">
                        <div class="col-sm-2">
                          <div class="form-group">
                            <input id="form_botcheck" name="form_botcheck" class="form-control" type="hidden" value="">
                            <button type="submit" class="btn btn-block btn-primary btn-theme-colored btn-sm mt-20 pt-10 pb-10" data-loading-text="Please wait..." name="submit" >Submit</button>
                          </div>
                        </div>
                     
                    </form> </div>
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


