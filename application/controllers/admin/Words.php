<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin dictionary word CRUD.
 */
class Words extends MY_Admin_Controller
{
	public function index()
	{
		$page = max(1, (int) $this->input->get('page'));
		$per_page = 25;

		$data = array(
			'meta_title' => 'Manage Dictionary Words',
			'words' => \Dictionary::find('all', array('order' => 'id DESC', 'limit' => $per_page, 'offset' => ($page - 1) * $per_page)),
			'total' => \Dictionary::count(),
		);

		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/words_index', $data);
		$this->load->view('admin/templates/footer');
	}

	public function create()
	{
		if ($this->input->method() === 'post') {
			$word = new \Dictionary();
			$this->_fill_from_post($word);
			$word->created_at = date('Y-m-d H:i:s');
			$word->save();
			redirect('admin/dictionary');
			return;
		}

		$data = array('meta_title' => 'Add Word', 'word' => null);
		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/words_form', $data);
		$this->load->view('admin/templates/footer');
	}

	public function edit($id)
	{
		$word = \Dictionary::find((int) $id);
		if (!$word) show_404();

		if ($this->input->method() === 'post') {
			$this->_fill_from_post($word);
			$word->updated_at = date('Y-m-d H:i:s');
			$word->save();
			redirect('admin/dictionary');
			return;
		}

		$data = array('meta_title' => 'Edit Word', 'word' => $word);
		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/words_form', $data);
		$this->load->view('admin/templates/footer');
	}

	public function delete($id)
	{
		$word = \Dictionary::find((int) $id);
		if ($word) $word->delete();
		redirect('admin/dictionary');
	}

	private function _fill_from_post($word)
	{
		$word->word_tamil = tt_clean_input($this->input->post('word_tamil'));
		$word->word_english = tt_clean_input($this->input->post('word_english'));
		$word->slug = tt_slugify($this->input->post('word_english'));
		$word->ipa = tt_clean_input($this->input->post('ipa'));
		$word->pronunciation = tt_clean_input($this->input->post('pronunciation'));
		$word->part_of_speech = tt_clean_input($this->input->post('part_of_speech'));
		$word->meaning_tamil = tt_clean_input($this->input->post('meaning_tamil'));
		$word->meaning_english = tt_clean_input($this->input->post('meaning_english'));
		$word->usage_formal = tt_clean_input($this->input->post('usage_formal'));
		$word->usage_daily = tt_clean_input($this->input->post('usage_daily'));

		// Simple newline-separated inputs from the form, stored as JSON arrays.
		$word->examples = json_encode(array_filter(explode("\n", (string) $this->input->post('examples'))), JSON_UNESCAPED_UNICODE);
		$word->synonyms = json_encode(array_filter(explode(',', (string) $this->input->post('synonyms'))), JSON_UNESCAPED_UNICODE);
		$word->antonyms = json_encode(array_filter(explode(',', (string) $this->input->post('antonyms'))), JSON_UNESCAPED_UNICODE);
	}
}
