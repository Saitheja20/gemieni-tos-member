<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = "login";
$route['404_override'] = 'error';
$route['Login2'] = "login/Login2";
/*********** whats app msgs *******************/
$route['tsosAbstractOpen'] = 'user/tsosAbstractOpen';
$route['EventregistrationConfirmed'] = 'user/EventregistrationConfirmed_whatsmsg';
/*********** USER DEFINED ROUTES *******************/
$route['download_Conf_info'] = "prints/download_conference_info_new";
$route['download_Conf_info/(:any)'] = "prints/download_conference_info_new/$1";
$route['loginMe'] = 'login/loginMe';
$route['dashboard'] = 'user';
$route['logout'] = 'user/logout';
$route['Atompaymentsearch'] = 'user/Atompaymentsearchpage';

$route['Atompaymentsearchdetails'] = 'user/Atompaymentsearchdetails';

$route['Atompaymentsearch2'] = 'user/Atompaymentsearchpage2';
// ato, payment search fpor membership transaction status

$route['AtomMembershipPaymentsearch'] = 'user/AtomMembershipPaymentSearchPage';
// $route['AtomMembershiPaymentsearchdetails'] = 'user/AtomMembershipPaymentSearchDetails';
$route['AtomMembershipPaymentsearchdetails'] = 'user/AtomMembershipPaymentSearchDetails';


$route['exhibitionview'] = 'user/exhibitionview';
$route['thisyearabstractreg'] = 'user/thisyearabstractreg';
$route['thisyearabstractreg/(:any)'] = "user/thisyearabstractreg/$1";
$route['pitchleft'] = "user/pitchleft";
$route['pitchleft/(:any)'] = "user/pitchleft/$1";
$route['pitchattend'] = "user/pitchattend";
$route['pitchattend/(:any)'] = "user/pitchattend/$1";
$route['awardhview'] = 'user/awardhview';
$route['allabstracts'] = 'user/allabstracts';
$route['allabstracts/(:any)'] = 'user/allabstracts/$1';
$route['allabstractsRegistered'] = 'user/allabstractsRegistered';
$route['allabstractsRegistered/(:any)'] = 'user/allabstractsRegistered/$1';
$route['lastyearabstractreg'] = 'user/lastyearabstractreg';
$route['lastyearabstractreg/(:any)'] = "user/lastyearabstractreg/$1";
$route['todayabstractreg'] = 'user/todayabstractreg';
$route['todayabstractreg/(:any)'] = "user/todayabstractreg/$1";

$route['allmembers'] = 'user/allmembers';
$route['allmembers/(:any)'] = 'user/allmembers/$1';
$route['downloadallmembers'] = "Prints/downloadallmembers_new";

$route['PGcompletemembers'] = 'user/PGcompletemembers';
$route['PGcompletemembers/(:any)'] = 'user/PGcompletemembers/$1';
$route['downloadpgcompletemembers'] = "Prints/downloadpgmembers";
$route['annual_conf_mem_info/(:any)']='user/annual_conf_mem_info/$1';
$route['PGnowmembers'] = 'user/PGnowmembers';
$route['PGnowmembers/(:any)'] = 'user/PGnowmembers/$1';
$route['downloadpgmembers'] = "Prints/downloadnowpgmembers";
$route['SendEmailToAdmin'] = "user/SendEmailToAdmin";
$route['SendEmailToAdmin1'] = "user/SendEmailToAdmin1";
$route['knowmobile'] = "login/knowmobile";

$route['forabstractemail/(:any)'] = "user/forabstractemail/$1";
$route['abstractemail/(:any)'] = "user/abstractemail/$1";
$route['memberemail/(:any)'] = "user/memberemail/$1";
$route['memberhistory/(:any)'] = "user/memberhistory/$1";
$route['memberhistory/(:any)/(:any)'] = "user/memberhistory/$1/$2";
$route['abstracthistory/(:any)'] = "user/abstracthistory/$1";
$route['abstracthistory/(:any)/(:any)'] = "user/abstracthistory/$1/$2";

$route['QuizSubmissions'] = "user/QuizSubmissions";


$route['ticketattend'] = "user/ticketattend";
$route['ticketattend/(:any)'] = "user/ticketattend/$1";
$route['ticketleft'] = "user/ticketleft";
$route['ticketleft/(:any)'] = "user/ticketleft/$1";
$route['event-emailpaid'] = "user/eventpaidemail";
$route['event-emailunpaid'] = "user/eventunemail";
$route['event-singleemail/(:any)'] = "user/eventsingleemail/$1";
$route['navigate/(:any)'] = "user/navigate/$1";
$route['testabstract'] = "user/testabstract";
$route['testsubmitAbstract'] = "user/testsubmitAbstract";

$route['exhibitionleft'] = "user/exhibitionleft";
$route['exhibitionleft/(:any)'] = "user/exhibitionleft/$1";
$route['exhibitionattend'] = "user/exhibitionattend";
$route['exhibitionattend/(:any)'] = "user/exhibitionattend/$1";
$route['addNew'] = "user/addNew";

