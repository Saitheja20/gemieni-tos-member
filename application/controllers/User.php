<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
error_reporting(0);
            ini_set('display_errors', 0);
require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class User extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        //$config="";
       	$this->load->helper(array('url'));
		$this->load->helper('text'); 
        $this->load->model('user_model');
        $this->isLoggedIn();   
    }
    
    /**
     * This function used to load the first screen of the user
     */
    public function index()
    {
    	$role_id=$this->session->userdata('role');
         if($role_id==ROLE_ADMIN || $role_id==ROLE_ACADMIN || $role_id==ROLE_SCADMIN)
         
        {
        	 $count['today'] = $this->user_model->abstract_today_reg();
           $count['lastyear'] = $this->user_model->abstract_lastyear_reg(); 
        $count['thisyear'] = $this->user_model->abstract_thisyear_reg();
        $count['all'] = $this->user_model->abstract_all_reg();
        $count['pglm'] = $this->user_model->member_pglm_reg(); 
		$count['waitinglm'] = $this->user_model->member_waitinglm_reg(); 
		$count['allmembers'] = $this->user_model->member_allmembers_reg();
		$count['allmemberspaid'] = $this->user_model->member_allmembers_reg_OK();
		$count['lmpaid'] = $this->user_model->member_pglm_reg_ok();
		$count['lmwpaid'] = $this->user_model->member_waitinglm_reg_ok();
		$count['result'] = $this->user_model->member_allmembers_reg11();
		$count['conf_category']=$this->user_model->conference_category_count();
	    //echo "<pre>";
		//print_r($count['conf_category']);die;
		 $this->global['pageTitle'] = 'TOS : Dashboard';
       

		
        $this->loadViews("dashboard", $this->global, $count , NULL);
        }
        else
        {
        	 $this->loadThis();
       
        
        }
    }
    public function becomeLifeMember()
    {
        $this->global['pageTitle'] = 'TOS : Dashboard';
       

		
        $this->loadViews("becomelifemember", $this->global , NULL);
    }
    public function offlinemembership()
    {
      $this->global['pageTitle'] = 'TOS : Dashboard';
       

		
        $this->loadViews("offlinemembership", $this->global , NULL);  
    }
    public function saveofflinemembership()
    {
        $membership="Applied for Life Member";
        $curr_date= date("d-m-Y");
         $sql1 = $this->db->query("select max(LMno) as total from membership");
                   $row1 = $sql1->row_array();
		 
	               $ids= $row1['total'];
                   $idss=$ids+1;
	               $idss="LM".$idss;
	               $my_string=$idss;
	               $sql2 = $this->db->query("select max(LMno) as id from membership");
                   $row2 = $sql2->row_array();
   
	               $id= $row2['id'];
                   $id2=$id+1;
	 		  
	 		  $sql6 = $this->db->query("select max(id) as totalmem from membership");
                   $row6 = $sql6->row_array();
		 
	               $tmem= $row6['totalmem'];
                   $tmems=$tmem+1;
                   
	               $tmember="MEM".date("Y").$tmems;
	               $random=$tmember;
				
	 		  
    				  
                 $post_data=array('randomid'=>$random,
                 'memberid'=>$my_string,
                 'LMno'=>$id2,
                 'membership'=>$membership,
                 'fname'=>$_POST['fname'],
                 'distric'=>$_POST['district'],
                 'Present_Address'=>$_POST['address'],
                 'Mobile'=>$_POST['mobile'],
                 'email'=>$_POST['email'],
                 'cur_date'=>$curr_date,
                 'amount'=>'5000.00',
                 'payment_status'=>'OFFLINE',
                 'reg_from'=>'OFFLINE',
                 'approve'=>'0',
                 'approveddate'=>''
                 );
	     //print_r($post_data);die;
		         $this->db->insert('membership',$post_data);
		         $query2 = $this->db->query("insert into tbl_users (`email`,`password`,`name`,`lm_no`,`mobile`,`roleId`) SELECT `email`,`Mobile`,`fname`,`memberid`,`Mobile`,2 FROM `membership` where randomid='$random'");
				$query3 = $this->db->query("insert into tbl_search (`memberid`,`lmnumber`,`lmid`,`mtype`,`name`,`city`,`mobile`,`email`,`paidtype`,`apptype`) SELECT `randomid`,`memberid`,`LMno`,`membership`,`fname`,`distric`,`Mobile`,`email`,`payment_status`,`reg_from` FROM `membership` where randomid='$random'");
                  $this->session->set_flashdata('success', 'Offline membership is successfull. Thank you.'); 
         redirect('offlinemembership');   
    }
    public function uploadpgcertificate()
    {
       //echo "here";die; 
       $this->load->library('upload');
        $this->load->database();
    
        $lm_no_session = $this->session->userdata('lm_no');
        $clean_lm_no = str_replace('W', '', $lm_no_session); // remove W
    
        // Absolute path to the destination folder
        $destination_path = '/home/tsoscoin/public_html/membership-form/uploads/pg/';
        
        $config['upload_path']   = sys_get_temp_dir(); // upload to temp first
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['file_name']     = uniqid('pg_');
    
        $this->upload->initialize($config);
    
        if (!$this->upload->do_upload('pgcertificate')) {
            echo "Upload Error: " . $this->upload->display_errors();
        } else {
            $upload_data = $this->upload->data();
            $file_name   = $upload_data['file_name'];
            $temp_path   = $upload_data['full_path'];
    
            // Move the file from temp to actual folder
            if (!file_exists($destination_path)) {
                mkdir($destination_path, 0755, true); // make directory if not exist
            }
    
            if (rename($temp_path, $destination_path . $file_name)) {
                // File successfully moved → Update database
                //updating membership table
                
                $data = [
                    'pg_dnbyear' =>$this->input->post('pgcompleteyear'),
                    'lmpg_college' =>$this->input->post('pgcollege'),
                    'Pg_Certificate' => $file_name,
                    'lmchanged'=>3
                ];
    
                $this->db->where('memberid', $lm_no_session); 
                $this->db->update('membership', $data);
                
                // $data = [
                //     'pg_dnbyear' =>$this->input->post('pgcompleteyear'),
                //     'lmpg_college' =>$this->input->post('pgcollege'),
                //     'Pg_Certificate' => $file_name,
                //     'membership'         => 'Applied for Life Member',
                //     'memberid'          => $clean_lm_no,
                //     'lmchanged'=>1
                // ];
    
                // $this->db->where('memberid', $lm_no_session); 
                // $this->db->update('membership', $data);
                
                //updating users table
                
                // $usersdata = [
                //     'lm_no'          => $clean_lm_no,
                    
                // ];
    
                // $this->db->where('lm_no', $lm_no_session); 
                // $this->db->update('tbl_users', $usersdata);
                
                //updating search table
                
                // $usersdata = [
                //     'lmnumber'          => $clean_lm_no,
                //     'mtype'         => 'Applied for Life Member',
                    
                // ];
    
                // $this->db->where('lmnumber', $lm_no_session); 
                // $this->db->update('tbl_search', $usersdata);
                
                // Optional: Update session
                // $this->session->set_userdata('lm_no', $clean_lm_no);
    
               
                $this->session->set_flashdata('success', 'Certificate uploaded and Will confirm your membership type after verification. Thank you.'); 
         redirect('becomeLifeMember');
            } else {
              
                $this->session->set_flashdata('error', 'Failed to upload your pg certificate. please contact 93908 07611'); 
         redirect('becomeLifeMember');
            }
        }
    }
    public function viewWaitingList(){
        //echo "here";die;
        $isLoggedInRole = $this->session->userdata('role');
        if($isLoggedInRole==1){
            $this->global['pageTitle'] = 'TOS : Dashboard';
        $data['userRecords'] = $this->user_model->viewWaitingMembers();
       // echo "<pre>";print_r($data);die;
       $this->loadViews("waitingmembers", $this->global ,$data, NULL);
        }
        else{
            echo "no authentication";die;
        }
        
    }
    public function approveAsLifeMember($id,$memberid){
       //echo "here";die;
        $isLoggedInRole = $this->session->userdata('role');
        if($isLoggedInRole==1){
            $clean_lm_no = str_replace('W', '', $memberid); // remove W
            $data = [
                    'membership'         => 'Applied for Life Member',
                    'memberid'          => $clean_lm_no,
                    'lmchanged'=>1
                ];
    
                $this->db->where('id', $id); 
                $this->db->update('membership', $data);
                $usersdata = [
                    'lm_no'          => $clean_lm_no,
                    
                ];
    
                $this->db->where('lm_no', $memberid); 
                $this->db->update('tbl_users', $usersdata);
                
                $this->db->where('lmnumber', $memberid);
                $query333 = $this->db->get('tbl_search');
                
                if ($query333->num_rows() == 0) {
                   
                    $this->db->where('memberid', $clean_lm_no);
                    $member = $this->db->get('membership')->row();
                
                    if ($member) {
                        
                        $datasearch = [
                            'memberid'=>$member->randomid,
                            'lmid'=>$member->LMno,
                            'lmnumber' => $clean_lm_no,
                            'mtype'=>$member->membership,
                            'name'     => $member->fname,
                            'city'     => $member->city,
                            'mobile'   => $member->Mobile,
                            'email'    => $member->email,
                            'paidtype'=>'OFFLINE',
                            'apptype'=>$member->reg_from,
                            'image'=>$member->photo,
                        ];
                
                        // 4. Insert into tbl_search
                        $this->db->insert('tbl_search', $datasearch);
                    }
                }
                else {
               $searchdata = [
                    'lmnumber'          => $clean_lm_no,
                    'mtype'         => 'Applied for Life Member',
                    
                ];
    
                $this->db->where('lmnumber', $memberid); 
                $this->db->update('tbl_search', $searchdata);
                }
                $this->session->set_flashdata('success', 'member verified Successfully.'); 
                redirect('viewWaitingList');
            } else {
              
                $this->session->set_flashdata('error', 'Failed to verify the member. please check the update.'); 
         redirect('viewWaitingList');
            }
         
    }
    function annual_conf_mem_info()
    {
		
            $mem_id = $this->uri->segment(2);   
            $data['userRecords'] = $this->user_model->annual_conf_mem_info($mem_id);        
		
            $this->global['pageTitle'] = 'TOS : User Member History';
            
            $this->loadViews("annual_conf_mem", $this->global, $data, NULL);
                
    } 

    public function conference_category(){
        //echo "dfs";die;
        $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
		// echo $this->uri->segment(3);
		  $category = array(1=>'Member of TOS','National Faculty','NON Member of TOS','Post Graduates','TOS Member Above 70 Years','Trade Delegate');
		  
		  if($this->uri->segment(2)==true)
		  {
		  //echo "here";die;
		  $data['category_type']=$category[$this->uri->segment(2)];
		  $this->global['pageTitle'] = 'TOS : Dashboard';
		  $data['userRecords']=$this->user_model->category_list_New($data['category_type']);
		  }
		  else
		  {
		  //echo "here1";die;
		  $data['category_type']='All';
		  $this->global['pageTitle'] = 'TOS : Dashboard';
		 $data['userRecords']=$this->user_model->category_list($data['category_type']);
		  }
		 
		 $this->loadviews('category_lists',$this->global,$data,NULL); 
	}
    public function conference_category1(){
        $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
		
		
		 
		 
		 $category = array(1=>'Member of TOS','NON Member of TOS','Post Graduates','TOS Member Above 70 Years');
		  if($this->uri->segment(2)==true)
		  $data['category_type']=$category[$this->uri->segment(2)];
		  else
		  $data['category_type']='All';
		 $this->global['pageTitle'] = 'TOS : Dashboard';
		 $data['userRecords']=$this->user_model->category_list1($searchText);
		 $this->loadviews('category_lists',$this->global,$data,NULL); 
	
	}
    function tsosAbstractOpen()
		{
		 
		    $url = 'https://app.spearon.com/WAPS01/';
            $data = array(
            'userId' => '987654',
            'ownerId' => '21127',
            'toNumber' => '9390907611',
            'msgType' => 'text',
            'templateName' => 'abstract_submission_open_alert',
            'langCode' => 'en_US',
            'varValues' => array(
                            array(
                               'type' =>'text',
                               'text' =>'Bhagyanagar TOSCON - 2023',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'https://cutt.ly/w4wB9U1',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'Dr.Rishi Swarup',
                               ),
                              
                            ),
        );
        //echo "<pre>";print_r($data);die;   
            
$options = array(
        'http' => array(
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    )
);

$context  = stream_context_create($options);
//echo $context;die;
$result = file_get_contents( $url, false, $context );
$response = json_decode( $result );
echo "<pre>";print_r($response);echo "<br>";
                        
                        
		}
		function EventregistrationConfirmed_whatsmsg()
		{
		 
		    $url = 'https://app.spearon.com/WAPS01/';
            $data = array(
            'userId' => '987654',
            'ownerId' => '21127',
            'toNumber' => '9502845884',
            'msgType' => 'text',
            'templateName' => 'event_registration_confirmed',
            'langCode' => 'en_US',
            'varValues' => array(
                            array(
                               'type' =>'text',
                               'text' =>'Bhagyanagar TOSCON - 2023',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'from July 7-9th 2023 at HYD',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'TOSCON2023123',
                               ),
                              
                            ),
        );
        //echo "<pre>";print_r($data);die;   
            
$options = array(
        'http' => array(
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    )
);

$context  = stream_context_create($options);
$result = file_get_contents( $url, false, $context );
$response = json_decode( $result );
echo "<pre>";print_r($response);echo "<br>";
                       
		}
    function EventregistrationConfirmed_whatsmsg1()
		{
		  $numbers=$this->user_model->memberMobile_list(); 
		  //echo "<pre>";print_r($numbers);die;
		 
		  foreach($numbers as $number)
                        { 
            if(!empty($number->Mobile))
            {
		    $url = 'https://app.spearon.com/WAPS01/';
            $data = array(
            'userId' => '987654',
            'ownerId' => '21127',
            'toNumber' => $number->Mobile,
            'msgType' => 'text',
            'templateName' => 'abstract_submission_open_alert',
            'langCode' => 'en_US',
            'varValues' => array(
                            array(
                               'type' =>'text',
                               'text' =>'Bhagyanagar TOSCON - 2023',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'https://cutt.ly/w4wB9U1',
                               ),
                               array(
                               'type' =>'text',
                               'text' =>'Dr.Rishi Swarup',
                               ),
                              
                            ),
        );
        //echo "<pre>";print_r($data);die;   
            
$options = array(
        'http' => array(
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    )
);

$context  = stream_context_create($options);
$result = file_get_contents( $url, false, $context );
$response = json_decode( $result );
echo "<pre>";print_r($response);echo "<br>";
                        }
                        }
		}
     public function AddProfile($email=null)
   {
       
      //echo $email;die;
      $data['forphoto']=$this->user_model->memberHistoryWithLM($email);
       $data['userRecords'] = $this->user_model->DoctorProfile($email);
           //echo "<pre>";print_r($data);die;
        $this->global['pageTitle'] = 'TOS : Doctor Profile';
           
        $this->loadViews("AddProfile", $this->global, $data, NULL);
    
   }

     	function Atompaymentsearchpage()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        { 
           
	     $this->loadViews("atomsearch", $this->global, NULL);	
    	//	redirect("User/sendEmailtomembers");		 
		  }
		  
		  
          
        }
        
        	function Atompaymentsearchpage2()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        { 
           
	     $this->loadViews("atomsearch2", $this->global, NULL);	
    	//	redirect("User/sendEmailtomembers");		 
		  }
		  
		  
          
        }
        
        
        // for membership status check
        function AtomMembershipPaymentSearchPage()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        { 
           
	     $this->loadViews("atomsearchformembership", $this->global, NULL);	
    	//	redirect("User/sendEmailtomembers");		 
		  }
		  
		  
          
        }
        
        
        
        
        public function Atompaymentsearchdetails()
{
    // Log start
    log_message('error', '=== Atompaymentsearchdetails START ===');

    // Load second database
    $db2 = $this->load->database('conference_2026', TRUE);

    if (!$db2) {
        log_message('error', 'DB2 connection failed');
    } else {
        log_message('error', 'DB2 connected successfully');
    }

    // Get input safely
    $regid = trim($this->input->post("registerid", TRUE));
    log_message('error', 'Input registerid: ' . $regid);

    $this->global['pageTitle'] = 'TOS : Dashboard';

    // Check empty input
    if (empty($regid)) {
        log_message('error', 'Register ID is empty');

        $data['userRecords'] = [];
        $data['message'] = "Please enter Register ID or Phone number";
        $this->loadViews("Atompaymentsearchpage", $this->global, $data, NULL);
        return;
    }

    // Build query
    $db2->select('*');
    $db2->from('payment_details as BaseTbl');

    // Safer condition (avoid group_start issues in older CI)
    // $db2->where("(BaseTbl.registerid = ".$db2->escape($regid)." 
    //              OR BaseTbl.phone = ".$db2->escape($regid).")");
    
       $db2->where("(BaseTbl.register_id = ".$db2->escape($regid)." 
                 OR BaseTbl.Mobile = ".$db2->escape($regid).")");

    $db2->order_by("id", "DESC");

    // Execute query
    $query = $db2->get();

    // Check query error
    if (!$query) {
        $error = $db2->error();
        log_message('error', 'DB Query Failed: ' . print_r($error, true));
        log_message('error', 'Last Query: ' . $db2->last_query());

        echo "Database Error. Check logs.";
        return;
    }

    log_message('error', 'Last Query: ' . $db2->last_query());

    $result = $query->result();
    log_message('error', 'Result Count: ' . count($result));

    // Handle result
    if (!empty($result)) {
        $data['userRecords'] = $result;
        $data['message'] = "";
        log_message('error', 'Records found');
    } else {
        $data['userRecords'] = [];
        $data['message'] = "No records found";
        log_message('error', 'No records found');
    }

    log_message('error', 'Loading view Atompaymentsearchpage');

    $this->loadViews("atomsearch", $this->global, $data, NULL);

    log_message('error', '=== Atompaymentsearchdetails END ===');
}





