<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Admin_Controller
{
	public function index()
	{
		$data = array(
			'meta_title' => 'Admin Dashboard',
			'total_users' => User::count(),
			'total_words' => Dictionary::count(),
			'total_blog_posts' => BlogPost::count(),
			'total_typing_sessions' => TypingHistory::count(),
			'total_translations' => Translation::count(),
			'recent_feedback' => Feedback::find('all', array('order' => 'created_at DESC', 'limit' => 5)),
		);

		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/dashboard', $data);
		$this->load->view('admin/templates/footer');
	}
}
