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
$route['default_controller'] = 'Login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['default_controller'] = 'Login';
$route['404_override'] = 'Master/erorr_page';
$route['translate_uri_dashes'] = FALSE;

// PEMBAYARAN
$route['0V6bNg0f8CS9uzm'] = 'Logistik/bayar_inv_beli';
$route['W9hAMMa5JEx3ekj'] = 'Logistik/bayar_inv_bahan';
$route['JKgb0KAj57KIXwk'] = 'Logistik/bayar_inv';

// REKAP KEU
$route['Kge5pB65nbf7iHq'] = 'Keu/List_minso';
$route['BtpjPCkrgE8Uhzl'] = 'Keu/Pnbp';
$route['z6QPdLBuaVr793p'] = 'Keu/Beli_bb';
$route['jGN0frs3iYpaTXI'] = 'Keu/Penggunaan_bb';
$route['ttz4VvfvMLA3gFl'] = 'Keu/Bayar';
$route['g4EHXNVTM7kPr90'] = 'Keu/Jurum';

// MA
$route['CqZutJHeqlGnDBc']   = 'Master/Pegawai';
$route['qNufEbBtB323GeC']   = 'Master/List_terdakwa';
$route['Yir1Zm50uNRwhkY']   = 'Rekapan/Jurum';
$route['K2NSKk3jfgoAlPZ']   = 'Master/Checklist';
$route['ZKAgkEbMHrNHerG']   = 'Tutorial/List';
$route['Vc8ZonOJpaFlV3PB']  = 'Bookmark/List';
$route['ukGfQtmXfMQejYK']   = 'Jobdesk/List';
$route['Nkhx8TAKa3cQYPk2']  = 'Belajar/List';
$route['L5oBEbhkGZOH2tbL']  = 'Lain/Perkara_bht';
$route['fDy3CxliLV4PDJT4']  = 'Lain/Label_box';
$route['tDITOEx5VmvCmceV']  = 'Sop_hukum/List';
$route['rwEIAF58djQToWK1']  = 'Sop_pidana/List';
$route['qBcu5okGUu96BbYn']  = 'Sop_perdata/List';
$route['z0NGugRQurve3lrh']  = 'Buku_ii/List';
// $route['K2NSKk3jfgoAlPZ'] = 'Master/Checklist';

