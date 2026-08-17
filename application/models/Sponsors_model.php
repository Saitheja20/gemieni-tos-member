<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Sponsors_model extends CI_Model
{
    /**
     * This function is used to get the user listing count
     * @param string $searchText : This is optional search text
     * @return number $count : This is row count
     */
    function sponsorsview($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('mst_sponsers as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.sponserid = '".$searchText."'
                            OR  BaseTbl.Email  LIKE '%".$searchText."%'
						    OR  BaseTbl.Phone  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
	
	 function sponsorsHistoy($sponserid)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('*');
         $this->db->from('mst_sponsers as BaseTbl');
		 $this->db->where('BaseTbl.sponserid', $sponserid);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
	
	
	
	 function contactview($searchText = '')
    {
        $this->db->select('*');
        $this->db->from('mst_contact as BaseTbl');
		 
         if(!empty($searchText)) {
            $likeCriteria = "(BaseTbl.cont_reg = '".$searchText."'
                            OR  BaseTbl.Email  LIKE '%".$searchText."%'
						    OR  BaseTbl.Phone  LIKE '%".$searchText."%')";
            $this->db->where($likeCriteria);
        }
       // $this->db->limit($page, $segment);
        $query = $this->db->get();
        
        $result = $query->result(); 
//		print_r($result);die;     
        return $result;
    }
	
	 function contactHistoy($cont_reg)
    {   
	// print_r($exhibition_reg);die;
	//$q="SELECT * FROM event_member where memberid=$memberid ";
	//print_r($q);die;
         $this->db->select('*');
         $this->db->from('mst_contact as BaseTbl');
		 $this->db->where('BaseTbl.cont_reg', $cont_reg);        
         $query = $this->db->get();
         $user = $query->row_array();
		 return $user;
      //print_r($user);die;
    }
	
}
