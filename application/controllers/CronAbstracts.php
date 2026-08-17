<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CronAbstracts extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('csv');
        $this->load->library('email');
        $this->config->load('email2'); // load your email2.php config
    }

    public function sendDailyAbstracts()
    {
        // Query today's abstracts
        $query = $this->db->query("
            SELECT *
            FROM abstract_submission
            WHERE DATE(curr_time) = CURDATE()
            ORDER BY id DESC
        ");

        // Setup email
        $this->email->from('info@tsos.co.in', 'TSoS Abstracts');
        $this->email->to('kas242024d@gmail.com'); // replace with actual email
        $this->email->cc('kas202111d@gmail.com, kakatiyaupdates@gmail.com'); 
        $this->email->subject('Daily Abstracts - ' . date('Y-m-d'));

        if($query->num_rows() > 0) {
            // If abstracts exist, create CSV
            $filename = 'abstract_submission_' . date('Y-m-d') . '.csv';
            query_to_csv($query, TRUE, $filename);

            $this->email->message('Dear Doctor Greetings! Please find attached today\'s abstracts CSV.');
            $this->email->attach($filename);

            if($this->email->send()){
                log_message('info', 'Daily abstracts email sent with CSV: ' . $filename);
            } else {
                log_message('error', 'Failed to send daily abstracts email.');
            }

            // Clean up CSV file after sending
            if(file_exists($filename)){
                unlink($filename);
            }

        } else {
            // If no abstracts today
            $this->email->message('No abstracts were submitted today.');
            
            if($this->email->send()){
                log_message('info', 'Daily abstracts email sent: No abstracts today.');
            } else {
                log_message('error', 'Failed to send daily abstracts email (no abstracts).');
            }
        }
    }
}