// for membership Atompay search

public function AtomMembershipPaymentSearchDetails()
{
    log_message('error', '=== AtomMembershipPaymentSearchDetails START ===');

    // ✅ Default DB is already loaded as $this->db

    // Get input
    $regid = trim($this->input->post("registerid", TRUE));
    log_message('error', 'Input registerid: ' . $regid);

    $this->global['pageTitle'] = 'TOS : Dashboard';

    if (empty($regid)) {
        log_message('error', 'Register ID is empty');

        $data['userRecords'] = [];
        $data['message'] = "Please enter Register ID or Phone number";
        $this->loadViews("atomsearch", $this->global, $data, NULL);
        return;
    }

    // ✅ Use default DB
    $this->db->select('*');
    $this->db->from('MemberPaymentDetails as BaseTbl');

    // $this->db->where("(BaseTbl.register_id = ".$this->db->escape($regid)." 
    //                   OR BaseTbl.Mobile = ".$this->db->escape($regid).")");
    
    $this->db->where("(BaseTbl.randomid = ".$this->db->escape($regid)." 
                  OR BaseTbl.Mobile = ".$this->db->escape($regid).")");

    $this->db->order_by("id", "DESC");

    $query = $this->db->get();

    if (!$query) {
        log_message('error', 'DB Error: ' . print_r($this->db->error(), true));
        log_message('error', 'Query: ' . $this->db->last_query());

        echo "Database Error. Check logs.";
        return;
    }

    log_message('error', 'Query: ' . $this->db->last_query());

    $result = $query->result();
    log_message('error', 'Result Count: ' . count($result));

    $data['userRecords'] = $result;
    $data['message'] = empty($result) ? "No records found" : "";

    $this->loadViews("atomsearch2", $this->global, $data, NULL);

    log_message('error', '=== END ===');
}
//   public function AtomMembershipPaymentSearchDetails()
// {
//     // Log start
//     log_message('error', '=== Atompaymentsearchdetails START ===');

//     // Load second database
//     $db2 = $this->load->database('conference_2026', TRUE);

//     if (!$db2) {
//         log_message('error', 'DB2 connection failed');
//     } else {
//         log_message('error', 'DB2 connected successfully');
//     }

//     // Get input safely
//     $regid = trim($this->input->post("registerid", TRUE));
//     log_message('error', 'Input registerid: ' . $regid);

//     $this->global['pageTitle'] = 'TOS : Dashboard';

//     // Check empty input
//     if (empty($regid)) {
//         log_message('error', 'Register ID is empty');

//         $data['userRecords'] = [];
//         $data['message'] = "Please enter Register ID or Phone number";
//         $this->loadViews("Atompaymentsearchpage", $this->global, $data, NULL);
//         return;
//     }

