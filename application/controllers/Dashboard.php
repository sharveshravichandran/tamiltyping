<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
	}

	public function index()
	{
		$data = array(
			'meta_title' => 'Dashboard | ' . Setting::get('site_name'),
			'recent_typing' => TypingHistory::find('all', array('conditions' => array('user_id = ?', $this->current_user->id), 'order' => 'created_at DESC', 'limit' => 5)),
			'recent_translations' => Translation::find('all', array('conditions' => array('user_id = ?', $this->current_user->id), 'order' => 'created_at DESC', 'limit' => 5)),
			'favorites_count' => Favorite::count(array('conditions' => array('user_id = ?', $this->current_user->id))),
			'unread_notifications' => Notification::unread_count($this->current_user->id),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('dashboard/index', $data);
		$this->load->view('templates/footer');
	}

	public function history()
	{
		$data = array(
			'meta_title' => 'Typing History | ' . Setting::get('site_name'),
			'history' => TypingHistory::find('all', array('conditions' => array('user_id = ?', $this->current_user->id), 'order' => 'created_at DESC', 'limit' => 50)),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('dashboard/history', $data);
		$this->load->view('templates/footer');
	}

	public function favorites()
	{
		$data = array(
			'meta_title' => 'Favorites | ' . Setting::get('site_name'),
			'favorites' => Favorite::find('all', array('conditions' => array('user_id = ?', $this->current_user->id), 'order' => 'created_at DESC')),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('dashboard/favorites', $data);
		$this->load->view('templates/footer');
	}
}
