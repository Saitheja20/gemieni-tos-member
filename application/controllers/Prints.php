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
class Prints extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_model');
        $this->isLoggedIn();   
    }
    
   
    function eventticket()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('event_member');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'event-details.csv');
        }
    }
	function exhibition()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('mst_exhibition_booking');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'exhibition_booking.csv');
        }
    }
	
	function pitch()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('mst_pitch');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'mst_pitch.csv');
        }
    }
	function thisyearabstracts()
    {
       $this->load->database();
		 $curr_date=date("Y");
		
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`,`Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` WHERE year(curr_time)='$curr_date' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'ThisYear_abstract_submission.csv');
    }
	function thisyearabstracts_old()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 $curr_date=date("Y");
		
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`,`Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` WHERE year(curr_time)='$curr_date' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'ThisYear_abstract_submission.csv');
        }
    }
    function downloadtodayabstracts()
    {
         $this->load->database();
		 $curr_date=date("m/d/y");
	//echo	$r="SELECT * FROM `abstract_submission` WHERE curr_date='$curr_date' ORDER BY id DESC";die;
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`, `Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` WHERE curr_date='$curr_date' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'Today_abstract_submission.csv');
    }
	function downloadtodayabstracts_old()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 $curr_date=date("m/d/y");
	//echo	$r="SELECT * FROM `abstract_submission` WHERE curr_date='$curr_date' ORDER BY id DESC";die;
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`, `Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` WHERE curr_date='$curr_date' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'Today_abstract_submission.csv');
        }
    }
	function downloadlastyearabstracts()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 $curr_date=date("Y")-1;
		
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`,`Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` WHERE year(curr_time)='$curr_date' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'Lastyear_abstract_submission.csv');
        }
    }
	function downloadallabstracts()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		
         $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`,`Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'All_abstract_submission.csv');
        }
    }
    
    // saitheja's daily abstract reports download code
    function downloaddailyabstracts()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		$query = $this->db->query("
                    SELECT 
                email_officer as AbstractSentBy,
                mnnumber as MembershipNumber,
                postgraduate as IfPostGraduate,
                dob as DateOfBirth,
                age,
                abstractfor,
                Chief_Author,
                cheif_membertype,
                TOS_Membership_Number as CheifAuthorMembershipNumber,
                address,
                phone,
                email,
                co_authors_name,
                membership_number,
                co_authors_name1,
                membership_number1,
                co_authors_name2,
                membership_number2,
                co_authors_name3,
                membership_number3,
                co_authors_name4,
                membership_number4,
                co_authors_name5,
                membership_number5,
                abstracttitle as AbstractTitle,
                description as AbstractDescription,
                curr_time as DateofAbstractionSent,
                pgCollegeName,
                pgyear,
                sessionlink,
                councilno
            FROM abstract_submission
            WHERE DATE(curr_time) = CURDATE()
            ORDER BY id DESC
                        ");
        //  $query = $this->db->query("SELECT email_officer as AbstractSentBy,mnnumber as MembershipNumber,postgraduate as IfPostGraduate,dob as DateOfBirth,`age`,`abstractfor`,`Chief_Author`, `cheif_membertype`, TOS_Membership_Number as CheifAuthorMembershipNumber, `address`, `phone`, `email`,`co_authors_name`, `membership_number`, `co_authors_name1`, `membership_number1`, `co_authors_name2`, `membership_number2`, `co_authors_name3`, `membership_number3`, `co_authors_name4`, `membership_number4`, `co_authors_name5`, `membership_number5`,abstracttitle as AbstractTitle,description as AbstractDescription, curr_time DateofAbstractionSent FROM `abstract_submission` ORDER BY id DESC");
       
         $this->load->helper('csv');
         $filename = 'abstract_submissions_' . date('Y-m-d') . '.csv';
            query_to_csv($query, TRUE, $filename);
        //  query_to_csv($query, TRUE, 'All_abstract_submission.csv');
        }
    }
	function download_conference_info()
    {
       $conference = $this->load->database('conference', TRUE);
         $category = array(1=>'Member of TOS','NON Member of TOS','Post Graduates','TOS Member Above 70 Years');
          if($this->uri->segment(2)==true){
            $category_type=$category[$this->uri->segment(2)];
            $where="where Category='".$category_type."'";
            $title=str_replace(' ','_',$category_type).'_Mem_list';
            }
          else{            
               $where='';
               $title='All_Conference_Mem_List';
            }
          //  echo $title;die;    
        // $query = $conference->query("SELECT * FROM `registrations` ".$where."  order by id asc");
       $query = $conference->query("SELECT * FROM `registrations` where payment_status='YES' AND Category<>'TOS Member Above 70 Years' and Category<>'National Faculty'");
      $this->load->helper('csv');
         query_to_csv($query, TRUE, $title.'.csv');
        }
    function download_conference_info_new()
    {
       $conference = $this->load->database('conference', TRUE);
         //$category = array(1=>'Member of TOS','NON Member of TOS','Post Graduates','Post Graduates','TOS Member Above 70 Years');
         $category = array(1=>'Member of TOS','National Faculty','NON Member of TOS','Post Graduates','TOS Member Above 70 Years','Trade Delegate');
          if($this->uri->segment(2)==true){
            $category_type=$category[$this->uri->segment(2)];
            $where="where Category='".$category_type."'";
           // echo $category_type;die;
            $title=str_replace(' ','_',$category_type).'_Mem_list';
             $query = $conference->query("SELECT * FROM `registrations` $where and payment_status='YES'");
            }
          else{            
               $where='';
               $title='All_Conference_Mem_List';
                $query = $conference->query("SELECT * FROM `registrations` where payment_status='YES'");
            }
          //  echo $title;die;    
        // $query = $conference->query("SELECT * FROM `registrations` ".$where."  order by id asc");
      
      $this->load->helper('csv');
         query_to_csv($query, TRUE, $title.'.csv');
        }
     function download_conference_info_old()
    {
       // echo "ehte";die;
       $conference = $this->load->database('conference', TRUE);
         $category = array(1=>'Member of TOS','NON Member of TOS','Post Graduates','TOS Member Above 70 Years');
          if($this->uri->segment(2)==true){
            $category_type=$category[$this->uri->segment(2)];
            $where="where Category='".$category_type."'";
            $title=str_replace(' ','_',$category_type).'_Mem_list';
            }
          else{            
               $where='';
               $title='All_Conference_Mem_List';
            }
          //  echo $title;die;    
         $query = $conference->query("SELECT * FROM `registrations` where payment_status='YES' AND Category<>'TOS Member Above 70 Years' and Category<>'National Faculty'");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, $title.'.csv');
        }

	function downloadallmembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		
         $query = $this->db->query("SELECT * FROM `membership` ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'All_membership.csv');
        }
    }
    function downloadallmembers_new()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		
         $query = $this->db->query("SELECT * FROM `membership` where payment_status in ('OFFLINE','YES') and membership='Applied for Life Member'");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'All_membership.csv');
        }
    }
	function downloadpgmembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		
         $query = $this->db->query("SELECT * FROM `membership` where membership='Applied for Life Member' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'PG_Completed_membership.csv');
        }
		function downloadnowpgmembers()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
		 
		
         $query = $this->db->query("SELECT * FROM `membership` where membership='Member in Waiting' ORDER BY id DESC");
       
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'PG_Now_membership.csv');
        }	
		
    }
	function sponsors()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('mst_sponsers');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'mst_sponsers.csv');
        }
    }
	
	function contact()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('mst_contact');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'mst_contact.csv');
        }
    }
	function freeregi()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
         $this->load->database();
         $query = $this->db->get('Free_Registrations');
         $this->load->helper('csv');
         query_to_csv($query, TRUE, 'Free_Registrations.csv');
        }
    }
    
  
}
}

?>