<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notes extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
	}

	public function index()
	{
		$folder_id = $this->input->get('folder') ? (int) $this->input->get('folder') : null;

		$data = array(
			'meta_title' => 'My Notes | ' . Setting::get('site_name'),
			'folders' => NoteFolder::find('all', array('conditions' => array('user_id = ?', $this->current_user->id))),
			'notes' => Note::for_user($this->current_user->id, $folder_id),
			'active_folder' => $folder_id,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('notes/index', $data);
		$this->load->view('templates/footer');
	}

	public function save()
	{
		if (!$this->input->is_ajax_request()) show_404();

		$id = (int) $this->input->post('id');
		$note = $id ? Note::find('first', array('conditions' => array('id = ? AND user_id = ?', $id, $this->current_user->id))) : new Note();

		if (!$note) { tt_json(array('success' => false), 404); return; }

		$note->user_id = $this->current_user->id;
		$note->folder_id = $this->input->post('folder_id') ?: null;
		$note->title = tt_clean_input($this->input->post('title')) ?: 'Untitled';
		$note->content = tt_clean_input($this->input->post('content'));
		$note->updated_at = date('Y-m-d H:i:s');
		if (!$id) $note->created_at = date('Y-m-d H:i:s');
		$note->save();

		tt_json(array('success' => true, 'id' => $note->id));
	}

	public function delete($id)
	{
		$note = Note::find('first', array('conditions' => array('id = ? AND user_id = ?', (int) $id, $this->current_user->id)));
		if ($note) $note->delete();
		redirect('notes');
	}

	public function create_folder()
	{
		if (!$this->input->is_ajax_request()) show_404();

		$folder = new NoteFolder();
		$folder->user_id = $this->current_user->id;
		$folder->name = tt_clean_input($this->input->post('name'));
		$folder->created_at = date('Y-m-d H:i:s');
		$folder->save();

		tt_json(array('success' => true, 'id' => $folder->id, 'name' => $folder->name));
	}
}