$route['addNewUser'] = "user/addNewUser";
$route['editOld'] = "user/editOld";
$route['editOld/(:any)'] = "user/editOld/$1";
$route['editUser'] = "user/editUser";
$route['deleteUser'] = "user/deleteUser";
$route['loadChangePass'] = "user/loadChangePass";
$route['changePassword'] = "user/changePassword";
$route['pageNotFound'] = "user/pageNotFound";
$route['checkEmailExists'] = "user/checkEmailExists";
$route['login-history'] = "user/loginHistoy";
$route['login-history'] = "Prints/eventticket";
$route['login-history/(:any)'] = "user/loginHistoy/$1";
$route['login-history/(:any)/(:any)'] = "user/loginHistoy/$1/$2";

$route['exhibition-history'] = "Prints/exhibition";
$route['exhibition-history/(:any)'] = "user/exhibitionHistoy/$1";
$route['exhibition-history/(:any)/(:any)'] = "user/exhibitionHistoy/$1/$2";
$route['exhibition-emailpaid'] = "user/exhibitionpaidemail";
$route['exhibition-emailunpaid'] = "user/exhibitionunemail";
$route['exhibition-singleemail/(:any)'] = "user/exhibitionsingleemail/$1";


$route['pitch-history'] = "Prints/pitch";
$route['pitch-history/(:any)'] = "user/pitchHistoy/$1";
$route['pitch-history/(:any)/(:any)'] = "user/pitchHistoy/$1/$2";
$route['pitch-emailpaid'] = "user/pitchpaidemail";
$route['pitch-emailunpaid'] = "user/pitchunemail";
$route['pitch-singleemail/(:any)'] = "user/pitchsingleemail/$1";

$route['awardleft'] = "user/awardleft";
$route['awardleft/(:any)'] = "user/awardleft/$1";
$route['awardattend'] = "user/awardattend";
$route['awardattend/(:any)'] = "user/awardattend/$1";
$route['downloadthisyear'] = "Prints/thisyearabstracts";
$route['downloadtodayabstracts'] = "Prints/downloadtodayabstracts";
$route['downloadlastyear'] = "Prints/downloadlastyearabstracts";
$route['downloadallabstracts'] = "Prints/downloadallabstracts";

$route['downloaddailyabstracts'] = "Prints/downloaddailyabstracts";


$route['award-emailpaid'] = "user/awardpaidemail";
$route['award-emailunpaid'] = "user/awardunemail";
$route['award-singleemail/(:any)'] = "user/awardsingleemail/$1";

$route['forgotPassword'] = "login/forgotPassword";
$route['resetPasswordUser'] = "login/resetPasswordUser";
$route['resetPasswordConfirmUser'] = "login/resetPasswordConfirmUser";
$route['resetPasswordConfirmUser/(:any)'] = "login/resetPasswordConfirmUser/$1";
$route['resetPasswordConfirmUser/(:any)/(:any)'] = "login/resetPasswordConfirmUser/$1/$2";
$route['createPasswordUser'] = "login/createPasswordUser";

$route['sponsors-semail'] = "User/sponsorsmail";
$route['sponsors'] = "Sponsors/sponsorsview";
$route['sponsors_history/(:any)'] = "Sponsors/sponsorsHistoy/$1";
$route['sponsors_history/(:any)/(:any)'] = "Sponsors/sponsorsHistoy/$1/$2";
$route['sponsors_history'] = "Prints/sponsors";
$route['sponsers-singleemail/(:any)'] = "user/sponsorssingleemail/$1";

$route['contact-semail'] = "User/contactmail";
$route['contact_view'] = "Sponsors/contactview";
$route['contact_history/(:any)'] = "Sponsors/contactHistoy/$1";
$route['contact_history/(:any)/(:any)'] = "Sponsors/contactHistoy/$1/$2";
$route['contact_history'] = "Prints/contact";
$route['contact-singleemail/(:any)'] = "user/contactsingleemail/$1";

