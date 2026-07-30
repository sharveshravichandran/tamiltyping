<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Admin_Controller
{
	public function index()
	{
		$page = max(1, (int) $this->input->get('page'));
		$per_page = 25;

		$data = array(
			'meta_title' => 'Manage Users',
			'users' => User::find('all', array('order' => 'created_at DESC', 'limit' => $per_page, 'offset' => ($page - 1) * $per_page)),
			'total' => User::count(),
			'page' => $page,
			'per_page' => $per_page,
		);

		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/users_index', $data);
		$this->load->view('admin/templates/footer');
	}

	public function update_status($id)
	{
		$user = User::find((int) $id);
		if ($user) {
			$user->status = $this->input->post('status');
			$user->save();
		}
		redirect('admin/users');
	}

	public function update_role($id)
	{
		$user = User::find((int) $id);
		if ($user) {
			$user->role = $this->input->post('role');
			$user->save();
		}
		redirect('admin/users');
	}
}