//     // Build query
//     $db2->select('*');
//     $db2->from('payment_details as BaseTbl');

//     // Safer condition (avoid group_start issues in older CI)
//     // $db2->where("(BaseTbl.registerid = ".$db2->escape($regid)." 
//     //              OR BaseTbl.phone = ".$db2->escape($regid).")");
    
//       $db2->where("(BaseTbl.register_id = ".$db2->escape($regid)." 
//                  OR BaseTbl.Mobile = ".$db2->escape($regid).")");

//     $db2->order_by("id", "DESC");

//     // Execute query
//     $query = $db2->get();

//     // Check query error
//     if (!$query) {
//         $error = $db2->error();
//         log_message('error', 'DB Query Failed: ' . print_r($error, true));
//         log_message('error', 'Last Query: ' . $db2->last_query());

//         echo "Database Error. Check logs.";
//         return;
//     }

//     log_message('error', 'Last Query: ' . $db2->last_query());

//     $result = $query->result();
//     log_message('error', 'Result Count: ' . count($result));

//     // Handle result
//     if (!empty($result)) {
//         $data['userRecords'] = $result;
//         $data['message'] = "";
//         log_message('error', 'Records found');
//     } else {
//         $data['userRecords'] = [];
//         $data['message'] = "No records found";
//         log_message('error', 'No records found');
//     }

//     log_message('error', 'Loading view Atompaymentsearchpage');

//     $this->loadViews("atomsearch", $this->global, $data, NULL);

//     log_message('error', '=== Atompaymentsearchdetails END ===');
// }


        
        
// 	 public function Atompaymentsearchdetails()
//     {
//          $isLoggedIn = $this->session->userdata('lm_no');
//          $email = $this->session->userdata('email');
//         $regid=$this->input->post("registerid");
       
// 		 $this->global['pageTitle'] = 'TOS : Dashboard';
// 		 $where = "BaseTbl.registerid='".$regid."' OR BaseTbl.phone='".$regid."'";
//           $this->db->select('*');
//           $this->db->from('atompaymentdetils as BaseTbl');
// 	      $this->db->where($where); 
// 		  $this->db->order_by("id", "DESC");
//          $query = $this->db->get();
//          $data['userRecords'] = $query->result();
		
//       //print_r($data);die;
		
//         $this->loadViews("atomsearch", $this->global ,$data, NULL);
        
//     }


// saitheja sk edits

// public function Atompaymentsearchdetails()
// {
//     $db2 = $this->load->database('conference_2026', TRUE);

//     $regid = $this->input->post("registerid");

//     $this->global['pageTitle'] = 'TOS : Dashboard';

//     $where = "BaseTbl.registerid='".$regid."' OR BaseTbl.phone='".$regid."'";

//     $db2->select('*');
//     $db2->from('payment_details as BaseTbl');
//     $db2->where($where);
//     $db2->order_by("id", "DESC");

//     $query = $db2->get();

//     $data['userRecords'] = $query->result();

//     $this->loadViews("atomsearch", $this->global, $data, NULL);
// }

// public function Atompaymentsearchdetails()
// {
//     // Load second database
//     $db2 = $this->load->database('conference_2026', TRUE);

//     // Get input safely
//     $regid = trim($this->input->post("registerid", TRUE));

//     $this->global['pageTitle'] = 'TOS : Dashboard';

//     // Check empty input
//     if (empty($regid)) {
//         $data['userRecords'] = [];
//         $data['message'] = "Please enter Register ID or Phone number";
//         $this->loadViews("atomsearch", $this->global, $data, NULL);
//         return;
//     }

//     // Build query safely
//     $db2->select('*');
//     $db2->from('payment_details as BaseTbl');

//     $db2->group_start();
//     $db2->where('BaseTbl.registerid', $regid);
//     $db2->or_where('BaseTbl.phone', $regid);
//     $db2->group_end();

//     $db2->order_by("id", "DESC");

//     $query = $db2->get();

//     $result = $query->result();

//     // Handle result
//     if (!empty($result)) {
//         $data['userRecords'] = $result;
//         $data['message'] = "";
//     } else {
//         $data['userRecords'] = [];
//         $data['message'] = "No records found";
//     }

//     // Load view  Atompaymentsearchpage
//     // $this->loadViews("atomsearch", $this->global, $data, NULL);
    
//       $this->loadViews("Atompaymentsearchpage", $this->global, $data, NULL);
// }
	
		 public function Abstractsubmissionview()
    {
         $isLoggedIn = $this->session->userdata('lm_no');
         $email = $this->session->userdata('email');
       
		 $this->global['pageTitle'] = 'TOS : Dashboard';
       
      $data['userRecords'] = $this->user_model->get_allAbstractsby();
		
        $this->loadViews("Abstractsubmission_vew", $this->global ,$data, NULL);
        
    }
    function AdminChangePassword()
    {
        if($this->isAdmin() == TRUE)
         
        {
            $this->loadThis();
        }
        else
        {
            $data['lmno'] = $this->session->userdata('lm_no');
            $this->global['pageTitle'] = 'TOS : Change password';
	        $this->loadViews("adminchangepassword", $this->global,$data, NULL);  
        }
    }
      public function Profile($email=null)
   {
       $email = $this->session->userdata('lm_no');
       // echo $email = $this->session->userdata('email');
      //echo $email;die;
      $data['forphoto']=$this->user_model->memberHistoryWithLM($email);
       $data['profile1'] = $this->user_model->DoctorProfile($email);
	   $data['profile']=$this->user_model->DoctorViewProfile($email);
           //echo "<pre>";print_r($data);die;
        $this->global['pageTitle'] = 'TOS : Doctor Profile';
           
        $this->loadViews("Profile", $this->global, $data, NULL);
    
   }
    function ChangePasswords()
{
 
  
          $data['lmno'] = $this->session->userdata('lm_no');
            $this->global['pageTitle'] = 'TOS : Change password';
	     $this->loadViews("changepasswords", $this->global,$data, NULL);	
     
		  
		  
   
}
function AdminPasswordchange()
{
    
   
 if($this->isAdmin() == TRUE)
         
   {
     $this->loadThis();
    }
    else
      {
     $lmno = $this->session->userdata('lm_no'); 
   $oldPassword = $this->input->post('oldPassword');
   $cNewPassword = $this->input->post('cNewPassword');
   $newPassword = $this->input->post('newPassword');
   if($cNewPassword==$newPassword)
   {
      $data['userRecords'] = $this->user_model->get_change($lmno,$oldPassword);
      $fetechedpassword=$data['userRecords']['password'];
      if($fetechedpassword==$oldPassword)
      {
         $result = $this->user_model->get_updatechange($lmno,$newPassword); 
         if($result == true)
                {
                    $this->session->set_flashdata('success', 'Password has been updated successfully');
                }
                else
                {
                    $this->session->set_flashdata('error', 'failed to update the password');
                }
                
                redirect('ChangePassword');
         
      }
      else
      {
         $this->session->set_flashdata('error', 'Please enter correct Old password '); 
         redirect('ChangePassword');
      }
   }
   else
      {
         $this->session->set_flashdata('error', 'New password and Confirm password Mismatched'); 
         redirect('ChangePassword');
      }
   
   
}
}
function Passwordchange()
{

     $lmno = $this->session->userdata('lm_no'); 
   $oldPassword = $this->input->post('oldPassword');
   $cNewPassword = $this->input->post('cNewPassword');
   $newPassword = $this->input->post('newPassword');
   if($cNewPassword==$newPassword)
   {
      $data['userRecords'] = $this->user_model->get_change($lmno,$oldPassword);
      $fetechedpassword=$data['userRecords']['password'];
      if($fetechedpassword==$oldPassword)
      {
         $result = $this->user_model->get_updatechange($lmno,$newPassword); 
         if($result == true)
                {
                    $this->session->set_flashdata('success', 'Password has been updated successfully');
                }
                else
                {
                    $this->session->set_flashdata('error', 'failed to update the password');
                }
                
                redirect('ChangePassword');
         
      }
      else
      {
         $this->session->set_flashdata('error', 'Please enter correct Old password '); 
         redirect('ChangePassword');
      }
   }
   else
      {
         $this->session->set_flashdata('error', 'New password and Confirm password Mismatched'); 
         redirect('ChangePassword');
      }
   
   
}
 function testabstract()
 {
	 //echo "dd";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : View Doctor Profile';
    $data['userRecords'] = $this->user_model->basic_details();
	//echo "<pre>";print_r($data);die;	        
    $this->loadViews("testAbstractsubmission", $this->global,$data, NULL);	
 }
 function QuizSubmissions()
 {
     $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
		// echo $this->uri->segment(3);
		 // $category = array(1=>'Member of TOS','National Faculty','NON Member of TOS','Post Graduates','TOS Member Above 70 Years','Trade Delegate');
		  
		  if(!$data['searchText']=='')
		  {
		  //echo "here";die;
		 // $data['category_type']=$category[$this->uri->segment(2)];
		  $this->global['pageTitle'] = 'TOS : Dashboard';
		  $data['userRecords']=$this->user_model->quiz_list_New($data['searchText']);
		  }
		  else
		  {
		  //echo "here1";die;
		  $data['category_type']='All';
		  $this->global['pageTitle'] = 'TOS : Dashboard';
		 $data['userRecords']=$this->user_model->quiz_list($data['searchText']);
		 //echo "<pre>";print_r($data['userRecords']);die;
		  }
		 
		 $this->loadviews('quiz_lists',$this->global,$data,NULL); 
 }
