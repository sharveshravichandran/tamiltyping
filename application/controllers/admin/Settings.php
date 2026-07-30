<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Admin_Controller
{
	public function index()
	{
		if ($this->input->method() === 'post') {
			foreach ($this->input->post() as $key => $value) {
				if ($key === $this->security->get_csrf_token_name()) continue;
				Setting::set($key, tt_clean_input($value));
			}
			$this->session->set_flashdata('success', 'Settings saved.');
			redirect('admin/settings');
			return;
		}

		$data = array(
			'meta_title' => 'Site Settings',
			'settings' => array(
				'site_name' => Setting::get('site_name'),
				'site_tagline' => Setting::get('site_tagline'),
				'default_meta_description' => Setting::get('default_meta_description'),
				'translation_provider' => Setting::get('translation_provider'),
				'translation_api_key' => Setting::get('translation_api_key'),
			),
		);

		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/settings', $data);
		$this->load->view('admin/templates/footer');
	}
}
