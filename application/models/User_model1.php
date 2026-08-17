<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class User_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function userListingCount($searchText = '')
    {
       $query = $this->db->query("SELECT * FROM abstract_submission");
         if(!empty($searchText)) {
            $likeCriteria = "(abstract_submission.Chief_Author  LIKE '%".$searchText."%'
                            OR  BaseTbl.email  LIKE '%".$searchText."%'
                            
							)";
        $this->db->where($likeCriteria);
		 }
        $query = $this->db->get();
        
        return $query->num_rows();
    }
    function annual_conf_mem_info($mem_id){
        $conference = $this->load->database('conference', TRUE);
        $query = $conference->query("select * from registrations where id=".$mem_id);
        return $query->row_array();
        
    }
    public function category_list($category){
		 $conference = $this->load->database('conference', TRUE);
		//echo $category;
		 if($category!=='All'){
		   //  $category_type=$category[$this->uri->segment(3)];
			 $where="where Category='".$category."'";
			 
		 }else{
			 $where='';
		 }
		// echo "SELECT * FROM `registrations` ".$where."  order by curr_date desc";die;
         $query = $conference->query("SELECT * FROM `registrations` ".$where."  order by id desc");
       //  echo $this->conference->last_query();die;
       
       return $query->result();
		
	}
	 public function category_list1($searchText=''){
		 
       //echo $searchText;die;
       $this->db->select('*');
        $this->db->from('registrations as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.Name  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        //$this->db->order_by('BaseTbl.id','desc');
        $query = $this->db->get();
        
        $result = $query->result(); 
		//print_r($result);die;     
        return $result;
       
       
       
		
	}
    public function conference_category_count(){
        $conference = $this->load->database('conference', TRUE);
       $query = $conference->query("SELECT `Category` as catg,COUNT(`Category`) as catg_count FROM `registrations` group by `Category`  order by Category ASC");
       
       return $query->result();
    }
    
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @param number $page : This is pagination offset
     * @param number $segment : This is pagination limit
     * @return array $result : This is result
     */
    
    
    /**
     * This function is used to get the user roles information
     * @return array $result : This is result of the query
     */
    function getUserRoles()
    {
        $this->db->select('roleId, role');
        $this->db->from('tbl_roles');
        $this->db->where('roleId !=', 1);
        $query = $this->db->get();
        
        return $query->result();
    }

    /**
     * This function is used to check whether email id is already exist or not
     * @param {string} $email : This is email id
     * @param {number} $userId : This is user id
     * @return {mixed} $result : This is searched result
     */
    function checkEmailExists($email, $userId = 0)
    {
        $this->db->select("email");
        $this->db->from("tbl_users");
        $this->db->where("email", $email);   
        $this->db->where("isDeleted", 0);
        if($userId != 0){
            $this->db->where("userId !=", $userId);
        }
        $query = $this->db->get();

        return $query->result();
    }
    
    
    /**
     * This function is used to add new user to system
     * @return number $insert_id : This is last inserted id
     */
    function addNewUser($userInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_users', $userInfo);
        
        $insert_id = $this->db->insert_id();
        
        $this->db->trans_complete();
        
        return $insert_id;
    }
    
    /**
     * This function used to get user information by id
     * @param number $userId : This is user id
     * @return array $result : This is user information
     */
    function getUserInfo($userId)
    {
        $this->db->select('userId, name, email, mobile, roleId');
        $this->db->from('tbl_users');
        $this->db->where('isDeleted', 0);
		$this->db->where('roleId !=', 1);
        $this->db->where('userId', $userId);
        $query = $this->db->get();
        
        return $query->result();
    }
    
    
    /**
     * This function is used to update the user information
     * @param array $userInfo : This is users updated information
     * @param number $userId : This is user id
     */
    function editUser($userInfo, $userId)
    {
        $this->db->where('userId', $userId);
        $this->db->update('tbl_users', $userInfo);
        
        return TRUE;
    }
    
    
    
    /**
     * This function is used to delete the user information
     * @param number $userId : This is user id
     * @return boolean $result : TRUE / FALSE
     */
    function deleteUser($userId, $userInfo)
    {
        $this->db->where('userId', $userId);
        $this->db->update('tbl_users', $userInfo);
        
        return $this->db->affected_rows();
    }

function get_change($lmno,$oldPassword)
{
    
         $this->db->select('*');
         $this->db->from('tbl_users as BaseTbl');
		 $this->db->where('BaseTbl.lm_no', $lmno);        
         $query = $this->db->get();
         return   $user = $query->row_array();
}
function get_updatechange($lmno,$newPassword)
{
 
		 $curr_date=date('Y-m-d H:i:s');				
         $query1 = $this->db->query("update tbl_users set password='$newPassword',updatedDtm='$curr_date',updatedBy='$lmno' where lm_no='$lmno' ");
         return TRUE;
}
    /**
     * This function is used to match users password for change password
     * @param number $userId : This is user id
     */
    function matchOldPassword($userId, $oldPassword)
    {
        //echo $userId; die;
        $this->db->select('userId, password');
        $this->db->where('userId', $userId);        
        $this->db->where('isDeleted', 0);
        $query = $this->db->get('tbl_users');
        
        $user = $query->result();

        if(!empty($user)){
           return $user;
        } else {
            return array();
        }
    }
    
    /**
     * This function is used to change users password
     * @param number $userId : This is user id
     * @param array $userInfo : This is user updation info
     */
    function changePassword($userId, $userInfo)
    {
         $this->db->set('password', $userInfo);
        $this->db->where('userId', $userId);
        $this->db->where('isDeleted', 0);
        $this->db->update('tbl_users');
        
        return $this->db->affected_rows();
    }


    /**
     * This function is used to get user login history
     * @param number $userId : This is user id
     */
    function loginHistoryCount($userId, $searchText, $fromDate, $toDate)
    {
        $this->db->select('BaseTbl.userId, BaseTbl.sessionData, BaseTbl.machineIp, BaseTbl.userAgent, BaseTbl.agentString, BaseTbl.platform, BaseTbl.createdDtm');
        if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
        if(!empty($fromDate)) {
            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) >= '".date('Y-m-d', strtotime($fromDate))."'";
            $this->db->where($likeCriteria);
        }
        if(!empty($toDate)) {
            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) <= '".date('Y-m-d', strtotime($toDate))."'";
            $this->db->where($likeCriteria);
        }
        $this->db->where('BaseTbl.userId', $userId);
        $this->db->from('tbl_last_login as BaseTbl');
        $query = $this->db->get();
        
        return $query->num_rows();
    }

    /**
     * This function is used to get user login history
     * @param number $userId : This is user id
     * @param number $page : This is pagination offset
     * @param number $segment : This is pagination limit
     * @return array $result : This is result
     */
    function loginHistory($memberid)
    {   
	// print_r($memberid);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('BaseTbl.memberid, BaseTbl.name, BaseTbl.mobile, BaseTbl.email,BaseTbl.companyname,BaseTbl.address,BaseTbl.position,BaseTb2.amount,BaseTb2.status,BaseTb2.transactiondate');
        $this->db->from('event_member as BaseTbl');
		 $this->db->join('ticket_payment as BaseTb2', 'BaseTbl.email = BaseTb2.email','left');
      
         $this->db->where('BaseTbl.memberid', $memberid);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
	function loginHistorytotal($memberid)
    {   
	// print_r($memberid);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('*');
         $this->db->from('event_member as BaseTbl');
		 $this->db->where('BaseTbl.memberid', $memberid);        
         $query = $this->db->get();
         $user = $query->row_array();
		 $eventticketid=$user['eventticketid'];
		// print_r($user);die;	
		 $this->db->select('*');
         $this->db->from('mst_event_ticket as BaseTbl');
		 
         $this->db->where('BaseTbl.id', $eventticketid);        
         $query1 = $this->db->get();
         $user1 = $query1->row_array();
		 $bookingtype=$user1['bookingtype'];
		 //print_r($user1);die;
		 return $user1;
      //print_r($user);die;
    }

    /**
     * This function used to get user information by id
     * @param number $userId : This is user id
     * @return array $result : This is user information
     */
    function getUserInfoById($userId)
    {
        $this->db->select('userId, name, email, mobile, roleId');
        $this->db->from('tbl_users');
        $this->db->where('isDeleted', 0);
        $this->db->where('userId', $userId);
        $query = $this->db->get();
        
        return $query->row();
    }
	
	  function abstract_today_reg()
    {
			$curr_date=date("m/d/y");
						
         $query1 = $this->db->query("SELECT count(*) as lastid FROM abstract_submission where curr_date='".$curr_date."' ORDER BY id DESC");
         $row1 = $query1->row_array();
		 //print_r($row1);die;
		 return $row1;
    }
	  function abstract_lastyear_reg()
    {
			 $curr_date=date("Y")-1;
			
         $query1 = $this->db->query("SELECT count(*) as lastid FROM `abstract_submission` WHERE year(curr_time)='$curr_date' ORDER BY id DESC");
         $row1 = $query1->row_array();
	   //	 print_r($row1);die;
		 return $row1;
    }
	  function abstract_thisyear_reg()
    {
		 $curr_date=date("Y");
         $query1 = $this->db->query("SELECT count(*) as lastid FROM `abstract_submission` WHERE year(curr_time)='$curr_date' ORDER BY id DESC");
         $row1 = $query1->row_array();
		// print_r($row1);die;
		 return $row1;
    }
	  function abstract_all_reg()
    {
         $query1 = $this->db->query("SELECT count(*) as lastid FROM abstract_submission");
         $row1 = $query1->row_array();
		// print_r($row1);die;
		 return $row1;
    }
	  function member_pglm_reg()
    {
         $query1 = $this->db->query("select count(*) as lastid from membership where membership='Applied for Life Member'");
         $row1 = $query1->row_array();
		// print_r($row1);die;
		 return $row1;
    }
      function member_waitinglm_reg()
    {
         $query1 = $this->db->query("select count(*) as lastid from membership where membership='Member in Waiting'");
         $row1 = $query1->row_array();
		// print_r($row1);die;
		 return $row1;
    }
     function member_allmembers_reg()
    {
         $query1 = $this->db->query("select count(*) as lastid from membership");
         $row1 = $query1->row_array();
		// print_r($row1);die;
		 return $row1;
    }
      function member_allmembers_reg11()
    {
         $query1 = $this->db->query("SELECT * FROM tosnumbers where mobile<>'' and email<>'' ");
         $row1 = $query1->result_array();
		// print_r($row1);die;
		 return $row1;
    }
	
	function lastyearabstractreg($searchText = '')
   {
	   $curr_date=date("Y")-1;
	  $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		  $this->db->where('year(BaseTbl.curr_time)', $curr_date);
		  $this->db->order_by("id", "desc");
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.Chief_Author  LIKE '%".$searchText."%'
                            OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        //echo "<pre>";
        //print_r($query);die;   
        $result = $query->result(); 
		//print_r($result);die;     
        return $result;  
	   
	   
   }
	    function exhibitionHistoy($exhibition_reg)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('BaseTbl.*,BaseTb2.exhibition_reg,BaseTb2.paymentmode,BaseTb2.status,BaseTb2.amount,BaseTb2.transdate,BaseTb2.curr_date');
         $this->db->from('mst_exhibition_booking as BaseTbl');
		 $this->db->join('exhibition_payment as BaseTb2', 'BaseTbl.exhibition_reg = BaseTb2.exhibition_reg','left');
      
         $this->db->where('BaseTbl.exhibition_reg', $exhibition_reg);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
	
		
	function thisyearabstractreg($searchText = '')
    {
		$curr_date=date("Y");
		
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		  $this->db->where('year(BaseTbl.curr_time)', $curr_date); 
		  $this->db->order_by("id", "desc");
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.Chief_Author  LIKE '%".$searchText."%'
                            OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
		  
        return $result;  
    }
	function todayabstractreg($searchText = '')
    {
		$curr_date=date("m/d/y");
		
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		  $this->db->where('BaseTbl.curr_date', $curr_date); 
		  $this->db->order_by("id", "desc");
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.Chief_Author  LIKE '%".$searchText."%'
                            OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
        
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
		  
        return $result;  
    }
    function pitchHistoy($pitch_regid)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('BaseTbl.*,BaseTb2.amount,BaseTb2.paymentmode,BaseTb2.status,BaseTb2.transactiondate');
         $this->db->from('mst_pitch as BaseTbl');
		 $this->db->join('pitch_payment as BaseTb2', 'BaseTbl.pitch_regid = BaseTb2.reg_id','left');
      
         $this->db->where('BaseTbl.pitch_regid', $pitch_regid);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
	function allabstracts($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.Chief_Author  LIKE '%".$searchText."%'
                            OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $this->db->order_by('BaseTbl.id','desc');
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
    
    	 function sendEmailToAll()
   { 
   
       $this->db->select('BaseTbl.email, BaseTbl.mobile');
       $this->db->from('tbl_users as BaseTbl');
       //$this->db->where('BaseTbl.id', $id);
       $query = $this->db->get();
       $result = $query->result_array(); 
     //  print_r($result);die;
	   return $result;
   }
   
	 function abstractemail($id)
   { 
   //echo $id;die;
       $this->db->select('*');
       $this->db->from('abstract_submission as BaseTbl');
       $this->db->where('BaseTbl.id', $id);
       $query = $this->db->get();
       $result = $query->result_array(); 
       //echo $result;die;
	   return $result;
   }
    function abstractemail1($id)
   { 
   //echo $id;die;
       $this->db->select('*');
       $this->db->from('abstract_submission');
       $this->db->where('id', $id);
       $query = $this->db->get();
       $result = $query->row_array(); 
       //echo $result;die;
	   return $result;
   }
   	 function DoctorProfile($email)
   { 
   
       $this->db->select('BaseTbl.*');
       $this->db->from('membership as BaseTbl');
       $this->db->where('BaseTbl.memberid', $email);
       $query = $this->db->get();
       $result = $query->row_array(); 
	   return $result;
   }
   
   	function abstractupdatestatus($id,$post)
    { 
//echo "yes";die;
$status=$post['status'];
//print_r($status);die;    
	 $array = array(
        'status' => $status,
        'approveddate'=>date("d-m-Y h:i:sa"),
        
);
	    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('abstract_submission'); 
  // retrive all record
  return TRUE;
      
    }
    
     function memberemail($id)
   { 
   
       $this->db->select('BaseTbl.email, BaseTbl.Mobile');
       $this->db->from('membership as BaseTbl');
       $this->db->where('BaseTbl.id', $id);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   	function memberupdatestatus($id,$post)
    { 
        	 
			$status=$post['status'];
	//echo "yes";die;
	 $query1 = $this->db->query("select * from membership where id='$id'");
			 $row1 = $query1->row_array();
			 $membership=$row1['membership'];
			 $memberid=$row1['memberid'];
			 if($membership=='Member in Waiting')
			 {
			     //echo "dd";die;
				if($status==1){
			
				$array = array(
							   'approve' => $status,
							   'approveddate'=>date("d-m-Y h:i:sa")
					
							   );
						   $this->db->set($array);
						  $this->db->where('id', $id);
						  $this->db->update('membership'); 
						  // retrive all record
					// echo "select email from  tbl_users";die;
				
		//echo $q="SELECT count(*) as count FROM tbl_users where lm_no='".$memberid."'"; die;
         $query21 = $this->db->query("SELECT count(*) as count FROM tbl_users where lm_no='".$memberid."'");
         $row=$query21->row_array();
         if($row['count']<1)
         {
         $query4 = $this->db->query("select * from membership where memberid='".$memberid."'");  
				   $row4 = $query4->row_array();
				   
					$array1 = array(
				'email' => $row4['email'],
				'password'=>$row4['Mobile'],
				'name'=>$row4['fname'],
				'lm_no'=>$row4['memberid'],
				'photo'=>$row4['photo'],
				'mobile'=>$row4['Mobile'],
				'roleId'=>2,
						   );
						    $this->db->insert('tbl_users', $array1);
						    $insert_id = $this->db->insert_id();
						   $mobile_no=$row4['Mobile'];
						   $name=$row4['fname'];
						   $htmlContent="Dear Dr ".$name.",Your membership id from TOS is ".$memberid." Please visit http://tsos.co.in/drprofile/admin/ to update your profile.";
				 $msg1= explode(' ', $htmlContent);
				 $msg2=implode("%20",$msg1);
			
			 
					 $from='TSOSEC';
					 $pswrd='123456';
					 $name1='tsos';
					 
					 $timeout = 160; // set to zero for no timeout
					 $ch = curl_init();
					 $myurl="http://9ksms.pointsms.in/API/sms.php?username=$name1&password=$pswrd&from=$from&to=$mobile_no&msg=$msg2&type=1&dnd_check=0";
					 curl_setopt ($ch, CURLOPT_URL, $myurl);
					 curl_setopt ($ch, CURLOPT_HEADER, 0);
					 curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
					 curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
					 $file_contents = curl_exec($ch);
					 curl_close($ch);
         }
         
          return $memberid;
		
				   }
				   if($status==-1){
			   
					  $array = array(
							   'approve' => $status,
							   'approveddate'=>date("d-m-Y h:i:sa")
							   
							   );
						   $this->db->set($array);
						  $this->db->where('id', $id);
						  $this->db->update('membership'); 
						  // retrive all record
						  
					 $query4 = $this->db->query("select * from  tbl_users where lm_no='".$memberid."'");
				$row4 = $query4->row_array();
				 if($row4['lm_no']==$memberid){
					 $query5 = $this->db->query("DELETE FROM  tbl_users WHERE lm_no = '".$memberid."' ");
				 
				 }
						 return TRUE;
				}
				
			 }
			if($membership=='Applied for Life Member')
			 {
				   if($status==1){
						  
				$array = array(
				'approve' => $status,
				'approveddate'=>date("d-m-Y h:i:sa")
				
						   );
				 $this->db->set($array);
				$this->db->where('id', $id);
			   $this->db->update('membership'); 
			  // retrive all record
			 $query21 = $this->db->query("SELECT count(*) as count FROM tbl_users where lm_no='".$memberid."'");
         $row=$query21->row_array();
         if($row['count']<1)
         {
         $query4 = $this->db->query("select * from membership where memberid='".$memberid."'");  
				   $row4 = $query4->row_array();
				   
					$array1 = array(
				'email' => $row4['email'],
				'password'=>$row4['Mobile'],
				'name'=>$row4['fname'],
				'lm_no'=>$row4['memberid'],
				'photo'=>$row4['photo'],
				'mobile'=>$row4['Mobile'],
				'roleId'=>2,
						   );
						    $this->db->insert('tbl_users', $array1);
						    $insert_id = $this->db->insert_id();
						   $mobile_no=$row4['Mobile'];
						   $name=$row4['fname'];
						   $htmlContent="Dear Dr ".$name.",Your membership id from TOS is ".$memberid." Please visit http://tsos.co.in/drprofile/admin/ to update your profile.";
				 $msg1= explode(' ', $htmlContent);
				 $msg2=implode("%20",$msg1);
			
			 
					 $from='TSOSEC';
					 $pswrd='123456';
					 $name1='tsos'; 
					 
					 $timeout = 160; // set to zero for no timeout
					 $ch = curl_init();
					 $myurl="http://9ksms.pointsms.in/API/sms.php?username=$name1&password=$pswrd&from=$from&to=$mobile_no&msg=$msg2&type=1&dnd_check=0";
					 curl_setopt ($ch, CURLOPT_URL, $myurl);
					 curl_setopt ($ch, CURLOPT_HEADER, 0);
					 curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
					 curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
					 $file_contents = curl_exec($ch);
					 curl_close($ch);
         }
        
			  
			  return $memberid; 
				   }
					 if($status==-1){
				  $array = array(
				  'approve' => $status,
				  'approveddate'=>date("d-m-Y h:i:sa"),
				 
						   );
					 $this->db->set($array);
					 $this->db->where('id', $id);
					 $this->db->update('membership'); 
					 // retrive all record
					   $query4 = $this->db->query("select * from  tbl_users where lm_no='".$memberid."'");
				$row4 = $query4->row_array();
				 if($row4['lm_no']==$memberid){
					 $query5 = $this->db->query("DELETE FROM  tbl_users WHERE 	lm_no = '".$memberid."' ");
				 
				 }
					  return TRUE; 
				   }
			 }

    }
    
	function allmembers($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.fname  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%'
							OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
	
	function PGcompletemembers($searchText = '')
    {
		
        $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		 $this->db->where('BaseTbl.membership', 'Applied for Life Member'); 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.fname  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%'
							OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
	function PGnowmembers($searchText = '')
    {
		
        $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		 $this->db->where('BaseTbl.membership', 'Member in Waiting'); 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.fname  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%'
							OR  BaseTbl.email  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
            $this->db->order_by('BaseTbl.id', 'DESC');
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
	 function memberHistory($id)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        
	     $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		$this->db->where('BaseTbl.id', $id);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
    function memberHistoryWithLM($memeberid)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        
	     $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		$this->db->where('BaseTbl.memberid', $memeberid);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	function membershipgetpayment($id)
	{
	     $this->db->select('*');
        $this->db->from('membership as BaseTbl');
		$this->db->where('BaseTbl.id', $id);        
         $query = $this->db->get();
         $user = $query->row_array();
         $memberrandom=$user['randomid'];
        // echo $memberrandom;die;
          $this->db->select('*');
        $this->db->from('MemberPaymentDetails as BaseTbl');
		$this->db->where('BaseTbl.randomid', $memberrandom);        
         $query1 = $this->db->get();
         $user1 = $query1->row_array();
         return $user1;
         
	}
	 function abstracthistory($id)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		$this->db->where('BaseTbl.id', $id);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
    
    function SaveAbstractSubmission($postvalues)
	{
	     @$comemberid1=@$postvalues['membership1'].@$postvalues['membership_number'];
	     @$comemberid2=@$postvalues['membership2'].@$postvalues['membership_number1'];
	     @$comemberid3=@$postvalues['membership3'].@$postvalues['membership_number2'];
	     @$comemberid4=@$postvalues['membership4'].@$postvalues['membership_number3'];
	     @$comemberid5=@$postvalues['membership5'].@$postvalues['membership_number4'];
	     @$comemberid6=@$postvalues['membership6'].@$postvalues['membership_number5'];
	     $description=$postvalues['description'];
	     $desc=str_replace( array( '\'', '"', ',' , ';', '<', '>' ), '', $description);
	  @$papersession=$postvalues["PaperSession"];
	 @$grand_rounds=$postvalues["grand_rounds"];
	 @$poster_session=$postvalues["poster_session"];
	 @$residents_only=$postvalues["residents_only"];
	 @$video_session=$postvalues["Video_session"];
	 @$non_competitive=$postvalues["non_competitive"];
	 @$Instruction_Course=$postvalues["Instruction_Course"];
	 @$Skills_transfer_course=$postvalues["Skills_transfer_course"];
	     $abstractfor="";
if(!$papersession=="")
{
   $abstractfor="P Ramchander Free Paper Session"; 
}
if(!$grand_rounds=="")
{
   $abstractfor="V V Ramana Rao Grand Rounds"; 
}
if(!$poster_session=="")
{
   $abstractfor="Manoj Mathur Poster Session"; 
}
if(!$residents_only=="")
{
   $abstractfor="N Subramanya Reddy Free Paper Session for Residents"; 
}
if(!$video_session=="")
{
   $abstractfor="Swarup Video Session"; 
}
if(!$non_competitive=="")
{
   $abstractfor="Non-competitive Free Paper Session"; 
}
if(!$Instruction_Course=="")
{
   $abstractfor="Instruction Course"; 
}
if(!$Skills_transfer_course=="")
{
   $abstractfor="Skills Transfer Course"; 
}

	     
                   $curr_date= date("m/d/y"); 
		           $sql6 = $this->db->query("select count(*) as totalmem from abstract_submission ");
                   $row6 = $sql6->row_array();
		 
	               $tmem= $row6['totalmem'];
                   $tmems=$tmem+1;
	               $tmember="ABS2020".$tmems;
	               $random=$tmember;
				   $sew=$this->db->query("SELECT * FROM abstract_submission ORDER BY `id` DESC LIMIT 1");
                   $sew = $sew->row_array();	
                   $inc= $sew['id'];
                   $incr=$inc+1;
                   $numbergen="TOS".date("my").$incr;
                    $post_data=array(
                   
                   'email_officer'=>@$postvalues['email'],
                   'postgraduate'=>$postvalues['postgraduate'],
                   'abstracttitle'=>$postvalues['abstracttitle'],
                   'mnnumber'=>@$postvalues['TOS_Membership_Number'],
                   'papersession'=>@$postvalues['PaperSession'],
                   'grand_rounds'=>@$postvalues['grand_rounds'],
                   'poster_session'=>@$postvalues['poster_session'],
                   'residents_only'=>@$postvalues['residents_only'],
                   'video_session'=>@$postvalues['Video_session'],
                   'non_competitive'=>@$postvalues['non_competitive'],
                   'Instruction_Course'=>@$postvalues['Instruction_Course'],
                   'Skills_transfer_course'=>@$postvalues['Skills_transfer_course'],
                   'Chief_Author'=>$postvalues['Chief_Author'],
				    
                   'TOS_Membership_Number'=>$postvalues['TOS_Membership_Number'],
                   'address'=>$postvalues['address'],
				   'phone'=>$postvalues['phone'],
				   'email'=>$postvalues['email'],
				   'dob'=>@$postvalues["dob"],
	               'age'=>@$postvalues["age"],
                   'co_authors_name'=>@$postvalues['co_authors_name'],
				  
                   'membership_number'=>@$comemberid1,
                   'co_authors_name1'=>@$postvalues['co_authors_name1'],
				  
                   'membership_number1'=>@$comemberid2,
                   'co_authors_name2'=>@$postvalues['co_authors_name2'],
				  
                   'membership_number2'=>@$comemberid3,
                   'co_authors_name3'=>@$postvalues['co_authors_name3'],
				  
				   'membership_number3'=>@$comemberid4,
				   'co_authors_name4'=>@$postvalues['co_authors_name4'],
				  
				   'membership_number4'=>@$comemberid5,
				   'co_authors_name5'=>@$postvalues['co_authors_name5'],
				  
				   'membership_number5'=>@$comemberid6,
				  
				   'description'=>$desc,
				   'curr_date'=>$curr_date,
				  
				   'printno'=>$numbergen,
				   
				   'status'=>'0',
				   'random_id'=>$random,
				   'abstractfor'=>$abstractfor
                   );
              //   echo "<pre>";print_r($post_data);DIE;
                   
		           $this->db->insert('abstract_submission',$post_data);
                   $insert_id = $this->db->insert_id();
				   if($insert_id!=''){
				        $this->sendsmsforabstract($insert_id);
				      $sew=$this->db->query("SELECT * FROM abstract_submission where id='$insert_id'");
                     return $sew1 = $sew->row_array();
			          
			       
				   }
				  
				   
				   
	}
	   function SaveAbstractSubmission1($postvalues)
	{
	     @$comemberid1=@$postvalues['membership1'].@$postvalues['membership_number'];
	     @$comemberid2=@$postvalues['membership2'].@$postvalues['membership_number1'];
	     @$comemberid3=@$postvalues['membership3'].@$postvalues['membership_number2'];
	     @$comemberid4=@$postvalues['membership4'].@$postvalues['membership_number3'];
	     @$comemberid5=@$postvalues['membership5'].@$postvalues['membership_number4'];
	     @$comemberid6=@$postvalues['membership6'].@$postvalues['membership_number5'];
	     $description=$postvalues['description'];
	     $desc=str_replace( array( '\'', '"', ',' , ';', '<', '>' ), '', $description);
	  @$papersession=$postvalues["PaperSession"];
	 @$grand_rounds=$postvalues["grand_rounds"];
	 @$poster_session=$postvalues["poster_session"];
	 @$residents_only=$postvalues["residents_only"];
	 @$video_session=$postvalues["Video_session"];
	 @$non_competitive=$postvalues["non_competitive"];
	 @$Instruction_Course=$postvalues["Instruction_Course"];
	 @$Skills_transfer_course=$postvalues["Skills_transfer_course"];
	     $abstractfor="";
if(!$papersession=="")
{
   $abstractfor="P Ramchander Free Paper Session"; 
}
if(!$grand_rounds=="")
{
   $abstractfor="V V Ramana Rao Grand Rounds"; 
}
if(!$poster_session=="")
{
   $abstractfor="Manoj Mathur Poster Session"; 
}
if(!$residents_only=="")
{
   $abstractfor="N Subramanya Reddy Free Paper Session for Residents"; 
}
if(!$video_session=="")
{
   $abstractfor="Swarup Video Session"; 
}
if(!$non_competitive=="")
{
   $abstractfor="Non-competitive Free Paper Session"; 
}
if(!$Instruction_Course=="")
{
   $abstractfor="Instruction Course"; 
}
if(!$Skills_transfer_course=="")
{
   $abstractfor="Skills Transfer Course"; 
}

	     
                   $curr_date= date("m/d/y"); 
		           $sql6 = $this->db->query("select count(*) as totalmem from abstract_submission ");
                   $row6 = $sql6->row_array();
		 
	               $tmem= $row6['totalmem'];
                   $tmems=$tmem+1;
	               $tmember="ABS2020".$tmems;
	               $random=$tmember;
				   $sew=$this->db->query("SELECT * FROM abstract_submission ORDER BY `id` DESC LIMIT 1");
                   $sew = $sew->row_array();	
                   $inc= $sew['id'];
                   $incr=$inc+1;
                   $numbergen="TOS".date("my").$incr;
                    $post_data=array(
                   
                   'email_officer'=>@$postvalues['email'],
                   'postgraduate'=>$postvalues['postgraduate'],
                   'abstracttitle'=>$postvalues['abstracttitle'],
                   'mnnumber'=>@$postvalues['TOS_Membership_Number'],
                   'papersession'=>@$postvalues['PaperSession'],
                   'grand_rounds'=>@$postvalues['grand_rounds'],
                   'poster_session'=>@$postvalues['poster_session'],
                   'residents_only'=>@$postvalues['residents_only'],
                   'video_session'=>@$postvalues['Video_session'],
                   'non_competitive'=>@$postvalues['non_competitive'],
                   'Instruction_Course'=>@$postvalues['Instruction_Course'],
                   'Skills_transfer_course'=>@$postvalues['Skills_transfer_course'],
                   'Chief_Author'=>$postvalues['Chief_Author'],
				    
                   'TOS_Membership_Number'=>$postvalues['TOS_Membership_Number'],
                   'address'=>$postvalues['address'],
				   'phone'=>$postvalues['phone'],
				   'email'=>$postvalues['email'],
				   'dob'=>@$postvalues["dob"],
	               'age'=>@$postvalues["age"],
                   'co_authors_name'=>@$postvalues['co_authors_name'],
				  
                   'membership_number'=>@$comemberid1,
                   'co_authors_name1'=>@$postvalues['co_authors_name1'],
				  
                   'membership_number1'=>@$comemberid2,
                   'co_authors_name2'=>@$postvalues['co_authors_name2'],
				  
                   'membership_number2'=>@$comemberid3,
                   'co_authors_name3'=>@$postvalues['co_authors_name3'],
				  
				   'membership_number3'=>@$comemberid4,
				   'co_authors_name4'=>@$postvalues['co_authors_name4'],
				  
				   'membership_number4'=>@$comemberid5,
				   'co_authors_name5'=>@$postvalues['co_authors_name5'],
				  
				   'membership_number5'=>@$comemberid6,
				  
				   'description'=>$desc,
				   'curr_date'=>$curr_date,
				  
				   'printno'=>$numbergen,
				   
				   'status'=>'0',
				   'random_id'=>$random,
				   'abstractfor'=>$abstractfor
                   );
              //   echo "<pre>";print_r($post_data);DIE;
                   
		           $this->db->insert('abstract_submission',$post_data);
                   $insert_id = $this->db->insert_id();
				   if($insert_id!=''){
				      // echo "ok";die;
				       $this->sendsmsforabstract($insert_id);
				      $sew=$this->db->query("SELECT * FROM abstract_submission where id='$insert_id'");
                     return $sew1 = $sew->row_array();
				   }
	}
				  
	function sendsmsforabstract($insert_id)
	{
	    //echo "ok";echo $insert_id;die;
	  $sew=$this->db->query("SELECT * FROM abstract_submission where id='$insert_id'");
      $sew = $sew->row_array();	
      $printno= $sew['printno'];
      $Chief_Author= $sew['Chief_Author'];
	  $Chief_Author1= explode(' ', $Chief_Author);
	  $string=implode("%20",$Chief_Author1);
	  $abstractfor=$sew['abstractfor'];
	  $words1 = explode(' ',$abstractfor);
	  $string1=implode("%20",$words1);
	  $phone=$sew['phone'];
	$msg="Dear%20".$string."%20Thank%20You%20for%20submitting%20the%20abstract%20for%20the%20session%20".$string1."%20for%20presentation%20at%20TOS%202020.%20It%20will%20undergo%20the%20due%20process%20review.%20We%20will%20update%20you%20about%20the%20outcome%20soon%20by%20Email%20Sincerely%20Dr%20Santosh%20G%20%20Honavar%20Chairman,%20Scientific%20Committee%20";

$from='TSOSEC';
$pswrd='123456';
$name='tsos';
$timeout = 160; // set to zero for no timeout
$ch = curl_init();
$myurl="http://rock2sms.pointsms.in/API/sms.php?username=$name&password=$pswrd&from=$from&to=$phone&msg=$msg&type=1&dnd_check=0";


                                               
                                               curl_setopt ($ch, CURLOPT_URL, $myurl);
                                               curl_setopt ($ch, CURLOPT_HEADER, 0);
                                               curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
                                               curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
                                               $file_contents = curl_exec($ch);
                                               curl_close($ch);
                                               
 //$num="9848304001";	
                $num1="9848304001";											   
                $msg1="Paper%20Submitted%20from%20".$string."%20with%20reference%20ID%20is%20".$printno."";
                $from='TSOSEC';
                $pswrd='123456';
                $name='tsos';
                $timeout = 160; // set to zero for no timeout
                $ch = curl_init();
                $myurl="http://rock2sms.pointsms.in/API/sms.php?username=$name&password=$pswrd&from=$from&to=$num1&msg=$msg1&type=1&dnd_check=0";
                                               curl_setopt ($ch, CURLOPT_URL, $myurl);
                                               curl_setopt ($ch, CURLOPT_HEADER, 0);
                                               curl_setopt ($ch, CURLOPT_RETURNTRANSFER, 1);
                                               curl_setopt ($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
                                               $file_contents = curl_exec($ch);
                                               curl_close($ch); 		
	    
	}
	function sendemailforabstract($insert_id)
	{
	   //echo $insert_id;die;
	  $sew=$this->db->query("SELECT * FROM abstract_submission where id='$insert_id'");
      $sew = $sew->row_array();	
      $printno= $sew['printno'];
      $Chief_Author= $sew['Chief_Author'];
	  $Chief_Author1= explode(' ', $Chief_Author);
	  $namess=implode("%20",$Chief_Author1);
	  $email_officer= $sew['email_officer'];
	  
	  $abstractfor=$sew['abstractfor'];
	  $words1 = explode(' ',$abstractfor);
	  $string1=implode("%20",$words1);
	  $phone=$sew['phone'];
	   
   $to      = $email_officer;
   
   $subject = "Dear ".$Chief_Author.", your Request has been successfully submitted !! ";
// $message = "Dear " .$Chief_Author. "Your Abstract Submition login Details, Your user name is ".$email_officer." <br> Password is" .$phone.
//          "<p>Thank you for submitting the abstract for the session" .$abstractfor. "for presentation at TOS 2019. It will undergo the due process of peer review and the results will be informed to you</p>
//          <p><br>
//          Sincerely,<br>
//          Dr Santosh G Honavar<br>
// Chairman, Scientific Committee - TOS<br>
// Centre for Sight<br>
// Ashoka Capitol<br>
// Road No 2, Banjara Hills<br>
// Hyderabad 500034<br>
// e-mail: tos.scientific@gmail.com<br>
// SMS/WhatsApp: 98483-04001<br>
//          </p>";

    $this->abstractemails_send($to,'',$subject);
	}
	
	function abstractemails_send($email,$content,$subject)
	{
	    //echo "now";die;
		 $this->load->library('email');
        $this->email->from('sunakshiverma887@gmail.com', 'Your Name');
        $this->email->to("sunakshiverma887@gmail.com");
        $this->email->subject('hhh');
        $this->email->message('bhhhh');
        $this->email->send();
         echo $this->email->print_debugger();
        echo "send";die;
	 }
	function get_nonmemberdetails($email)
	{
	    //echo $email;die;
	     $this->db->select('*');
         $this->db->from('abstrac_reg');
		 $this->db->where('email', $email);        
         $query = $this->db->get();
         return $query->row_array();
         
         
	}
 function Doctorprofileupdate($memberid,$photo,$post)
    {   
        if($photo!=''){
       
         @$array = array('FullName'=>$post['name'],'FatherName'=>$post['fname'],'DateofBirth'=>$post['dateofbirth'],'Gender'=>$post['gender'],'Email'=>$post['email'],'Mobile'=>$post['mobile'],'AlternateMobile'=>$post['alternatemobile'],'Photo'=>$photo,'MbbsUniversity'=>$post['mbbsuniversity'],'MbbsCollege'=>$post['mbbscollege'],'MbbsYear'=>$post['mbbsyear'],'PgUniversity'=>$post['pguniversity'],'PgCollege'=>$post['pgcollege'],'PgYear'=>$post['pgyear'],'NativeDistrict'=>$post['distric'],'Pincode'=>$post['pincode'],'PresentAddress'=>$post['Present_Address'],'PermanentAddress'=>$post['Permanent_Address']  
        
        
);
    $this->db->set($array);
$this->db->where('Memberid', $memberid);
$this->db->update('DoctorProfile');

}else{
    
    @$array = array('FullName'=>$post['name'],'FatherName'=>$post['fname'],'DateofBirth'=>$post['dateofbirth'],'Gender'=>$post['gender'],'Email'=>$post['email'],'Mobile'=>$post['mobile'],'AlternateMobile'=>$post['alternatemobile'],'MbbsUniversity'=>$post['mbbsuniversity'],'MbbsCollege'=>$post['mbbscollege'],'MbbsYear'=>$post['mbbsyear'],'PgUniversity'=>$post['pguniversity'],'PgCollege'=>$post['pgcollege'],'PgYear'=>$post['pgyear'],'NativeDistrict'=>$post['distric'],'Pincode'=>$post['pincode'],'PresentAddress'=>$post['Present_Address'],'PermanentAddress'=>$post['Permanent_Address']  
        
        
);
    $this->db->set($array);
$this->db->where('Memberid', $memberid);
$this->db->update('DoctorProfile');

    
}


  @$array = array('fname'=>$post['name'],'father_husband'=>$post['fname'],'dob'=>$post['dateofbirth'],'gender'=>$post['gender'],'email'=>$post['email'],'Mobile'=>$post['mobile'],'Photo'=>$photo,'distric'=>$post['distric'],'Present_Address'=>$post['Present_Address'],'Permanent_Address'=>$post['Permanent_Address'] );
		// print_r($array);die;
		 @$array1 = array('name'=>$post['name'],'email'=>$post['email'],'mobile'=>$post['mobile'],'photo'=>$photo );
          $this->db->set($array);
          $this->db->where('memberid', $memberid);
          $this->db->update('membership');
          $this->db->set($array1);
          $this->db->where('lm_no', $memberid);
          $this->db->update('tbl_users');
	
    	$query1 = $this->db->query("select * from DoctorProfile where  `Memberid`='".$post['memberid']."'");
         $row1 = $query1->row_array();
		 return $row1;
         //$user = $query->row_array();
		 //return $user;
      //print_r($user);die;
    }
    
function SaveDoctorProfile12($postvalues,$photo,$profile,$familypic1,$familypic2,$familypic3,$familypic4)
    {
        
		//print_r($post);die;
		$curr_date= date("d-m-Y"); 
		 $sql6 = $this->db->query("select count(*) as totalmem from DoctorProfile ");
                   $row6 = $sql6->row_array();
		 
	               $tmem= $row6['totalmem'];
                   $tmems=$tmem+1;
	               $tmember="DOC2018".$tmems;
	               $random=$tmember;
        $post_data=array('randomid'=>$random,
                   'Memberid'=>$postvalues['memberid'],
                   'FullName'=>$postvalues['name'],
                   'FatherName'=>$postvalues['fname'],
                   'DateofBirth'=>$postvalues['dateofbirth'],
                   'Gender'=>$postvalues['gender'],
                   'Email'=>$postvalues['email'],
                   'Mobile'=>$postvalues['mobile'],
                   'AlternateMobile'=>$postvalues['alternatemobile'],
                   'Photo'=>$photo,
                   'MbbsUniversity'=>$postvalues['mbbsuniversity'],
                   'MbbsCollege'=>$postvalues['mbbscollege'],
                   'MbbsYear'=>$postvalues['mbbsyear'],
                   'PgUniversity'=>$postvalues['pguniversity'],
                   'PgCollege'=>$postvalues['pgcollege'],
                   'PgYear'=>$postvalues['pgyear'],
                   'NativeDistrict'=>$postvalues['distric'],
                   'Pincode'=>$postvalues['pincode'],
                   'PresentAddress'=>$postvalues['Present_Address'],
                   'PermanentAddress'=>$postvalues['Permanent_Address'],
                   'hobbies'=>$postvalues['hobbies'],
                   'profile'=>$profile,
                   'WantToView'=>$postvalues['viewed'],
                   'Date'=>$curr_date);
                 // echo "<pre>";print_r($post_data);
                   
		           $this->db->insert('DoctorProfile',$post_data);
                   $insert_id = $this->db->insert_id();
                        @$array = array('fname'=>$postvalues['name'],'father_husband'=>$postvalues['fname'],'dob'=>$postvalues['dateofbirth'],'gender'=>$postvalues['gender'],'email'=>$postvalues['email'],'Mobile'=>$postvalues['mobile'],'Photo'=>$photo,'distric'=>$postvalues['distric'],'Present_Address'=>$postvalues['Present_Address'],'Permanent_Address'=>$postvalues['Permanent_Address'] );
		// print_r($array);die;
		 @$array1 = array('name'=>$postvalues['name'],'email'=>$postvalues['email'],'mobile'=>$postvalues['mobile'],'photo'=>$photo );
          $this->db->set($array);
          $this->db->where('memberid', $postvalues['memberid']);
          $this->db->update('membership');
          $this->db->set($array1);
          $this->db->where('lm_no', $postvalues['memberid']);
          $this->db->update('tbl_users');
     //INSERT DOCTOR FAMILY DEATILS  
     
                   $Relationship1=$postvalues['Relationship1'];
                   @$Relationship2=$postvalues['Relationship2'];
                   @$Relationship3=$postvalues['Relationship3'];
                   if(!$Relationship1=='')
                   {
                    $post_familydata1=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>$Relationship1,
                   'Name'=>$postvalues['Rel_name1'],
                   'Qualification'=>$postvalues['Rel_qualification1'],
                   'Designation'=>$postvalues['Rel_designation1']);
                  
                    echo "<pre>";print_r($post_familydata1);
                   
                   }
                
                 
                    if(!@$Relationship2=='')
                   {
                    $post_familydata2=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>@$Relationship2,
                   'Name'=>@$postvalues['Rel_name2'],
                   'Qualification'=>@$postvalues['Rel_qualification2'],
                   'Designation'=>@$postvalues['Rel_designation2']);
                    echo "<pre>";print_r($post_familydata2);
                   }
                   
                   if(!@$Relationship3=='')
                   {
                    $post_familydata3=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>@$Relationship3,
                   'Name'=>@$postvalues['Rel_name3'],
                   'Qualification'=>@$postvalues['Rel_qualification3'],
                   'Designation'=>@$postvalues['Rel_designation3']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           echo "<pre>";print_r($post_familydata3);
                   }
                   
      //INSERT DOCTOR FAMILY PHOTOS 
      
                    $post_familyphoto=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'pic1'=>$familypic1,
                   'pic2'=>$familypic2,
                   'pic3'=>$familypic3,
                   'pic4'=>$familypic4);
                    //echo "<pre>";print_r($post_familyphoto);die;
                   
		            echo "<pre>";print_r($post_familyphoto);
    
     //INSERT DOCTOR PROFESSION DEATILS 
     
                   @$Sector1=$postvalues['Sector1'];
                   @$Sector2=$postvalues['Sector2'];
                   @$Sector3=$postvalues['Sector3'];
                   @$Sector4=$postvalues['Sector4'];
                   if(!@$Sector1=='')
                   {
                    $post_profession1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>$Sector1,
                   'role'=>$postvalues['Role1'],
                   'hospital'=>$postvalues['hospital1'],
                   'fromyear'=>$postvalues['fromyear1'],
                   'toyear'=>$postvalues['toyear1']);
                   
                    echo "<pre>";print_r($post_profession1);
                   
		         
                   }
                    if(!@$Sector2=='')
                   {
                    $post_profession2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector2,
                   'role'=>@$postvalues['Role2'],
                   'hospital'=>@$postvalues['hospital2'],
                   'fromyear'=>@$postvalues['fromyear2'],
                   'toyear'=>@$postvalues['toyear2']);
                    echo "<pre>";print_r($post_profession2);
                 
                   }
                    if(!@$Sector3=='')
                   {
                    $post_profession3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector3,
                   'role'=>@$postvalues['Role3'],
                   'hospital'=>@$postvalues['hospital3'],
                   'fromyear'=>@$postvalues['fromyear3'],
                   'toyear'=>@$postvalues['toyear3']);
                   
                   echo "<pre>";print_r($post_profession3);
                   }
                    if(!@$Sector4=='')
                   {
                    $post_profession4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector4,
                   'role'=>@$postvalues['Role4'],
                   'hospital'=>@$postvalues['hospital4'],
                   'fromyear'=>@$postvalues['fromyear4'],
                   'toyear'=>@$postvalues['toyear4']);
                  echo "<pre>";print_r($post_profession4);
                   }
           
         //INSERT DOCTOR PUBLICATIONS/PRESENTATIONS    
                   
                   @$Publication1=$postvalues['Publication1'];
                   @$Publication2=$postvalues['Publication2'];
                   @$Publication3=$postvalues['Publication3'];
                   @$Publication4=$postvalues['Publication4'];
                   if(!@$Publication1=='')
                   {
                    $post_publication1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication1,
                   'year'=>@$postvalues['Publication_Year1']);
                   
		           echo "<pre>";print_r($post_publication1);
                   }
                    if(!@$Publication2=='')
                   {
                    $post_publication2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication2,
                   'year'=>@$postvalues['Publication_Year2']);
                   
		          echo "<pre>";print_r($post_publication2);
                   }
                    if(!@$Publication3=='')
                   {
                    $post_publication3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication3,
                   'year'=>@$postvalues['Publication_Year3']);
                   
		           echo "<pre>";print_r($post_publication3);
                   }
                   if(!@$Publication4=='')
                   {
                    $post_publication4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication4,
                   'year'=>@$postvalues['Publication_Year4']);
                  echo "<pre>";print_r($post_publication3);
                   }
       
       //INSERT DOCTOR AWARD/REWARDS     
       
                   
                   @$Award_name1=$postvalues['Award_name1'];
                   @$Award_name2=$postvalues['Award_name2'];
                   @$Award_name3=$postvalues['Award_name3'];
                   @$Award_name4=$postvalues['Award_name4'];
                   if(!@$Award_name1=='')
                   {
                    $post_award1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name1,
                   'year'=>@$postvalues['Award_Year1']);
                   
		         echo "<pre>";print_r($post_award1);
                   }
                   if(!@$Award_name2=='')
                   {
                    $post_award2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name2,
                   'year'=>@$postvalues['Award_Year2']);
                   
		          echo "<pre>";print_r($post_award2);
                   }
                   if(!@$Award_name3=='')
                   {
                    $post_award3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name3,
                   'year'=>@$postvalues['Award_Year3']);
                   
		          echo "<pre>";print_r($post_award3);
                   }
                   if(!@$Award_name4=='')
                   {
                    $post_award4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name4,
                   'year'=>@$postvalues['Award_Year4']);
                   
		           echo "<pre>";print_r($post_award4);
                   }
                   
                   
                   
        
    }
    function SaveDoctorProfile($postvalues,$photo,$profile,$familypic1,$familypic2,$familypic3,$familypic4)
    {
         
        
		//print_r($post);die;
		$curr_date= date("d-m-Y"); 
		 $sql6 = $this->db->query("select count(*) as totalmem from DoctorProfile ");
                   $row6 = $sql6->row_array();
		 
	               $tmem= $row6['totalmem'];
                   $tmems=$tmem+1;
	               $tmember="DOC2018".$tmems;
	               $random=$tmember;
        $post_data=array('randomid'=>$random,
                   'Memberid'=>$postvalues['memberid'],
                   'FullName'=>$postvalues['name'],
                   'FatherName'=>$postvalues['fname'],
                   'DateofBirth'=>$postvalues['dateofbirth'],
                   'Gender'=>$postvalues['gender'],
                   'Email'=>$postvalues['email'],
                   'Mobile'=>$postvalues['mobile'],
                   'AlternateMobile'=>$postvalues['alternatemobile'],
                   'Photo'=>$photo,
                   'MbbsUniversity'=>$postvalues['mbbsuniversity'],
                   'MbbsCollege'=>$postvalues['mbbscollege'],
                   'MbbsYear'=>$postvalues['mbbsyear'],
                   'PgUniversity'=>$postvalues['pguniversity'],
                   'PgCollege'=>$postvalues['pgcollege'],
                   'PgYear'=>$postvalues['pgyear'],
                   'NativeDistrict'=>$postvalues['distric'],
                   'Pincode'=>$postvalues['pincode'],
                   'PresentAddress'=>$postvalues['Present_Address'],
                   'PermanentAddress'=>$postvalues['Permanent_Address'],
                   'hobbies'=>$postvalues['hobbies'],
                   'profile'=>$profile,
                   'WantToView'=>$postvalues['viewed'],
                   'Date'=>$curr_date);
                 // echo "<pre>";print_r($post_data);
                   
		           $this->db->insert('DoctorProfile',$post_data);
                   $insert_id = $this->db->insert_id();
                   @$array = array('fname'=>$postvalues['name'],'father_husband'=>$postvalues['fname'],'dob'=>$postvalues['dateofbirth'],'gender'=>$postvalues['gender'],'email'=>$postvalues['email'],'Mobile'=>$postvalues['mobile'],'Photo'=>$photo,'distric'=>$postvalues['distric'],'Present_Address'=>$postvalues['Present_Address'],'Permanent_Address'=>$postvalues['Permanent_Address'] );
		// print_r($array);die;
		 @$array1 = array('name'=>$postvalues['name'],'email'=>$postvalues['email'],'mobile'=>$postvalues['mobile'],'photo'=>$photo );
          $this->db->set($array);
          $this->db->where('memberid', $postvalues['memberid']);
          $this->db->update('membership');
          $this->db->set($array1);
          $this->db->where('lm_no', $postvalues['memberid']);
          $this->db->update('tbl_users');
                   
     //INSERT DOCTOR FAMILY DEATILS 
     
     
                   $Relationship1=$postvalues['Relationship1'];
                   @$Relationship2=$postvalues['Relationship2'];
                   @$Relationship3=$postvalues['Relationship3'];
                   if(!$Relationship1=='')
                   {
                    $post_familydata1=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>$Relationship1,
                   'Name'=>$postvalues['Rel_name1'],
                   'Qualification'=>$postvalues['Rel_qualification1'],
                   'Designation'=>$postvalues['Rel_designation1']);
                   // echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorFamily',$post_familydata1);
                   $insert_id2 = $this->db->insert_id();
                   }
                    if(!@$Relationship2=='')
                   {
                    $post_familydata2=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>@$Relationship2,
                   'Name'=>@$postvalues['Rel_name2'],
                   'Qualification'=>@$postvalues['Rel_qualification2'],
                   'Designation'=>@$postvalues['Rel_designation2']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorFamily',$post_familydata2);
                   $insert_id3 = $this->db->insert_id();
                   }
                   if(!@$Relationship3=='')
                   {
                    $post_familydata3=array('RegistrationID'=>$insert_id,
                   'Memberid'=>$postvalues['memberid'],
                   'Relation'=>@$Relationship3,
                   'Name'=>@$postvalues['Rel_name3'],
                   'Qualification'=>@$postvalues['Rel_qualification3'],
                   'Designation'=>@$postvalues['Rel_designation3']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorFamily',$post_familydata3);
                   $insert_id4 = $this->db->insert_id();
                   }
                   
      //INSERT DOCTOR FAMILY PHOTOS 
      
                    $post_familyphoto=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'pic1'=>$familypic1,
                   'pic2'=>$familypic2,
                   'pic3'=>$familypic3,
                   'pic4'=>$familypic4 );
                    //echo "<pre>";print_r($post_familyphoto);die;
                   
		           $this->db->insert('DoctorfamilyPhoto',$post_familyphoto);
                   $insert_id5 = $this->db->insert_id();
    
     //INSERT DOCTOR PROFESSION DEATILS 
     
                   @$Sector1=$postvalues['Sector1'];
                   @$Sector2=$postvalues['Sector2'];
                   @$Sector3=$postvalues['Sector3'];
                   @$Sector4=$postvalues['Sector4'];
                   if(!@$Sector1=='')
                   {
                    $post_profession1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>$Sector1,
                   'role'=>$postvalues['Role1'],
                   'hospital'=>$postvalues['hospital1'],
                   'fromyear'=>$postvalues['fromyear1'],
                   'toyear'=>$postvalues['toyear1']);
                   
                   // echo "<pre>";print_r($post_familyphoto);die;
                   
		           $this->db->insert('DoctorPressionalDetails',$post_profession1);
                   $insert_id6 = $this->db->insert_id();
                   }
                    if(!@$Sector2=='')
                   {
                    $post_profession2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector2,
                   'role'=>@$postvalues['Role2'],
                   'hospital'=>@$postvalues['hospital2'],
                   'fromyear'=>@$postvalues['fromyear2'],
                   'toyear'=>@$postvalues['toyear2']);
                   
                   // echo "<pre>";print_r($post_familyphoto);die;
                   
		           $this->db->insert('DoctorPressionalDetails',$post_profession2);
                   $insert_id7 = $this->db->insert_id();
                   }
                    if(!@$Sector3=='')
                   {
                    $post_profession3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector3,
                   'role'=>@$postvalues['Role3'],
                   'hospital'=>@$postvalues['hospital3'],
                   'fromyear'=>@$postvalues['fromyear3'],
                   'toyear'=>@$postvalues['toyear3']);
                   
                    //echo "<pre>";print_r($post_familyphoto);die;
                   
		           $this->db->insert('DoctorPressionalDetails',$post_profession3);
                   $insert_id8 = $this->db->insert_id();
                   }
                    if(!@$Sector4=='')
                   {
                    $post_profession4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'sector'=>@$Sector4,
                   'role'=>@$postvalues['Role4'],
                   'hospital'=>@$postvalues['hospital4'],
                   'fromyear'=>@$postvalues['fromyear4'],
                   'toyear'=>@$postvalues['toyear4']);
                   
                    //echo "<pre>";print_r($post_familyphoto);die;
                   
		           $this->db->insert('DoctorPressionalDetails',$post_profession4);
                   $insert_id8 = $this->db->insert_id();
                   }
           
         //INSERT DOCTOR PUBLICATIONS/PRESENTATIONS    
                   
                   @$Publication1=$postvalues['Publication1'];
                   @$Publication2=$postvalues['Publication2'];
                   @$Publication3=$postvalues['Publication3'];
                   @$Publication4=$postvalues['Publication4'];
                   if(!@$Publication1=='')
                   {
                    $post_publication1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication1,
                   'year'=>@$postvalues['Publication_Year1']);
                   
		           $this->db->insert('DoctorPublications',$post_publication1);
                   $insert_id9 = $this->db->insert_id();
                   }
                    if(!@$Publication2=='')
                   {
                    $post_publication2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication2,
                   'year'=>@$postvalues['Publication_Year2']);
                   
		           $this->db->insert('DoctorPublications',$post_publication2);
                   $insert_id10 = $this->db->insert_id();
                   }
                    if(!@$Publication3=='')
                   {
                    $post_publication3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication3,
                   'year'=>@$postvalues['Publication_Year3']);
                   
		           $this->db->insert('DoctorPublications',$post_publication3);
                   $insert_id11 = $this->db->insert_id();
                   }
                   if(!@$Publication4=='')
                   {
                    $post_publication4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'publication'=>@$Publication4,
                   'year'=>@$postvalues['Publication_Year4']);
                   
		           $this->db->insert('DoctorPublications',$post_publication4);
                   $insert_id12 = $this->db->insert_id();
                   }
       
       //INSERT DOCTOR AWARD/REWARDS     
       
                   
                   @$Award_name1=$postvalues['Award_name1'];
                   @$Award_name2=$postvalues['Award_name2'];
                   @$Award_name3=$postvalues['Award_name3'];
                   @$Award_name4=$postvalues['Award_name4'];
                   if(!@$Award_name1=='')
                   {
                    $post_award1=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name1,
                   'year'=>@$postvalues['Award_Year1']);
                   
		           $this->db->insert('DoctorAwards',$post_award1);
                   $insert_id13 = $this->db->insert_id();
                   }
                   if(!@$Award_name2=='')
                   {
                    $post_award2=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name2,
                   'year'=>@$postvalues['Award_Year2']);
                   
		           $this->db->insert('DoctorAwards',$post_award2);
                   $insert_id14 = $this->db->insert_id();
                   }
                   if(!@$Award_name3=='')
                   {
                    $post_award3=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name3,
                   'year'=>@$postvalues['Award_Year3']);
                   
		           $this->db->insert('DoctorAwards',$post_award3);
                   $insert_id15 = $this->db->insert_id();
                   }
                   if(!@$Award_name4=='')
                   {
                    $post_award4=array('regid'=>$insert_id,
                   'memberid'=>$postvalues['memberid'],
                   'award'=>@$Award_name4,
                   'year'=>@$postvalues['Award_Year4']);
                   
		           $this->db->insert('DoctorAwards',$post_award4);
                   $insert_id16 = $this->db->insert_id();
                   }
                   
                   
                   
        
    }
    function ViewDoctorProfile($email)
	{
		$query1 = $this->db->query("select * from DoctorProfile where Email='$email'");
         $row1 = $query1->row_array();
		 return $row1;
	}
	function DoctorViewProfile($memberid)
	{
		$query1 = $this->db->query("select * from DoctorProfile where Memberid='$memberid'");
         $row1 = $query1->row_array();
		 return $row1;
	}
	function ViewDoctorPublications($memberid)
	{
		$query1 = $this->db->query("select * from DoctorPublications where memberid='$memberid'");
         $row1 = $query1->result();
		 return $row1;
	}
	function ViewDoctorprofession($memberid)
	{
		$query1 = $this->db->query("select * from DoctorPressionalDetails where memberid='$memberid'");
         $row1 = $query1->result();
		 return $row1;
	}
	
	function ViewDoctorfamilyphoto($memberid)
	{
		$query1 = $this->db->query("select * from DoctorfamilyPhoto where memberid='$memberid'");
         $row1 = $query1->row_array();
		 return $row1;
	}
	
	function ViewDoctorfamily($memberid)
	{
		$query1 = $this->db->query("select * from DoctorFamily where Memberid='$memberid'");
         $row1 = $query1->result();
		 return $row1;
	}
	
	function ViewDoctorawards($memberid)
	{
		$query1 = $this->db->query("select * from DoctorAwards where memberid='$memberid'");
         $row1 = $query1->result();
		 return $row1;
	}
	function DoctorFamilyDetailsUpdate($postvalues,$id)
	{
	     @$array = array('Relation'=>$postvalues['Relationship1'],
	                     'Name'=>$postvalues['Rel_name1'],
	                     'Qualification'=>$postvalues['Rel_qualification1'],
	                     'Designation'=>$postvalues['Rel_designation1']
	                     
                         );
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorFamily');
 return TRUE; 
	}
	function DoctorFamilyViewProfile($id)
	{
	   	$query1 = $this->db->query("select * from DoctorFamily where id='$id'");
         $row1 = $query1->row_array();
		 return $row1; 
	}
	function DoctorFamilyDetailsdelete($id)
	{
	  	$query1 = $this->db->query("delete from DoctorFamily where id='$id'");
         //$row1 = $query1->result();
		 return $query1;   
	}
	function AddNewDoctorFamilyDetails($postvalues,$Memberid)
	{
	     $query1 = $this->db->query("select * from DoctorFamily where Memberid='$Memberid'");
         $row1 = $query1->row_array();
         $RegistrationID=$row1['RegistrationID'];
         $post_familydata=array('RegistrationID'=>$RegistrationID,
                   'Memberid'=>$Memberid,
                   'Relation'=>@$postvalues['Relationship'],
                   'Name'=>@$postvalues['Rel_name'],
                   'Qualification'=>@$postvalues['Rel_qualification'],
                   'Designation'=>@$postvalues['Rel_designation']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorFamily',$post_familydata);
                   $insert_id3 = $this->db->insert_id();
		 return $insert_id3; 
	}
	function updateDoctorHobbies($postvalues,$Memberid)
	{
	   @$array = array('hobbies'=>$postvalues['hobbies1']
	                    
                         );
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('Memberid', $Memberid);
$this->db->update('DoctorProfile');
 return TRUE;   
	}
	function DoctorprofessionDetailsUpdate($postvalues,$id)
	{
	    @$array = array('sector'=>$postvalues['Sector'],
	                     'role'=>$postvalues['Role'],
	                     'hospital'=>$postvalues['hospital'],
	                     'fromyear'=>$postvalues['fromyear'],
	                     'toyear'=>$postvalues['toyear']
                         );
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorPressionalDetails');
 return TRUE; 
	}
	function DoctorprofessionDetailsdelete($id)
	{
	  $query1 = $this->db->query("delete from DoctorPressionalDetails where id='$id'");
         //$row1 = $query1->result();
		 return $query1;   
	}
	function DoctornewprofessionDetails($postvalues,$Memberid)
	{
	     $query1 = $this->db->query("select * from DoctorPressionalDetails where memberid='$Memberid'");
         $row1 = $query1->row_array();
         $RegistrationID=$row1['regid'];
         $post_professiondata=array('regid'=>$RegistrationID,
                   'memberid'=>$Memberid,
                   'sector'=>@$postvalues['newSector'],
                   'role'=>@$postvalues['newRole'],
                   'hospital'=>@$postvalues['newhospital'],
                   'fromyear'=>@$postvalues['newfromyear'],
                   'toyear'=>@$postvalues['newtoyear']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorPressionalDetails',$post_professiondata);
                   $insert_id3 = $this->db->insert_id();
		 return $insert_id3; 
	}
		function editdoctorpublication($postvalues,$id)
	{
	    @$array = array('publication'=>$postvalues['publication'],
	                     'year'=>$postvalues['publicationyear']
	                    );
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorPublications');
 return TRUE; 
	}
function deletepublicationdetails($id)
	{
	  $query1 = $this->db->query("delete from DoctorPublications where id='$id'");
         //$row1 = $query1->result();
		 return $query1;   
	}
function newdoctorpublication($postvalues,$Memberid)
	{
	     $query1 = $this->db->query("select * from DoctorPublications where memberid='$Memberid'");
         $row1 = $query1->row_array();
         $RegistrationID=$row1['regid'];
         $post_DoctorPublications=array('regid'=>$RegistrationID,
                   'memberid'=>$Memberid,
                   'publication'=>@$postvalues['newpublication'],
                   'year'=>@$postvalues['newpublicationyear']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorPublications',$post_DoctorPublications);
                   $insert_id3 = $this->db->insert_id();
		 return $insert_id3; 
	}
function newdoctoraward($postvalues,$Memberid)
	{
	     $query1 = $this->db->query("select * from DoctorAwards where memberid='$Memberid'");
         $row1 = $query1->row_array();
         $RegistrationID=$row1['regid'];
         $post_Doctoraward=array('regid'=>$RegistrationID,
                   'memberid'=>$Memberid,
                   'award'=>@$postvalues['newaward'],
                   'year'=>@$postvalues['newawardyear']);
                    //echo "<pre>";print_r($post_data);die;
                   
		           $this->db->insert('DoctorAwards',$post_Doctoraward);
                   $insert_id3 = $this->db->insert_id();
		 return $insert_id3; 
	}
function editdoctorawards($postvalues,$id)
	{
	    @$array = array('award'=>$postvalues['award'],
	                     'year'=>$postvalues['awardsyear']
	                    );
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorAwards');
 return TRUE; 
	}
function deleteawarddetails($id)
	{
	  $query1 = $this->db->query("delete from DoctorAwards where id='$id'");
         //$row1 = $query1->result();
		 return $query1;   
	}
function editdoctorfamilyphoto($photo,$id,$no)
{
 
   if($no==1)
   {
      @$array = array('pic1'=>$photo);
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorfamilyPhoto');
 return TRUE;  
   }
    if($no==2)
   {
      @$array = array('pic2'=>$photo);
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorfamilyPhoto');
 return TRUE;  
   }
   if($no==3)
   {
      @$array = array('pic3'=>$photo);
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorfamilyPhoto');
 return TRUE;  
   }
   if($no==4)
   {
      @$array = array('pic4'=>$photo);
                         //print_r($array);die;
    $this->db->set($array);
$this->db->where('id', $id);
$this->db->update('DoctorfamilyPhoto');
 return TRUE;  
   }
    
   
}
	 function awardHistoy($awradreg_id)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        $curr_date=date("Y");
		
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		$this->db->where('year(BaseTbl.curr_time)', $curr_date);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	function attendTicket($memberid)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => 'YES',
        
        
);
	    $this->db->set($array);
$this->db->where('memberid', $memberid);
$this->db->update('event_member'); 
  // retrive all record
  return TRUE;
      
    }
	function leftTicket($memberid)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => '',
        
        
);
	    $this->db->set($array);
