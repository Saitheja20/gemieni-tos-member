<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : User (UserController)
 * User Class to control all user related operations.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Sponsors extends BaseController
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sponsors_model');
        $this->isLoggedIn();   
    }
    
	
	
	
	/**
     * This function is used to load the 
     */
    function sponsorsview()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->Sponsors_model->sponsorsview($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'CodeInsect : sponsors view';
            
            $this->loadViews("sponsors_view", $this->global, $data, NULL);
        }
    }
    
   
	
	
	
	/**
     * This function used to show pitch Histoy
     * @param number $userId : This is user id
     */
    function sponsorsHistoy($sponserid = NULL)
    {
		//print_r($exhibition_reg);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->Sponsors_model->sponsorsHistoy($sponserid);
            
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'CodeInsect : User sponsors Histoy';
            
            $this->loadViews("sponsors_history", $this->global, $data, NULL);
        }        
    }
	
	
	/**
     * This function is used to load the 
     */
    function contactview()
    {
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {        
            $searchText = $this->security->xss_clean($this->input->post('searchText'));
            $data['searchText'] = $searchText;
            
                     
            $data['userRecords'] = $this->Sponsors_model->contactview($searchText);
            //echo "<pre>";print_r($data);die;
            $this->global['pageTitle'] = 'CodeInsect : contact view';
            
            $this->loadViews("contact_view", $this->global, $data, NULL);
        }
    }
    
   
	
	
	
	/**
     * This function used to show pitch Histoy
     * @param number $userId : This is user id
     */
    function contactHistoy($cont_reg = NULL)
    {
		//print_r($exhibition_reg);die;
        if($this->isAdmin() == TRUE)
        {
            $this->loadThis();
        }
        else
        {
           
           
           
            $data['userRecords'] = $this->Sponsors_model->contactHistoy($cont_reg);
            
		   //echo "<pre>";
		   // print_r($data);die;
            $this->global['pageTitle'] = 'CodeInsect : User contact Histoy';
            
            $this->loadViews("contact_history", $this->global, $data, NULL);
        }        
    }
}

?>