$route['FreeRegistrations'] = "user/FreeRegistrations";
$route['FreeView'] = "user/FreeView";
$route['free-history'] = "Prints/freeregi";
$route['freeleft'] = "user/freeleft";
$route['freeleft/(:any)'] = "user/freeleft/$1";
$route['freeattend'] = "user/freeattend";
$route['freeattend/(:any)'] = "user/freeattend/$1";
$route['AddProfile/(:any)'] = "user/AddProfile/$1";
$route['AddProfile'] = "user/AddProfile";
$route['Profile/(:any)'] = "user/Profile/$1";
$route['Profile'] = "user/Profile/$1";
$route['addDoctorProfile'] = "user/addDoctorProfile";
$route['ViewProfile'] = "user/ViewProfile";
$route['ViewDoctorProfile/(:any)'] = "user/ViewDoctorProfile/$1";
$route['Doctorprofileupdate/(:any)'] = "user/Doctorprofileupdate/$1";
$route['editfamilydeatils/(:any)'] = "user/editfamilydetails/$1";
$route['deletefamilydetails/(:any)'] = "user/deletefamilydeatils/$1";
$route['Addnewfamilydetails/(:any)'] = "user/Addnewfamilydetails/$1";
$route['editHobbies/(:any)'] = "user/editHobbies/$1";
$route['editdoctorprofession/(:any)'] = "user/editdoctorprofession/$1";
$route['deleteprofessiondetails/(:any)'] = "user/deleteprofessiondetails/$1";
$route['Addnewprofessiondetails/(:any)'] = "user/Addnewprofessiondetails/$1";
$route['editdoctorpublication/(:any)'] = "user/editdoctorpublication/$1";
$route['deletepublicationdetails/(:any)'] = "user/deletepublicationdetails/$1";
$route['newdoctorpublication/(:any)'] = "user/newdoctorpublication/$1";
$route['newdoctoraward/(:any)'] = "user/newdoctoraward/$1";
$route['deleteawarddetails/(:any)'] = "user/deleteawarddetails/$1";
$route['editdoctorawards/(:any)'] = "user/editdoctorawards/$1";
$route['EditFamilypic1/(:any)/(:any)'] = "user/EditFamilyPhoto/$1/$2";
$route['offlinemembership'] = "user/offlinemembership";
$route['saveofflinemembership'] = "user/saveofflinemembership";
$route['sendEmailtomembers'] = "user/sendEmailtomembers";
$route['sendEmailToAll'] = "user/sendEmailToAll";
$route['submitAbstract2025'] = "user/submitAbstract_test";
$route['submitAbstract2026'] = "user/submitAbstract_test";
$route['submitAbstract2022'] = "user/submitAbstract_test";
$route['submitAbstract'] = "user/submitAbstract";
$route['opensubmitAbstract'] = "user/Abstractsubmission";
$route['Quiz'] = "user/Quiz";
$route['SubmitQuizParticipants'] = "user/SubmitQuizParticipants";
//this below routes are actual routes for submiting abstract which usefull for 2027 abstract submissions

// $route['opensubmitAbstract2026T'] = "user/Abstractsubmission2026";
// $route['opensubmitAbstract2025'] = "user/Abstractsubmission2026";
// $route['opensubmitAbstract2026'] = "user/Abstractsubmission2026";


//the below are for stop accepting abstracts from 2026 conference
$route['opensubmitAbstract2026T'] = "user/ClosedAbstractsubmission2026";
$route['opensubmitAbstract2025'] = "user/ClosedAbstractsubmission2026";
$route['opensubmitAbstract2026'] = "user/ClosedAbstractsubmission2026";



// sai changes for giving testes for Rishi Sir changed Testing tolink ro Abstract 2025 
// $route['opensubmitAbstract2025'] = "user/Abstractsubmissiontest";



// below route is for pausing the abstraction accepting in 2k26
$route['closedsubmitAbstract2026'] = "user/ClosedAbstractsubmission2026";
//$route['opensubmitAbstract2024'] = "user/Abstractsubmissiontest";
//$route['opensubmitAbstract2022'] = "user/Abstractsubmissiontest";
$route['Abstractsubmissionview'] = "user/Abstractsubmissionview";
$route['abstracts_history/(:any)'] = "user/abstracts_history/$1";
$route['Abstrct_print'] = "user/Abstrct_print";
$route['Abstrct_print_2022'] = "user/Abstrct_print_test";
$route['Abstrct_print_2026'] = "user/Abstrct_print_test";
$route['Passwordchange'] = "user/Passwordchange";

$route['becomeLifeMember'] = "user/becomeLifeMember";
$route['viewWaitingList'] = "user/viewWaitingList";
$route['uploadpgcertificate'] = "user/uploadpgcertificate";
$route['approveAsLifeMember/(:any)/(:any)'] = "user/approveAsLifeMember/$1/$2";
$route['wetlab'] = "user/wetlab";


$route['AdminPasswordchange'] = "user/AdminPasswordchange";
$route['ChangePassword'] = "user/ChangePasswords";
$route['AdminChangePassword'] = "user/AdminChangePassword";

$route['conference_category1'] = "user/conference_category1";
$route['conf_category'] = "user/conference_category";
$route['conf_category/(:any)'] = "user/conference_category/$1";
$route['confdashboard'] = 'user/Conference_Count';
$route['PaidList'] = 'user/PaidList';
$route['PaidList_info/(:any)']='user/PaidList_info/$1';
$route['downloadPaidList_info'] = "prints/download_conference_info2";
$route['downloadPaidList_info/(:any)']='prints/download_conference_info2/$1';
/* End of file routes.php */
/* Location: ./application/config/routes.php */