function Quiz()
{
    //echo "under Construction";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : View Doctor Profile';
   // $this->session->set_flashdata('message_name', 'Abstract successfully Submitted');
   // $data['userRecords'] = $this->user_model->basic_details();
	       
    $this->loadViews("quiz", $this->global, NULL);
  
}
function SubmitQuizParticipants()
{
      
  $result=$this->user_model->SubmitQuizParticipants($_POST); 
  if($result)
  {
       $data['userRecords'] = $this->user_model->get_quiz_participants($result);
		$this->session->set_flashdata('message_name', 'Quiz Participants details got successfully Submitted');
        $this->global['pageTitle'] = 'TOS : View Quiz';
            
        $this->loadViews("view_quiz", $this->global, $data, NULL);
     // redirect('Quiz'); 
  }
  else{
     $data['userRecords'] = $this->user_model->get_quiz_participants($result);
		$this->session->set_flashdata('message_name', 'Something Went Wrong');
        $this->global['pageTitle'] = 'TOS : View Quiz';
            
        $this->loadViews("view_quiz", $this->global, $data, NULL);
  }
  
}

   function Abstractsubmission()
 {
	 //echo "dd";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : Abstract Submission';
    $data['userRecords'] = $this->user_model->basic_details();
	//echo "<pre>";print_r($data);die;	        
   // $this->loadViews("Abstractsubmission", $this->global,$data, NULL);
    // $this->loadViews("closeabstract", $this->global,$data, NULL);
 }
  function Abstractsubmissiontest()
 {
	 //echo "dd";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : View Doctor Profile';
    $data['userRecords'] = $this->user_model->basic_details();
	//echo "<pre>";print_r($data);die;	        
   // $this->loadViews("Abstractsubmission", $this->global,$data, NULL);
    $this->loadViews("closeabstract", $this->global,$data, NULL);
 }
 function Abstractsubmission2026()
 {
	 //echo "dd";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : View Doctor Profile';
    $data['userRecords'] = $this->user_model->basic_details();
	//echo "<pre>";print_r($data);die;	        
    $this->loadViews("Abstractsubmission", $this->global,$data, NULL);
    //$this->loadViews("closeabstract", $this->global,$data, NULL);
 }
 
  function ClosedAbstractsubmission2026()
 {
	 //echo "dd";die;
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : Closed abstract Submission';
    $data['userRecords'] = $this->user_model->basic_details();
	//echo "<pre>";print_r($data);die;	        
    $this->loadViews("ClosedAbstractsubmission", $this->global,$data, NULL);
    //$this->loadViews("closeabstract", $this->global,$data, NULL);
 }
 
//  this is the actual submit abstract working function
 function submitAbstract_test()
{
	//echo "<pre>";print_r($_POST);DIE;
	    // echo "please wait";die;	
		$this->load->helper('url');
        $this->load->database();
       

		
		$data['result']=$this->user_model->SaveAbstractSubmissiontest($_POST);
        if($data){
			
		  $printno= $data['result']['printno'];
      $Chief_Author= $data['result']['Chief_Author'];
	  $Chief_Author1= explode(' ', $Chief_Author);
	  $namess=implode("%20",$Chief_Author1);
	  $email_officer= $data['result']['email_officer'];
	  $login_email=$data['result']['TOS_Membership_Number'];
	  $abstractfor=$data['result']['abstractfor'];
	  $words1 = explode(' ',$abstractfor);
	  $string1=implode("%20",$words1);
	  $phone=$data['result']['phone'];
	   $abstracttitle=$data['result']['abstracttitle'];
   $to      = $email_officer;
   
//   $subject = "Dear ".$Chief_Author.", your Request has been successfully submitted !! ";
   
//   $message = "Dear " .$Chief_Author. " Your Abstract Submission login Details, Your user name is ".$login_email." <br> Password is " .$phone.
        //   "<p>Thank you for submitting the abstract " .$abstracttitle. " for the session " .$abstractfor. " for presentation at TOS 2026. It will undergo the due process of peer review and the results will be informed to you</p>
//           <p><br>
//           Sincerely,<br>
//           Dr Rishi Swarup<br>
//  Chairman, Scientific Committee - TOS<br>
 
//  e-mail: tos.scientific@gmail.com<br>
//  SMS/WhatsApp: 98858-12617<br>
//           </p>";

     $subject = "Dear ".$Chief_Author.", your abstract has been successfully submitted – TOS " . date('Y') .".";


        $message = "Dear " . $Chief_Author . ",<br><br>
        
                            Greetings from TOS " . date('Y') . ".<br><br>
                            
                            Thank you for submitting your abstract titled <b>" . $abstracttitle . "</b> for the session <b>" . $abstractfor . "</b> for presentation at TOS 2026. Your submission has been successfully received and will undergo the peer review process. The results will be communicated to you in due course.<br><br>
                            
                            Please find your login details below:<br><br>
                            
                            <b>Username:</b> " . $login_email . "<br>
                            <b>Password:</b> " . $phone . "<br><br>
                            
                            We kindly request you to keep these credentials confidential.<br><br>
                            
                            Sincerely,<br>
                            Dr. Rishi Swarup<br>
                            Chairman, Scientific Committee – TOS<br>
                            
                            Email: tos.scientific@gmail.com<br>
                            SMS/WhatsApp: 9885812617<br>";
          
          $this->load->library('email');

// load email2 config
$this->config->load('email2', TRUE);

// get config array
$email_config = $this->config->item('email2');

// initialize email with gmail config
$this->email->initialize($email_config);

$this->email->from('info@tsos.co.in', 'TOS Scientific');
$this->email->to($email_officer);
$this->email->bcc('noreply.tsos@gmail.com');
$this->email->subject($subject);
$this->email->message($message);

if ($this->email->send()) {
    // success
      // ✅ SUCCESS LOG
    log_message('error', 'Email sent successfully to: '.$email_officer);

} else {
     // ❌ ERROR LOG
     log_message('error', 'Email failed: '.$error);

    echo $this->email->print_debugger();
    die;
}
//   $from="tos.scientific@gmail.com";    
//   $headers = 'From: info@tsos.co.in' . "\r\n" .
//     'Reply-To: info@tsos.co.in' . "\r\n" .
//     'X-Mailer: PHP/' . phpversion();
//     $headers = "MIME-Version: 1.0"."\r\n";
// 	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

      // Thats all.. Now we need to send this mail... :)
//       if (@mail($to, $subject, $message, $headers))
// 	  {
// 	  }
		 
		 redirect('Abstrct_print_2026');  
		}
		else{
		 
		}
			
}





function submitAbstract()
{
	//echo "<pre>";print_r($_POST);DIE;
	    // echo "please wait";die;	
		$this->load->helper('url');
        $this->load->database();
       

		
		$data['result']=$this->user_model->SaveAbstractSubmission($_POST);
        if($data){
			
		  $printno= $data['result']['printno'];
      $Chief_Author= $data['result']['Chief_Author'];
	  $Chief_Author1= explode(' ', $Chief_Author);
	  $namess=implode("%20",$Chief_Author1);
	  $email_officer= $data['result']['email_officer'];
	  $login_email=$data['result']['TOS_Membership_Number'];
	  $abstractfor=$data['result']['abstractfor'];
	  $words1 = explode(' ',$abstractfor);
	  $string1=implode("%20",$words1);
	  $phone=$data['result']['phone'];
	   $abstracttitle=$data['result']['abstracttitle'];
   $to      = $email_officer;
   
   $subject = "Dear ".$Chief_Author.", your Request has been successfully submitted !! ";
  $message = "Dear " .$Chief_Author. " Your Abstract Submition login Details, Your user name is ".$login_email." <br> Password is" .$phone.
          "<p>Thank you for submitting the abstract " .$abstracttitle. " for the session " .$abstractfor. " for presentation at TOS 2021. It will undergo the due process of peer review and the results will be informed to you</p>
          <p><br>
          Sincerely,<br>
          Dr Rishi Swarup<br>
 Chairman, Scientific Committee - TOS<br>
 
 e-mail: tos.scientific@gmail.com<br>
 SMS/WhatsApp: 98858-12617<br>
          </p>";
  $from="tos.scientific@gmail.com";    
  $headers = 'From: info@tsos.co.in' . "\r\n" .
    'Reply-To: info@tsos.co.in' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
    $headers = "MIME-Version: 1.0"."\r\n";
	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

      // Thats all.. Now we need to send this mail... :)
      if (@mail($to, $subject, $message, $headers))
	  {
	  }
		 
		 redirect('Abstrct_print');  
		}
		else{
		 
		}
			
}
    function testsubmitAbstract()
{
	//echo "<pre>";print_r($_POST);DIE;
	    // echo "please wait";die;	
		$this->load->helper('url');
        $this->load->database();
       

		
		$data['result']=$this->user_model->SaveAbstractSubmission1($_POST);
        if($data){
           // echo "<pre>";print_r($data);die;
           
      $printno= $data['result']['printno'];
      $Chief_Author= $data['result']['Chief_Author'];
	  $Chief_Author1= explode(' ', $Chief_Author);
	  $namess=implode("%20",$Chief_Author1);
	  $email_officer= $data['result']['email_officer'];
	  $login_email=$data['result']['TOS_Membership_Number'];
	  $abstractfor=$data['result']['abstractfor'];
	  $words1 = explode(' ',$abstractfor);
	  $string1=implode("%20",$words1);
	  $phone=$data['result']['phone'];
	   
   $to      = $email_officer;
   
   $subject = "Dear ".$Chief_Author.", your Request has been successfully submitted !! ";
 $message = "Dear " .$Chief_Author. "Your Abstract Submition login Details, Your user name is ".$login_email." <br> Password is" .$phone.
          "<p>Thank you for submitting the abstract for the session " .$abstractfor. " for presentation at TOS 2020. It will undergo the due process of peer review and the results will be informed to you</p>
          <p><br>
          Sincerely,<br>
          Dr Rishi Swarup<br>
 Chairman, Scientific Committee - TOS<br>
 
 e-mail: tos.scientific@gmail.com<br>
 SMS/WhatsApp: 98858-12617<br>
          </p>";
  $from="tos.scientific@gmail.com";    
  $headers = 'From: info@tsos.co.in' . "\r\n" .
    'Reply-To: info@tsos.co.in' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
    $headers = "MIME-Version: 1.0"."\r\n";
	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

      // Thats all.. Now we need to send this mail... :)
      if (@mail($to, $subject, $message, $headers))
	  {
	  }
       
        
		 
		 redirect('Abstrct_print');  
		}
		else
		{
		 
		}
			
}
public function email_send2($email_officer,$htmlContent){
       //$this->load->library('email');
    //echo "$htmlContent";die;
	$admin_email="kas201706d@tsos.com";
$config['mailtype'] = 'html';
$this->email->initialize($config);
$this->email->to($email_officer);
$this->email->from($admin_email,'name');
$this->email->subject('Task Assignment');
$this->email->message($htmlContent);
$this->email->send();	
	}

function Abstrct_print()
    {
		
           
           
           $memberid = $this->session->userdata('lm_no');
		 $data['userRecords'] = $this->user_model->get_lastAbstracts();
		$this->session->set_flashdata('message_name', 'Abstract successfully Submitted');
        $this->global['pageTitle'] = 'TOS : View Doctor Profile';
            
        $this->loadViews("Abstrct_print", $this->global, $data, NULL);
               
    }
