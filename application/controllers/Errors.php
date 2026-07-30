<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Errors extends MY_Controller
{
	public function page_missing()
	{
		$this->output->set_status_header(404);
		$data = array('meta_title' => 'Page Not Found | ' . Setting::get('site_name'));
		$this->load->view('templates/header', $data);
		$this->load->view('errors/404', $data);
		$this->load->view('templates/footer');
	}
}