$this->db->where('memberid', $memberid);
$this->db->update('event_member'); 
  // retrive all record
  return TRUE;
      
    }
	function exhibitionattend($exhibition_reg)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => 'YES',
        
        
);
	    $this->db->set($array);
$this->db->where('exhibition_reg', $exhibition_reg);
$this->db->update('mst_exhibition_booking'); 
  // retrive all record
  return TRUE;
      
    }
	function exhibitionleft($exhibition_reg)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => '',
        
        
);
	    $this->db->set($array);
$this->db->where('exhibition_reg', $exhibition_reg);
$this->db->update(' mst_exhibition_booking'); 
  // retrive all record
  return TRUE;
      
    }
	function pitchattend($pitch_regid)
    { 
//echo $pitch_regid;die;	
	 $array = array(
        'attend' => 'YES',
        
        
);
	    $this->db->set($array);
$this->db->where('pitch_regid', $pitch_regid);
$this->db->update('mst_pitch'); 
  // retrive all record
  return TRUE;
      
    }
	function pitchleft($pitch_regid)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => '',
        
        
);
	    $this->db->set($array);
$this->db->where('pitch_regid', $pitch_regid);
$this->db->update('mst_pitch'); 
  // retrive all record
  return TRUE;
      
    }
    
    
    	function awardattend($awradreg_id)
    { 
//echo $pitch_regid;die;	
	 $array = array(
        'attend' => 'YES',
        
        
);
	    $this->db->set($array);
$this->db->where('awradreg_id', $awradreg_id);
$this->db->update('award_reg'); 
  // retrive all record
  return TRUE;
      
    }
	function awardleft($awradreg_id)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => '',
        
        
);
	    $this->db->set($array);