function Abstrct_print_test()
    {
		
           
           
           $memberid = $this->session->userdata('lm_no');
		 $data['userRecords'] = $this->user_model->get_lastAbstracts_test();
		$this->session->set_flashdata('message_name', 'Abstract successfully Submitted');
        $this->global['pageTitle'] = 'TOS : View Doctor Profile';
           // echo "<pre>";print_r($data);die;
        $this->loadViews("Abstrct_print", $this->global, $data, NULL);
               
    }
  function abstracts_history($printno)
    {
		
           
           
           
            $data['userRecords'] = $this->user_model->abstracts_history($printno);
            
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User award Histoy';
            
            $this->loadViews("abstracts_history", $this->global, $data, NULL);
               
    }
	/**
     * This function is used to load the 
     */
   function lastyearabstractreg()
   {
	  
     $role_id=$this->session->userdata('role');
	 if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
       {
           $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
           
           $data['userRecords'] = $this->user_model->lastyearabstractreg($searchText);
           //echo "<pre>";print_r($data);die;
           $this->global['pageTitle'] = 'TOS : lastyearabstractreg';
           
           $this->loadViews("lastyearabstractreg", $this->global, $data, NULL);
       }
       else
       {   $this->loadThis();
           
       }
   }


	/**
     * This function is used to load the 
     */
    function thisyearabstractreg()
    {
	
       $role_id=$this->session->userdata('role');
	 if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
        {
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->thisyearabstractreg($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : thisyearabstractreg';
            
            $this->loadViews("thisyearabstractreg", $this->global, $data, NULL);
        }
        else
        {    
         $this->loadThis();    
           
        }
    }
	
	
	/**
     * This function is used to load the 
     */
    function allabstracts()
    {
       $role_id=$this->session->userdata('role');
	 if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
        {
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            //$data['userRecords'] = $this->user_model->allabstracts($searchText);
            $data['userRecords'] = $this->user_model->thisyearabstractreg($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : allabstractregistrations';
            
            $this->loadViews("allabstractregistrations", $this->global, $data, NULL);
        }
        else
        {    $this->loadThis();     
           
        }
    }
     function allabstractsRegistered()
    {
       $role_id=$this->session->userdata('role');
	 if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
        {
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->allabstracts($searchText);
            //$data['userRecords'] = $this->user_model->thisyearabstractreg($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : allabstractregistrations';
            
            $this->loadViews("allabstractregistrations", $this->global, $data, NULL);
        }
        else
        {    $this->loadThis();     
           
        }
    }
	
	
	
	
    /**
     * This function is used to load the user list
     */
    function todayabstractreg()
    {
		$role_id=$this->session->userdata('role');
         if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
        {
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->todayabstractreg($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : todayabstractreg';
            
            $this->loadViews("todayabstractreg", $this->global, $data, NULL);
        }
        else
        {       
         $this->loadThis(); 
           
        }
    }
function allmembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->allmembers($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : allmembers';
            
            $this->loadViews("allmembers", $this->global, $data, NULL);
        }
    }

function PGcompletemembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->PGcompletemembers($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : PGcompletemembers';
            
            $this->loadViews("PGcompletemembers", $this->global, $data, NULL);
        }
    }
function PGnowmembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->PGnowmembers($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : PGnowmembers';
            
            $this->loadViews("PGnowmembers", $this->global, $data, NULL);
        }
    }	
    
    	function sendEmailtomembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        { 
           
	     $this->loadViews("sendEmailtomembers", $this->global, NULL);	
    	//	redirect("User/sendEmailtomembers");		 
		  }
		  
		  
          
        }
	
		function sendEmailToAll()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->sendEmailToAll();
		  foreach($data['userRecords'] as $row){
			 $email=$row['email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['mobile'];
			$htmlContent=$_POST['msg'];
			 $subject=$_POST['subject'];
		
			 $this->abstractemail_send($email,$htmlContent,$subject);
             //$this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/sendEmailtomembers");
		   }
          }
        }
	
	function abstractemail($id = NULL)
    {
          // echo $id;die;
	     $data['userRecords'] = $this->user_model->abstractemail($id);
	    // echo "<pre>";print_r($data);die;
	     
		  foreach($data['userRecords'] as $row){
			  $email=$row['email_officer'];
			 
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['phone'];
		     $htmlContent=$_POST['msg'];
			 $subject=$_POST['subject'];
			 $status=$_POST['status'];
			 $this->abstractemail_send($email,$htmlContent,$subject,$status);
			 if($row['mnnumber']=='NO')
			 {
			     //echo "NO";die;
			   $data['userRecords1'] = $this->user_model->get_nonmemberdetails($email);  
			   $mobile_non=$data['userRecords1']['mobile'];
			   $this->sms_send($mobile_non,$msg2);
			 }
			 else
			 {
			   //echo "member";die;
			   $this->sms_send($mobile_no,$msg2);	  
			 }
             		 
		  }
		  
		   if($data){
		  
		      $data['Recordupdate'] = $this->user_model->abstractupdatestatus($id,$_POST);
		      
		  
		  
            $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/allabstracts");
		   }
          
        }
        
        
        function abstractemail_send($email, $content, $subject, $status)
{
    // ✅ Status text
    if ($status == '1') {
        $statustxt = "<b style='color:#70d0b6'>Approved</b>";
    } else {
        $statustxt = "<b style='color:red'>Rejected</b>";
    }

    // ✅ Message content
    $finstatus = "<p>Your abstract submission Status is : $statustxt </p>";

    $form = "<p><br>
        Sincerely,<br>
        Dr Rishi Swarup<br>
        Chairman, Scientific Committee - TOS<br>
        e-mail: tos.scientific@gmail.com<br>
        SMS/WhatsApp: 98858-12617<br>
    </p>";

    $msgcont = $content . $finstatus . $form;

    // ✅ Load Email Library
    $CI =& get_instance(); // IMPORTANT for model/helper usage
    $CI->load->library('email');

    // ✅ Load email2 config
    $CI->config->load('email2', TRUE);
    $email_config = $CI->config->item('email2');

    // ✅ Initialize
    $CI->email->initialize($email_config);
    $CI->email->set_newline("\r\n");

    // ✅ Email setup
    $CI->email->from('info@tsos.co.in', 'TOS Scientific');
    $CI->email->to($email);
    $CI->email->subject($subject);
    $CI->email->message($msgcont);

    // ✅ Send + Logging
    if ($CI->email->send()) {

        log_message('error', 'Abstract status email sent to: ' . $email);

        return true;

    } else {

        $error = $CI->email->print_debugger();
        log_message('error', 'Abstract email failed: ' . $error);

        // Optional: show error (remove in production)
        echo $error;
        die;

        return false;
    }
}
        
        
//         function abstractemail_send($email,$content,$subject,$status){
            
//             if($status=='1')
//             {
//                  $statustxt="<b style='color:#70d0b6'>Approved</b>";
//             }else{
//                   $statustxt="<b style='color:red'>Rejected</b>";
                
//             }
//             $finstatus="<p>Your abstract submission Status is :$statustxt </p>";
//             $form="<p><br>Sincerely,<br>Dr Rishi Swarup<br>Chairman, Scientific Committee - TOS<br> e-mail: tos.scientific@gmail.com<br>  SMS/WhatsApp: 98858-12617<br> </p>";
//             $msgcont=$content."\r\n".$finstatus."\r\n".$form; 
//             $headers = 'From: info@tsos.co.in' . "\r\n" .
//     'Reply-To: info@tsos.co.in' . "\r\n" .
//     'X-Mailer: PHP/' . phpversion();
//     $headers = "MIME-Version: 1.0"."\r\n";
// 	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

//       // Thats all.. Now we need to send this mail... :)
//       if (@mail($email, $subject, $msgcont, $headers))
// 	  {
	      
