<!doctype html>
<html lang="en">

<head>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
     
<style>
        

/* login_section */
.login{
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    text-align: center;
    background: url(../../img/home/img-31.jpg);
    background-repeat: no-repeat;
    background-position: top;
}
.login .row{
    align-items: center;
    justify-content: center;
    margin: 0;
}
.login_inside_text{
    background-color: #fff;
    box-shadow: 5px 5px 25px 5px #cccccc3a;
    padding:80px 80px;
}
.login_inside_text h3{
    font-size: 25px;
    font-weight:300;
    color: #121212;
    margin-top: 10px;
    margin-bottom: 25px;
}
.login_inside_text img{
    width:100%;
    height: auto;
    margin: 0 auto;
}
.login_input{
    margin: 10px 0;
    position: relative;
}
.login_input input{
    padding:25px 20px;
    font-size: 16px;
    outline: none;
    color: #424242;
    border-radius: 3px;
    border: 1px solid transparent;
    background-color: #fff;
    box-shadow: 0 0 5px rgb(0 0 0 / 20%);
}
.login_input input:focus{
    border: solid 1px #000;
}
.login_input img{
    position: absolute;
    top:15px;
    right:20px;
    width:25px;
}
.login_rembr_sec{
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-align: left;
    margin: 15px 0;
}.login_rembr_sec.join-tos {	    gap: 10px;		    align-items: center;}.login_rembr_sec p {	margin-bottom: 0}/* .login_rembr_sec.join-tos .login_sec_btn {	    margin-bottom: 5px;} */
.login_check a{
   font-size:18px;
    color: #424242;
    margin-bottom: 0;
}
.login_inside_text form .login_sec_btn button{
    font-size: 16px;
    color: #fff;
    padding: 10px 35px;
    width: 100%;
    margin: 15px 0;
    background: linear-gradient(54deg, #9e211a, #d29088);
    border: solid 2px #a93730;
    transition: 0.5s all;
}
.login_inside_text form .login_sec_btn button:hover{
    color:#a93730;
    border: solid 2px #9e211a;
    background: transparent;
}
.login_side_img{
    height: 100%;
     padding: 55px 0; 
    background-color: #fff;
    box-shadow: 0 0 5px rgb(0 0 0 / 20%);
}
.formcls {
    text-align:left;
}.login_inside_text form .login_sec_btn a {	margin-right: 5px;}.login_inside_text form .login_sec_btn a {	text-decoration: none;	    background-color: #b90000;		    border: 2px solid #b90000;	color: #fff;	transition: all .3s ease-in-out;} .login_inside_text form .login_sec_btn a:hover {	background-color: #a30000;}
@media(max-width:1366px){
    .login_side_img{
        padding:50px 0;
    }
}
    </style>
</head>

<body>
    <main class="main">

<section class="login">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="login_sec">
                    <div class="login_inside_text">
                        <img src="https://tsos.co.in/assets/brand/head-logo.webp" alt="company logo">
                        <h3>Sign Into Your Account</h3>
                        <?php
        $this->load->helper('form');
        $error = $this->session->flashdata('error');
        if($error)
        {
            ?>
            <div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $error; ?>                    
            </div>
        <?php }
        $success = $this->session->flashdata('success');
        if($success)
        {
            ?>
            <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $success; ?>                    
            </div>
        <?php } ?>
                        <form action="<?php echo base_url(); ?>loginMe" method="post" >
                            <div class="login_input">
                               <input type="text" class="form-control" placeholder="LM Number(Example:LM123)" name="email" required />
                                <img src="<?php echo base_url(); ?>assets/img/home/mail_login.png" alt="login mail">
                            </div>
                            <div class="login_input">
                                <input type="password" class="form-control" placeholder="Registered Mobile Number / Password" name="password" required />
                                <img src="<?php echo base_url(); ?>assets/img/home/lock.png" alt="login lock image">
                            </div>
                            <div class="login_rembr_sec">
                                 <div class="login_check">
                                        <a href="https://tsos.co.in/memberDirectory">Know your Member Id / Mobile</a> <br>
                                        <!--<a class="" data-bs-toggle="modal" data-bs-target="#staticBackdrop" title="Send Email" href="">Know your Register Mobile</a> -->
                                        
                                       
                                </div>
                                <div class="login_sec_btn">
                                     									  <a href="https://tsos.co.in/JoinUs" class="btn btn-primary btn-block btn-flat" target="_blank">Join Us</a><input type="submit" class="btn btn-primary btn-block btn-flat" value="Sign In" />
                                </div>								
                            </div>														<!-- <div class="login_rembr_sec join-tos">                                 <div class="login_check">                                        <a>											<strong>Note: </strong> <br>											For Abstract Submission he / she should be a TOS Member. <br>											 If you are new? 										</a>                                                                                                               </div>                                <div class="login_sec_btn">                                     <a href="https://tsos.co.in/JoinUs" target="_blank">Join Us Now</a>                                </div>                            </div> -->
                           
                        </form>
                         <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                          <div class="modal-dialog">
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="staticBackdropLabel">Know your Registered Mobile Number</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body formcls">
                                                <form method="POST" action="https://tsos.co.in/drprofile/admin/knowmobile" role="form">
                                            	   <div class="modal-body">
                                            	  <span>LM no</span><br>
                                                    <input name="lm" class="form-control" required="">
                                                  </div>
                                                    <div class="modal-body">
                                            	  <span>Email</span><br>
                                                    <input type="email" name="email1" class="form-control" required="">
                                                  </div>
                                            	  <div class="modal-body">
                                            	  <span>Subject</span><br>
                                                    <input name="subject" class="form-control" required="">
                                                  </div>
                                                 
                                                  <div class="modal-body">
                                            	   <span>Type Message</span><br>
                                                    <textarea name="msg" class="form-control" required=""> </textarea>
                                                  </div>
                                                
                                                  
                                                  
                                                  <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <input type="submit" name="mail" value="mail" class="btn btn-primary">
                                                 
                                            	 </div></form>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="login_side_img">
                    <img src="<?php echo base_url(); ?>assets/img/home/steps-to-follow.png" alt="follow login steps">
                </div>
            </div>
        </div>
    </div>
</section>


        </main>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>