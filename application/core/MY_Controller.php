<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller - shared session/auth helpers for all front-end controllers.
 */
class MY_Controller extends CI_Controller
{
	// Public (not protected) so views can read it via CI_Loader's magic
	// __get() -> get_instance()->current_user proxy — a protected property
	// would throw when accessed from the Loader's scope.
	public $current_user = null;

	public function __construct()
	{
		parent::__construct();
		$this->_load_current_user();
	}

	private function _load_current_user()
	{
		$user_id = $this->session->userdata('user_id');
		if ($user_id) 
		{
			try 
			{
				$this->current_user = User::find($user_id);
			} 
			catch (\ActiveRecord\RecordNotFound $e) 
			{
				$this->session->unset_userdata('user_id');
				$this->current_user = null;
			}
		}
	}

	protected function require_login()
	{
		if (!$this->current_user) {
			$this->session->set_flashdata('error', 'Please log in to continue.');
			redirect('login');
		}
	}

	protected function guest_session_id()
	{
		if (!$this->session->userdata('guest_sid')) {
			$this->session->set_userdata('guest_sid', bin2hex(random_bytes(16)));
		}
		return $this->session->userdata('guest_sid');
	}
}

/**
 * Admin controller - every application/controllers/admin/* controller extends this.
 */
class MY_Admin_Controller extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		if (!$this->current_user || !$this->current_user->is_admin()) {
			show_error('You do not have permission to access this page.', 403, 'Forbidden');
		}
	}
}