// 	  } 
       
          	
// 	    }
	    	
	function forabstractemail($id = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
          //echo $id;die;
	     $data['userRecords'] = $this->user_model->abstractemail1($id);
	    // echo "<pre>";print_r($data);die;
	     //echo "<pre>";print_r($_POST);die;
		  
			  $email=$data['userRecords']['email_officer'];
			 
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$data['userRecords']['phone'];
		     $htmlContent=$_POST['msg'];
			 $subject=$_POST['subject'];
			 $status=$_POST['status'];
			 
			 
			 
			 
			 
			 
			 
			 $this->abstractemail_send($email,$htmlContent,$subject,$status);
			 if($data['userRecords']['mnnumber']=='NO')
			 {
			    // echo $email;die;
			   $data['userRecords1'] = $this->user_model->get_nonmemberdetails($email);  
			   $mobile_non1=$data['userRecords1']['mobile'];
			   $this->sms_send($mobile_non1,$msg2);
			 }
			 else
			 {
			   //echo "member";die;
			   $this->sms_send($mobile_no,$msg2);	  
			 }
            
		   if($data){
		  
		      $data['Recordupdate'] = $this->user_model->abstractupdatestatus($id,$_POST);
		       $this->session->set_flashdata('message_name', 'Mail sent  Successfully!!');
    		redirect("User/allabstracts");
    		exit; // ensures PHP stops here
		   }
          }
        }
	 
	function memberemail($id = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->memberemail($id);
	    	  if(@$_POST['status']!=""){
	      $data['Recordupdate'] = $this->user_model->memberupdatestatus($id,$_POST);
	     }
	      //print_r($data);DIE;
		  foreach($data['userRecords'] as $row)
		  {
		     $email=$row['email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Mobile'];
			
			 $subject=$_POST['subject'];
			 //print_r($_POST);die;
			 $this->memberemail_send($email,$htmlContent,$subject);
             //$this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data)
		   {
		     // print_r($_POST);DIE;
		    
		     
		      $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/allmembers");
		   }
          }
        }   
	    function memberemail_send($email,$content,$subject)
	     {
	        $headers = 'From: info@tsos.co.in' . "\r\n" .
    'Reply-To: info@tsos.co.in' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
    $headers = "MIME-Version: 1.0"."\r\n";
	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

      // Thats all.. Now we need to send this mail... :)
      if (@mail($email, $subject, $content, $headers))
	  {
	      
	  } 
		   
	    }
	     	function SendEmailToAdmin()
    {
       
	     $this->loadViews("SendEmailToAdmin", $this->global, NULL);	
    	//	redirect("User/sendEmailtomembers");		 
		  
		
		  
          
        }
	    
	function SendEmailToAdmin1()
    {
         $isLoggedIn = $this->session->userdata('lm_no');
         $email = $this->session->userdata('email');
         $email1 = "tos.scientific@gmail.com";
              $content=$_POST['msg'];
			 $subject=$_POST['subject'];
			
			// $this->memberemail_send($email,$htmlContent,$subject);
             //$this->sms_send($mobile_no,$msg2);			 
		     $headers = 'From: info@tsos.co.in' . "\r\n" .
    'Reply-To: info@tsos.co.in' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
    $headers = "MIME-Version: 1.0"."\r\n";
	$headers = "Content-Type: text/html; charset=ISO-8859-1"."\r\n";
     

      // Thats all.. Now we need to send this mail... :)
      if (@mail($email1, $subject, $content, $headers))
	  {
	      
	  }
		    $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/SendEmailToAdmin");
		  
          
        }
        
        	function knowmobile()
    {
        echo "dd" ;die;
         $isLoggedIn = $this->session->userdata('lm_no');
         $email1 = $this->session->userdata('email');
       
              $htmlContent=$_POST['msg'];
			 $subject=$_POST['subject'];
			echo  $lm=$_POST['lm'];
			echo  $email=$_POST['email'];die;
			// $this->memberemail_send($email,$htmlContent,$subject);
             //$this->sms_send($mobile_no,$msg2);			 
		     $this->load->library('email');
	        $admin_email='kas201702@gmail.com';
            $config['mailtype'] = 'html';
            $this->email->initialize($config);
            $this->email->to($admin_email);
            $this->email->from($email);
            $this->email->subject($subject);
            $this->email->message('LM number is'.$lm.'<br>'.$htmlContent);
            $this->email->send();
		    $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    	
		   redirect("/login");
          
        }
	    
	function memberhistory($id = NULL)
    {
		//print_r($memberid);
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->memberHistory($id);
            $data['pay'] = $this->user_model->membershipgetpayment($id);
         
		   //echo "<pre>";
		  // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User Member History';
            
            $this->loadViews("memberHistory", $this->global, $data, NULL);
        }        
    }    
	 function abstracthistory($id = NULL)
    {
		//print_r($memberid);
      $role_id=$this->session->userdata('role');
	 if($role_id==ROLE_ADMIN || $role_id==ROLE_SCADMIN)
        {
        	$data['userRecords'] = $this->user_model->abstracthistory($id);
            $searchemail=$data['userRecords']['email_officer'];
            $data['userRecords1'] = $this->user_model->get_nonmemberdetails($searchemail);
         
		   //echo "<pre>";
		  // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : Abstract submission History';
            
            $this->loadViews("abstracthistory", $this->global, $data, NULL);
          
        }
        else
        {
           $this->loadThis();
            
        }        
    }   
    /**
     * This function is used to load the add new form
     */
    function addNew()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
            $this->load->model('user_model');
            $data['roles'] = $this->user_model->getUserRoles();
            
            $this->global['pageTitle'] = 'TOS : Add New User';

            $this->loadViews("addNew", $this->global, $data, NULL);
        }
    }
 function addDoctorProfile()
    {
     //  echo "please wait";die;	
		$this->load->helper('url');
        $this->load->database();
        $email=$_POST['email'];
	   $this->load->library('form_validation');
		$this->form_validation->set_rules('email',' Email is already exist','required|valid_email');
		if($this->form_validation->run()==FALSE){
		   
			$this->index();
			}
			else{
  /*upload photo */
            if(!empty($_FILES['photo']['name'])){
                $config['upload_path'] = 'uploads/DoctorPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['photo']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('photo')){
                    $uploadData = $this->upload->data();
					
                    $photo = $uploadData['file_name'];
					 
				//	print_r($photo);die;
                }else{
                    $photo = '';
                    //	print_r($photo);die;
                }
            }else{
                $photo = '';
            }
      /* profile*/
	   if(!empty($_FILES['profile']['name'])){
                $config['upload_path'] = 'uploads/DoctorProfiles/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['profile']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('profile')){
                    $uploadData = $this->upload->data();
					
                    $profile = $uploadData['file_name'];
					
					
                }else{
                    $profile = '';
                }
            }else{
                $profile = '';
            }
			 /* familypic1*/
	   if(!empty($_FILES['familypic1']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic1']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic1')){
                    $uploadData = $this->upload->data();
					
                    $familypic1 = $uploadData['file_name'];
					
					
                }else{
                    $familypic1 = '';
                }
            }else{
                $familypic1 = '';
            }
		 /* familypic2*/
	   if(!empty($_FILES['familypic2']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic2']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic2')){
                    $uploadData = $this->upload->data();
					
                    $familypic2 = $uploadData['file_name'];
					
					
                }else{
                    $familypic2 = '';
                }
            }else{
                $familypic2 = '';
            }
		 /* familypic3*/
	   if(!empty($_FILES['familypic3']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic3']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic3')){
                    $uploadData = $this->upload->data();
					
                    $familypic3 = $uploadData['file_name'];
					
					
                }else{
                    $familypic3 = '';
                }
            }else{
                $familypic3 = '';
            }
			 /* familypic4*/
	   if(!empty($_FILES['familypic4']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic4']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic4')){
                    $uploadData = $this->upload->data();
					
                    $familypic4 = $uploadData['file_name'];
					
					
                }else{
                    $familypic4 = '';
                }
            }else{
                $familypic4 = '';
            }
		
		$data['result']=$this->user_model->SaveDoctorProfile($_POST,$photo,$profile,$familypic1,$familypic2,$familypic3,$familypic4);
		if (!empty($photo)) {
                $setimage = "https://tsos.co.in/drprofile/admin/uploads/DoctorPhotos/$photo";
                $this->db->query("UPDATE tbl_search SET image = '$setimage' WHERE email = '$email'");
            }
		
        if($data){
            
		$data1['profile']=$this->user_model->ViewDoctorProfile($email);
		$memberid=$data1['profile']['Memberid'];
	    $data1['publications']=$this->user_model->ViewDoctorPublications($memberid);
	    $data1['profession']=$this->user_model->ViewDoctorprofession($memberid);
	    $data1['familyphoto']=$this->user_model->ViewDoctorfamilyphoto($memberid);
	    $data1['family']=$this->user_model->ViewDoctorfamily($memberid);
	    $data1['awards']=$this->user_model->ViewDoctorawards($memberid);
	    //echo "<pre>";print_r($data1);die;
		$this->global['pageTitle'] = 'TOS : View Doctor Profile';
            
         $this->loadViews("DoctorProfile", $this->global, $data1, NULL);
		
		}
		else{
		    
		}
			}
    }
    
   function ViewDoctorProfile($memberid)
   {
       $data1['forphoto']=$this->user_model->memberHistoryWithLM($memberid);
    	$data1['profile']=$this->user_model->DoctorViewProfile($memberid);
		$memberid=$data1['profile']['Memberid'];
		
	    $data1['publications']=$this->user_model->ViewDoctorPublications($memberid);
	    $data1['profession']=$this->user_model->ViewDoctorprofession($memberid);
	    $data1['familyphoto']=$this->user_model->ViewDoctorfamilyphoto($memberid);
	    $data1['family']=$this->user_model->ViewDoctorfamily($memberid);
	    $data1['awards']=$this->user_model->ViewDoctorawards($memberid);
	    //echo "<pre>";print_r($data1);die;
		$this->global['pageTitle'] = 'TOS : View Doctor Profile';
            
         $this->loadViews("DoctorProfile", $this->global, $data1, NULL);
    
       
   }
    function ViewProfile()
   {
	  $lmno = $this->session->userdata('lm_no');
	  $this->load->model('user_model');
                  $data1['profile']=$this->user_model->DoctorViewProfile($lmno);
		          $memberid=$data1['profile']['Memberid'];
		          if($memberid==$lmno)
		          {
		              
					$data1['profile']=$this->user_model->DoctorViewProfile($memberid);
		            $memberid=$data1['profile']['Memberid'];
		             $data1['forphoto']=$this->user_model->memberHistoryWithLM($memberid);
	                $data1['publications']=$this->user_model->ViewDoctorPublications($memberid);
	                $data1['profession']=$this->user_model->ViewDoctorprofession($memberid);
	                $data1['familyphoto']=$this->user_model->ViewDoctorfamilyphoto($memberid);
	                $data1['family']=$this->user_model->ViewDoctorfamily($memberid);
	                $data1['awards']=$this->user_model->ViewDoctorawards($memberid);
	                
		            $this->global['pageTitle'] = 'TOS : View Doctor Profile';
                    $this->loadViews("DoctorProfile", $this->global, $data1, NULL); 
		          }
		          else
		          {
					  redirect('/AddProfile/'.$lmno);  
		            
		          }
   }
   
    function Doctorprofileupdate($memberid)
   {
       
        if(!empty($_FILES['photo']['name'])){
                $config['upload_path'] = 'uploads/DoctorPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['photo']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('photo')){
                    $uploadData = $this->upload->data();
					
                    $photo = $uploadData['file_name'];
					 
				//print_r($photo);die;
                }else{
                    $photo = '';
                    //	print_r($photo);die;
                }
            }else{
                $photo = '';
                //echo'mmm';die;
            }
      
    	$data1['profile1']=$this->user_model->Doctorprofileupdate($memberid,$photo,$_POST);
	
	   	$data1['profile']=$this->user_model->DoctorViewProfile($memberid);
		$memberid=$data1['profile']['Memberid'];
	    $data1['publications']=$this->user_model->ViewDoctorPublications($memberid);
	    $data1['profession']=$this->user_model->ViewDoctorprofession($memberid);
	    $data1['familyphoto']=$this->user_model->ViewDoctorfamilyphoto($memberid);
	    $data1['family']=$this->user_model->ViewDoctorfamily($memberid);
	    $data1['awards']=$this->user_model->ViewDoctorawards($memberid);
	    //echo "<pre>";print_r($data1);die;
		$this->global['pageTitle'] = 'TOS : View Doctor Profile';
          $this->session->set_flashdata('message_name', 'Details updated successfully');  
         $this->loadViews("DoctorProfile", $this->global, $data1, NULL);
    
       
   }
   function editfamilydetails($id)
   {
       //echo $id;
       
       //echo "work in process";die;
       $data1['update']=$this->user_model->DoctorFamilyDetailsUpdate($_POST,$id);
       redirect('ViewProfile');
   }
    function deletefamilydeatils($id)
   {
       //echo $id;
       
       //echo "work in process";die;
       $data1['update']=$this->user_model->DoctorFamilyDetailsdelete($id);
      redirect('ViewProfile');
   }
   function Addnewfamilydetails($Memberid)
   {
       //echo $Memberid;
    
    //echo "work in process";die;
        $data1['update']=$this->user_model->AddNewDoctorFamilyDetails($_POST,$Memberid);
       redirect('ViewProfile');
    
   }
   function editHobbies($Memberid)
   {
     $data1['update']=$this->user_model->updateDoctorHobbies($_POST,$Memberid);
     redirect('ViewProfile');
   }
   function editdoctorprofession($id)
   {
       
       $data1['update']=$this->user_model->DoctorprofessionDetailsUpdate($_POST,$id);
       redirect('ViewProfile'); 
   }
   function deleteprofessiondetails($id)
   {
     
       $data1['delete']=$this->user_model->DoctorprofessionDetailsdelete($id);
      redirect('ViewProfile');
   }
   function Addnewprofessiondetails($Memberid)
   {
      $data1['update']=$this->user_model->DoctornewprofessionDetails($_POST,$Memberid);
       redirect('ViewProfile');   
   }
   function editdoctorpublication($id)
   {
      
      $data1['update']=$this->user_model->editdoctorpublication($_POST,$id);
       redirect('ViewProfile'); 
   }
   function deletepublicationdetails($id)
   {
      
       $data1['delete']=$this->user_model->deletepublicationdetails($id);
      redirect('ViewProfile');
   }
   function newdoctorpublication($Memberid)
   {
     
       $data1['update']=$this->user_model->newdoctorpublication($_POST,$Memberid);
       redirect('ViewProfile');   
   }
   function editdoctorawards($id)
   {
      
      $data1['update']=$this->user_model->editdoctorawards($_POST,$id);
       redirect('ViewProfile'); 
   }
   function deleteawarddetails($id)
   {
      
       $data1['delete']=$this->user_model->deleteawarddetails($id);
      redirect('ViewProfile');
   }
   function newdoctoraward($Memberid)
   {
     
       $data1['update']=$this->user_model->newdoctoraward($_POST,$Memberid);
       redirect('ViewProfile');   
   }
   function EditFamilyPhoto($id,$no)
   {
      
       if($no==1)
       {
        if(!empty($_FILES['familypic1']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic1']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic1')){
                    $uploadData = $this->upload->data();
					
                    $familypic1 = $uploadData['file_name'];
					
					
                }else{
                    $familypic1 = '';
                }
                
                 $data1['update']=$this->user_model->editdoctorfamilyphoto($familypic1,$id,$no);
                 redirect('ViewProfile'); 
                
            }else{
                $familypic1 = '';
            }
       }
        if($no==2)
       {
        if(!empty($_FILES['familypic2']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic2']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic2')){
                    $uploadData = $this->upload->data();
					
                    $familypic2 = $uploadData['file_name'];
					
					
                }else{
                    $familypic2 = '';
                }
                $data1['update']=$this->user_model->editdoctorfamilyphoto($familypic2,$id,$no);
                 redirect('ViewProfile'); 
            }else{
                $familypic2 = '';
            }
       }
        if($no==3)
       {
        if(!empty($_FILES['familypic3']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic3']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic3')){
                    $uploadData = $this->upload->data();
					
                    $familypic3 = $uploadData['file_name'];
					
					
                }else{
                    $familypic3 = '';
                }
                $data1['update']=$this->user_model->editdoctorfamilyphoto($familypic3,$id,$no);
                 redirect('ViewProfile'); 
            }else{
                $familypic3 = '';
            }
       }
        if($no==4)
       {
        if(!empty($_FILES['familypic4']['name'])){
                $config['upload_path'] = 'uploads/DoctorFamilyPhotos/';
                $config['allowed_types'] = '*';
                $config['file_name'] = $_FILES['familypic4']['name'];
            
                //Load upload library and initialize configuration
                $this->load->library('upload',$config);
                $this->upload->initialize($config);
                
                if($this->upload->do_upload('familypic4')){
                    $uploadData = $this->upload->data();
					
                    $familypic4 = $uploadData['file_name'];
					
					
                }else{
                    $familypic4 = '';
                }
                $data1['update']=$this->user_model->editdoctorfamilyphoto($familypic4,$id,$no);
                 redirect('ViewProfile'); 
            }else{
                $familypic4 = '';
            }
       }
   }
    /**
     * This function is used to check whether email already exist or not
     */
    function checkEmailExists()
    {
        $userId = $this->input->post("userId");
        $email = $this->input->post("email");

        if(empty($userId)){
            $result = $this->user_model->checkEmailExists($email);
        } else {
            $result = $this->user_model->checkEmailExists($email, $userId);
        }

        if(empty($result)){ echo("true"); }
        else { echo("false"); }
    }
    
    /**
     * This function is used to add new user to the system
     */
    function addNewUser()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
            $this->load->library('form_validation');
            
            $this->form_validation->set_rules('fname','Full Name','trim|required|max_length[128]');
            $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[128]');
            $this->form_validation->set_rules('password','Password','required|max_length[20]');
            $this->form_validation->set_rules('cpassword','Confirm Password','trim|required|matches[password]|max_length[20]');
            $this->form_validation->set_rules('role','Role','trim|required|numeric');
            $this->form_validation->set_rules('mobile','Mobile Number','required|min_length[10]');
            
            if($this->form_validation->run() == FALSE)
            {
                $this->addNew();
            }
            else
            {
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                
                $userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId, 'name'=> $name,
                                    'mobile'=>$mobile, 'createdBy'=>$this->vendorId, 'createdDtm'=>date('Y-m-d H:i:s'));
                
                $this->load->model('user_model');
                $result = $this->user_model->addNewUser($userInfo);
                
                if($result > 0)
                {
                    $this->session->set_flashdata('success', 'New User created successfully');
                }
                else
                {
                    $this->session->set_flashdata('error', 'User creation failed');
                }
                
                redirect('addNew');
            }
        }
    }

    
    /**
     * This function is used load user edit information
     * @param number $userId : Optional : This is user id
     */
    function editOld($userId = NULL)
    {
        if($this->isAdmin() == TRUE || $userId == 1)
        {
            $this->loadThis();
        }
        else
        {
            if($userId == null)
            {
                redirect('todayabstractreg');
            }
            
            $data['roles'] = $this->user_model->getUserRoles();
            $data['userInfo'] = $this->user_model->getUserInfo($userId);
            
            $this->global['pageTitle'] = 'TOS : Edit User';
            
            $this->loadViews("editOld", $this->global, $data, NULL);
        }
    }
    
    
    /**
     * This function is used to edit the user information
     */
    function editUser()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
            $this->load->library('form_validation');
            
            $userId = $this->input->post('userId');
            
            $this->form_validation->set_rules('fname','Full Name','trim|required|max_length[128]');
            $this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[128]');
            $this->form_validation->set_rules('password','Password','matches[cpassword]|max_length[20]');
            $this->form_validation->set_rules('cpassword','Confirm Password','matches[password]|max_length[20]');
            $this->form_validation->set_rules('role','Role','trim|required|numeric');
            $this->form_validation->set_rules('mobile','Mobile Number','required|min_length[10]');
            
            if($this->form_validation->run() == FALSE)
            {
                $this->editOld($userId);
            }
            else
            {
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                
                $userInfo = array();
                
                if(empty($password))
                {
                    $userInfo = array('email'=>$email, 'roleId'=>$roleId, 'name'=>$name,
                                    'mobile'=>$mobile, 'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));
                }
                else
                {
                    $userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId,
                        'name'=>ucwords($name), 'mobile'=>$mobile, 'updatedBy'=>$this->vendorId, 
                        'updatedDtm'=>date('Y-m-d H:i:s'));
                }
                
                $result = $this->user_model->editUser($userInfo, $userId);
                
                if($result == true)
                {
                    $this->session->set_flashdata('success', 'User updated successfully');
                }
                else
                {
                    $this->session->set_flashdata('error', 'User updation failed');
                }
                
                redirect('todayabstractreg');
            }
        }
    }


    /**
     * This function is used to delete the user using userId
     * @return boolean $result : TRUE / FALSE
     */
    function deleteUser()
    {
        if($this->isAdmin() == TRUE)
        {
            echo(json_encode(array('status'=>'access')));
        }
        else
        {
            $userId = $this->input->post('userId');
            $userInfo = array('isDeleted'=>1,'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));
            
            $result = $this->user_model->deleteUser($userId, $userInfo);
            
            if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }
            else { echo(json_encode(array('status'=>FALSE))); }
        }
    }
    
    /**
     * This function is used to load the change password screen
     */
    function loadChangePass()
    {
        $this->global['pageTitle'] = 'TOS : Change Password';
        
        $this->loadViews("changePassword", $this->global, NULL, NULL);
    }
    
    
    /**
     * This function is used to change the password of the user
     */
    function changePassword()
    {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('oldPassword','Old password','required');
        $this->form_validation->set_rules('newPassword','New password','required');
        $this->form_validation->set_rules('cNewPassword','Confirm new password','required|matches[newPassword]');
        
        if($this->form_validation->run() == FALSE)
        {
            $this->ChangePassword();
        }
        else
        {
            $oldPassword = $this->input->post('oldPassword');
            $newPassword = $this->input->post('newPassword');
            
            $resultPas = $this->user_model->matchOldPassword($this->vendorId, $oldPassword);
            
            if(empty($resultPas))
            {
                $this->session->set_flashdata('nomatch', 'Your old password not correct');
                redirect('ChangePassword');
            }
            else
            {
               
                
                $result = $this->user_model->changePassword($this->vendorId, $newPassword);
                
                if($result > 0) { $this->session->set_flashdata('success', 'Password updation successful'); }
                else { $this->session->set_flashdata('error', 'Password updation failed'); }
                
                redirect('ChangePassword');
            }
        }
    }

    /**
     * Page not found : error 404
     */
    function pageNotFound()
    {
        $this->global['pageTitle'] = 'TOS : 404 - Page Not Found';
        
        $this->loadViews("404", $this->global, NULL, NULL);
    }

    /**
     * This function used to show login history
     * @param number $userId : This is user id
     */
    function loginHistoy($memberid = NULL)
    {
		//print_r($memberid);
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->loginHistory($memberid);
            $data['userRecords1'] = $this->user_model->loginHistorytotal($memberid);
         
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User Login History';
            
            $this->loadViews("loginHistory", $this->global, $data, NULL);
        }        
    }
	
	
	
	
	/**
     * This function used to show exhibition history
     * @param number $userId : This is user id
     */
    function exhibitionHistoy($exhibition_reg = NULL)
    {
		//print_r($exhibition_reg);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->exhibitionHistoy($exhibition_reg);
            $data['userRecords1'] = $this->user_model->loginHistorytotal($exhibition_reg);
         
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User Exhibition Histoy';
            
            $this->loadViews("exhibition-history", $this->global, $data, NULL);
        }        
    }
	
	
	
	
	/**
     * This function used to show pitch Histoy
     * @param number $userId : This is user id
     */
    function pitchHistoy($pitch_regid = NULL)
    {
		//print_r($exhibition_reg);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->pitchHistoy($pitch_regid);
            
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User pitch Histoy';
            
            $this->loadViews("pitch-history", $this->global, $data, NULL);
        }        
    }
	
	/**
     * This function used to show pitch Histoy
     * @param number $userId : This is user id
     */
    function awardHistoy($awradreg_id = NULL)
    {
		//print_r($exhibition_reg);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->awardHistoy($awradreg_id);
            
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'TOS : User award Histoy';
            
            $this->loadViews("award-history", $this->global, $data, NULL);
        }        
    }
	 /**
     * This function used to show login history
     * @param number $userId : This is user id
     */
    function ticketattend($memberid = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->attendTicket($memberid);
         //print_r($data);die;
		 $this->todayabstractreg();
            
        }        
    }
	 function ticketleft($memberid = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->user_model->leftTicket($memberid);
         //print_r($data);die;
		 $this->todayabstractreg();
            
        }        
    }
	 function exhibitionattend($exhibition_reg = NULL)
    {
		if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
         $data['userRecords'] = $this->user_model->exhibitionattend($exhibition_reg);
         $this->lastyearabstractreg();
            
        }        
    }
	function exhibitionleft($exhibition_reg = NULL)
    {
		if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
        $data['userRecords'] = $this->user_model->exhibitionleft($exhibition_reg);
        $this->lastyearabstractreg();
            
        }        
    }
	function pitchleft($pitch_regid = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
            $data['userRecords'] = $this->user_model->pitchleft($pitch_regid);
         //print_r($data);die;
		 $this->thisyearabstractreg();
            
        }        
    }
	function pitchattend($pitch_regid = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
        $data['userRecords'] = $this->user_model->pitchattend($pitch_regid);
        $this->thisyearabstractreg();
            
        }        
    }
	
	
	
	
	
		function awardleft($awradreg_id = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
            $data['userRecords'] = $this->user_model->awardleft($awradreg_id);
         //print_r($data);die;
		 $this->awardhview();
            
        }        
    }
	function awardattend($awradreg_id = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
        $data['userRecords'] = $this->user_model->awardattend($awradreg_id);
        $this->awardhview();
            
        }        
    }
