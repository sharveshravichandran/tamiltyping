<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}

	public function login()
	{
		if ($this->current_user) redirect('dashboard');

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run()) {
				$user = User::find('first', array('conditions' => array('email = ?', $this->input->post('email'))));

				if ($user && $user->verify_password($this->input->post('password'))) {
					if ($user->status !== 'active') {
						$this->session->set_flashdata('error', 'This account is not active.');
					} else {
						$this->session->set_userdata('user_id', $user->id);
						$user->last_login_at = date('Y-m-d H:i:s');
						$user->last_login_ip = $this->input->ip_address();
						$user->save();
						redirect('dashboard');
						return;
					}
				} else {
					$this->session->set_flashdata('error', 'Invalid email or password.');
				}
			}
		}

		$data = array('meta_title' => 'Login | ' . Setting::get('site_name'));
		$this->load->view('templates/header', $data);
		$this->load->view('auth/login', $data);
		$this->load->view('templates/footer');
	}

	public function register()
	{
		if ($this->current_user) redirect('dashboard');

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('name', 'Name', 'required|min_length[2]|max_length[150]');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');

			if ($this->form_validation->run()) {
				$exists = User::find('first', array('conditions' => array('email = ?', $this->input->post('email'))));
				if ($exists) {
					$this->session->set_flashdata('error', 'An account with this email already exists.');
				} else {
					$user = new User();
					$user->name = tt_clean_input($this->input->post('name'));
					$user->email = strtolower(tt_clean_input($this->input->post('email')));
					$user->set_password($this->input->post('password'));
					$user->role = 'user';
					$user->status = 'active';
					$user->created_at = date('Y-m-d H:i:s');

					if ($user->save()) {
						$this->session->set_userdata('user_id', $user->id);
						redirect('dashboard');
						return;
					}
					$this->session->set_flashdata('error', 'Could not create account. Please try again.');
				}
			}
		}

		$data = array('meta_title' => 'Create Account | ' . Setting::get('site_name'));
		$this->load->view('templates/header', $data);
		$this->load->view('auth/register', $data);
		$this->load->view('templates/footer');
	}

	public function logout()
	{
		$this->session->unset_userdata('user_id');
		$this->session->sess_destroy();
		redirect('/');
	}

	/**
	 * Google OAuth requires a Google Cloud project + client ID/secret that
	 * only you can create. This wires the redirect and callback endpoints;
	 * drop your credentials into application/config/google_oauth.php and
	 * implement the exchange in application/libraries/Google_oauth.php
	 * (the standard google/apiclient package works well under CI3).
	 */
	public function google_login()
	{
		$this->load->library('Google_oauth');
		redirect($this->google_oauth->get_auth_url());
	}

	public function google_callback()
	{
		$this->load->library('Google_oauth');
		$profile = $this->google_oauth->handle_callback($this->input->get('code'));

		if (!$profile) {
			$this->session->set_flashdata('error', 'Google sign-in failed.');
			redirect('login');
			return;
		}

		$user = User::find('first', array('conditions' => array('google_id = ? OR email = ?', $profile['id'], $profile['email'])));

		if (!$user) {
			$user = new User();
			$user->name = $profile['name'];
			$user->email = $profile['email'];
			$user->google_id = $profile['id'];
			$user->avatar = $profile['picture'] ?? null;
			$user->role = 'user';
			$user->status = 'active';
			$user->email_verified_at = date('Y-m-d H:i:s');
			$user->created_at = date('Y-m-d H:i:s');
			$user->save();
		} elseif (!$user->google_id) {
			$user->google_id = $profile['id'];
			$user->save();
		}

		$this->session->set_userdata('user_id', $user->id);
		redirect('dashboard');
	}
}