$this->db->where('awradreg_id', $awradreg_id);
$this->db->update('award_reg'); 
  // retrive all record
  return TRUE;
      
    }
	
	function awardpaidemail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus, BaseTbl.Contact');
       $this->db->from('award_reg as BaseTbl');
       $this->db->where('BaseTbl.paymentstatus','YES');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   function awardunemail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus, BaseTbl.Contact');
       $this->db->from('award_reg as BaseTbl');
       $this->db->where('BaseTbl.paymentstatus','NO');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   
    function awardsingleemail($awradreg_id)
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus,BaseTbl.awradreg_id,BaseTbl.Contact');
       $this->db->from('award_reg as BaseTbl');
       $this->db->where('BaseTbl.awradreg_id', $awradreg_id);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   /*pitch mail sms */
   
   function pitchpaidemail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus, BaseTbl.Phone,BaseTbl.paymentstatus');
       $this->db->from('mst_pitch as BaseTbl');
       $this->db->where('BaseTbl.paymentstatus','YES');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   function pitchunemail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus, BaseTbl.Phone,BaseTbl.paymentstatus');
       $this->db->from('mst_pitch as BaseTbl');
       $this->db->where('BaseTbl.paymentstatus','NO');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   
       function pitchsingleemail($pitch_regid)
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.paymentstatus,BaseTbl.pitch_regid,BaseTbl.Phone');
       $this->db->from('mst_pitch as BaseTbl');
       $this->db->where('BaseTbl.pitch_regid', $pitch_regid);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   
  /* exhibition mail sms */
  function exhibitionpaidemail()
   { 
   
       $this->db->select('BaseTbl.Email,  BaseTbl.Phone,BaseTbl.payment_status');
       $this->db->from('mst_exhibition_booking as BaseTbl');
       $this->db->where('BaseTbl.payment_status','YES');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   function exhibitionunemail()
   { 
   
       $this->db->select('BaseTbl.Email,  BaseTbl.Phone,BaseTbl.payment_status');
       $this->db->from('mst_exhibition_booking as BaseTbl');
       $this->db->where('BaseTbl.payment_status','NO');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }  
	
	function exhibitionsingleemail($exhibition_reg)
   { 
   
       $this->db->select('BaseTbl.Email,  BaseTbl.Phone,BaseTbl.payment_status');
       $this->db->from('mst_exhibition_booking as BaseTbl');
       $this->db->where('BaseTbl.exhibition_reg',$exhibition_reg);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   } 
	 /* event mail sms */
  function eventpaidemail()
   { 
   
        $this->db->select('BaseTbl.email, BaseTbl.mobile,BaseTb2.paymentstatus');
        $this->db->from('event_member as BaseTbl');
		$this->db->join('mst_event_ticket as BaseTb2', 'BaseTbl.eventticketid = BaseTb2.id','left');
		$this->db->where('BaseTb2.paymentstatus','YES');
        $query = $this->db->get();
        $result = $query->result_array(); 
	    return $result;
   }
   function eventunemail()
   { 
   
       $this->db->select('BaseTbl.email, BaseTbl.mobile,BaseTb2.paymentstatus');
       $this->db->from('event_member as BaseTbl');
	   $this->db->join('mst_event_ticket as BaseTb2', 'BaseTbl.eventticketid = BaseTb2.id','left');
	   $this->db->where('BaseTb2.paymentstatus','NO');
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }  
   
       function eventsingleemail($memberid)
   { 
   
       $this->db->select('BaseTbl.email, BaseTbl.mobile');
       $this->db->from('event_member as BaseTbl');
       $this->db->where('BaseTbl.memberid', $memberid);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   /*sonsers sms & email */
   
    function sponsorsmail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.Phone');
       $this->db->from('mst_sponsers as BaseTbl');
      
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   } 
    function sponsorssingleemail($sponserid)
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.Phone');
       $this->db->from('mst_sponsers as BaseTbl');
      $this->db->where('BaseTbl.sponserid', $sponserid);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   } 
   
    /*contact sms & email */
   
    function contactmail()
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.Phone');
       $this->db->from('mst_contact as BaseTbl');
      
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   
    function contactsingleemail($cont_reg)
   { 
   
       $this->db->select('BaseTbl.Email, BaseTbl.Phone');
       $this->db->from('mst_contact as BaseTbl');
      $this->db->where('BaseTbl.cont_reg', $cont_reg);
       $query = $this->db->get();
       $result = $query->result_array(); 
	   return $result;
   }
   function freeListingCount($searchText = '')
    {
        $this->db->select('BaseTbl.MemberID, BaseTbl.Name, BaseTbl.Mobile, BaseTbl.Email, BaseTbl.Address,BaseTbl.CompanyName,BaseTbl.postion,BaseTbl.attend');
        $this->db->from('Free_Registrations as BaseTbl');
        
        if(!empty($searchText)) 
		{
            $likeCriteria = "(BaseTbl.MemberID  LIKE '%".$searchText."%'
                            OR  BaseTbl.name  LIKE '%".$searchText."%'
                            OR  BaseTbl.mobile  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
        $this->db->where('BaseTbl.active', 'YES');
      
        $query = $this->db->get();
        
        return $query->num_rows();
    }
 function freeListing($searchText = '', $page, $segment)
    {
        $this->db->select('BaseTbl.MemberID, BaseTbl.Name, BaseTbl.Mobile, BaseTbl.Email, BaseTbl.Address,BaseTbl.CompanyName,BaseTbl.postion,BaseTbl.attend');
        $this->db->from('Free_Registrations as BaseTbl');
       
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.MemberID  LIKE '%".$searchText."%'
                            OR  BaseTbl.Email  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%'
						)";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result();        
        return $result;
    }
	function freehview($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('Free_Registrations as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.MemberID  LIKE '%".$searchText."%'
                            OR  BaseTbl.Email  LIKE '%".$searchText."%'
                            OR  BaseTbl.Mobile  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
    
	function freeleft($MemberID)
    { 
//echo "yes";die;	
	 $array = array(
        'attend' => 'NO',
        
        
);
	    $this->db->set($array);
$this->db->where('MemberID', $MemberID);
$this->db->update('Free_Registrations'); 
  // retrive all record
  return TRUE;
      
    }
    
	function freeattend($MemberID)
    { 
//echo $pitch_regid;die;	
	 $array = array(
        'attend' => 'YES',
        
        
);
	    $this->db->set($array);
$this->db->where('MemberID', $MemberID);
$this->db->update('Free_Registrations'); 
  // retrive all record
  return TRUE;
      
    }
    
    
     function get_allAbstracts()
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
       $lmno = $this->session->userdata('lm_no');
         $email = $this->session->userdata('email');
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
	      $this->db->where('BaseTbl.TOS_Membership_Number', $lmno); 
		  $this->db->order_by("id", "DESC");
         $query = $this->db->get();
         $user = $query->result();
		 return $user;
      //print_r($user);die;
    }
     function get_allAbstractsby()
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
       $lmno = $this->session->userdata('lm_no');
         $email = $this->session->userdata('email');
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
	      $this->db->where('BaseTbl.mnnumber', $lmno); 
		  $this->db->order_by("id", "DESC");
         $query = $this->db->get();
         $user = $query->result();
		 return $user;
      //print_r($user);die;
    }
     function basic_details()
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        $lmno= $this->session->userdata('lm_no');
	     $this->db->select('*');
         $this->db->from('membership as BaseTbl');
		$this->db->where('BaseTbl.memberid', $lmno);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
    function abstracts_history($printno)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
        $curr_date=date("Y");
		
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		$this->db->where('BaseTbl.printno', $printno);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
     function get_lastAbstracts()
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
	$memberid = $this->session->userdata('lm_no');
        $curr_date=date("Y");
		
	     $this->db->select('*');
        $this->db->from('abstract_submission as BaseTbl');
		$this->db->where('BaseTbl.TOS_Membership_Number', $memberid);
        $this->db->order_by('BaseTbl.id','desc');        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
}