/* awards email sms */	
    function awardpaidemail()
        {
         if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	    $data['userRecords'] = $this->user_model->awardpaidemail();
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Contact'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
            $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/awardhview");
		  
		  }
         }
	
        }

 function awardunemail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->awardunemail();
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Contact'];
			 //print_r($mobile_no);die;
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/awardhview");
		   }
          }
        }
	
	 function awardsingleemail($awradreg_id = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
           // echo "dd";die;
	     $data['userRecords'] = $this->user_model->awardsingleemail($awradreg_id);
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Contact'];
			 //print_r($mobile_no);die;
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/awardhview");
		   }
          }
        }	
/*pitch email*/
 function pitchpaidemail()
        {
         if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	    $data['userRecords'] = $this->user_model->pitchpaidemail();
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
            $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/thisyearabstractreg");
		  
		  }
         }
	
        }

 function pitchunemail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->pitchunemail();
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/thisyearabstractreg");
		   }
          }
        }
        
        
        function pitchsingleemail($pitch_regid = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->pitchsingleemail($pitch_regid);
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/thisyearabstractreg");
		   }
          }
        }
	
		
		
/** exhibition sms email*/ 
function exhibitionpaidemail()
        {
         if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	    $data['userRecords'] = $this->user_model->exhibitionpaidemail();
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
            $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/lastyearabstractreg");
		  
		  }
         }
	
        }

 function exhibitionunemail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->exhibitionunemail();
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/lastyearabstractreg");
		   }
          }
        }
        
        
        function exhibitionsingleemail($exhibition_reg = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->exhibitionsingleemail($exhibition_reg);
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/lastyearabstractreg");
		   }
          }
        }
			
		
	/** event sms email*/ 
function eventpaidemail()
        {
         if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	    $data['userRecords'] = $this->user_model->eventpaidemail();
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['mobile'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
            $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/todayabstractreg");
		    }
          }
	    }

 function eventunemail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->eventunemail();
		  foreach($data['userRecords'] as $row){
			 $email=$row['email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['mobile'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/todayabstractreg");
		   }
          }
        }	
		
		  function eventsingleemail($memberid = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->eventsingleemail($memberid);
		  foreach($data['userRecords'] as $row){
			 $email=$row['email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['mobile'];
			
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("User/todayabstractreg");
		   }
          }
        }
/* sponsers mail & sms */
function sponsorsmail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->sponsorsmail();
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("Sponsors/sponsorsview");
		   }
          }
        }		
	function sponsorssingleemail($sponserid = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	     $data['userRecords'] = $this->user_model->sponsorssingleemail($sponserid);
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("Sponsors/sponsorsview");
		   }
          }
        }	
		
	/* contact mail & sms */
function contactmail()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	
	     $data['userRecords'] = $this->user_model->contactmail();
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("Sponsors/contactview");
		   }
          }
        }		
        
        function contactsingleemail($cont_reg = NULL)
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {  
	
	     $data['userRecords'] = $this->user_model->contactsingleemail($cont_reg);
		 
		  foreach($data['userRecords'] as $row){
			 $email=$row['Email'];
			 $htmlContent=$_POST['msg'];
             $msg1= explode(' ', $htmlContent);
			 $msg2=implode("%20",$msg1);
			 $mobile_no=$row['Phone'];
			 $subject=$_POST['subject'];
			 $this->email_send($email,$htmlContent,$subject);
             $this->sms_send($mobile_no,$msg2);			 
		  }
		  
		   if($data){
		  
              $this->session->set_flashdata('message_name', 'Mail&Sms sent  Successfully!!');
    		redirect("Sponsors/contactview");
		   }
          }
        }
		

     function sms_send($mobile_no,$msg2){
			     $from='TSOSEC';
				 $pswrd='123456';
				 $name1='tsos';
				 
				 $timeout = 160; // set to zero for no timeout
				 $ch = curl_init();
				 $myurl="http://rock2sms.pointsms.in/API/sms.php?username=$name1&password=$pswrd&from=$from&to=$mobile_no&msg=$msg2&type=1&dnd_check=0";
                 curl_setopt ($ch, CURLOPT_URL, $myurl);
				 curl_setopt ($ch, CURLOPT_HEADER, 0);
				 curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
				 curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
				 $file_contents = curl_exec($ch);
				 curl_close($ch);
					
	         }


	function email_send($email,$content,$subject){
		    $this->load->library('email');
	        $admin_email='info@weaindia.org';
            $config['mailtype'] = 'html';
            $this->email->initialize($config);
            $this->email->to($email);
            $this->email->from($admin_email);
            $this->email->subject($subject);
            $this->email->message($content);
            $this->email->send();	
	    }
	 function FreeRegistrations()
   {
	  
      if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
            $this->load->library('pagination');
            
            $count = $this->user_model->freeListingCount($searchText);

			$returns = $this->paginationCompress ( "FreeRegistrations/", $count, 10 );
            
            $data['userRecords'] = $this->user_model->freeListing($searchText, $returns["page"], $returns["segment"]);
            
            $this->global['pageTitle'] = 'TOS : User Listing';
            
            $this->loadViews("ViewFreeRegistrations", $this->global, $data, NULL);
        }
   }
  
    function FreeView()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->user_model->freehview($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'TOS : award view';
            
            $this->loadViews("ViewFreeRegistrations", $this->global, $data, NULL);
        }
    }
 	
		function freeleft($MemberID = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
            $data['userRecords'] = $this->user_model->freeleft($MemberID);
         //print_r($data);die;
		 $this->FreeRegistrations();
            
        }        
    }
	function freeattend($MemberID = NULL)
    {
		//print_r($memberid);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
        
        $data['userRecords'] = $this->user_model->freeattend($MemberID);
        $this->FreeRegistrations();
            
        }        
    }  
   
   public function Conference_Count()
    {
    	$role_id=$this->session->userdata('role');
         if($role_id==ROLE_ADMIN || $role_id==ROLE_ACADMIN || $role_id==ROLE_SCADMIN)
         
        {
        $count['conf'] = $this->user_model->getconference_count();
        // echo "<pre>";
	//	print_r($count['conf']);die;
		 $this->global['pageTitle'] = 'TOS : Dashboard';
       

		
        $this->loadViews("conf_count", $this->global, $count , NULL);
        }
        else
        {
        	 $this->loadThis();
       
        
        }
    }
 function PaidList()
 {
    	$role_id=$this->session->userdata('role');
         if($role_id==ROLE_ADMIN || $role_id==ROLE_ACADMIN || $role_id==ROLE_SCADMIN)
         
        {
       $data['userRecords']=$this->user_model->EventPaidList();
        // echo "<pre>";
	//	print_r($count['conf']);die;
		 $this->global['pageTitle'] = 'TOS : Dashboard';
       

		
        $this->loadViews("paidforevent", $this->global, $data , NULL);
        }
        else
        {
        	 $this->loadThis();
       
        
        } 
 }
   function PaidList_info()
   {
            $mem_id = $this->uri->segment(2);   
            $data['userRecords'] = $this->user_model->annual_conf_mem_info($mem_id);        
		
            $this->global['pageTitle'] = 'TOS : User Member History';
            
            $this->loadViews("paid_conf_mem", $this->global, $data, NULL);   
   }
   
   
   
   
   
  public function wetlab()
{
    $data['lmno'] = $this->session->userdata('lm_no');
    $this->global['pageTitle'] = 'TOS : View Doctor Profile';
    $data['userRecords'] = $this->user_model->basic_details();
    
	//echo "<pre>";print_r($data);die;	        
    $this->loadViews("wetlab", $this->global,$data, NULL);
    // $this->load->view("wetlab");
}
   
   
   
   
   
}

?>