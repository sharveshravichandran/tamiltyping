<?php
// NOTE: file named Dictionary_c.php / class Dictionary_c to avoid
// clashing with the Dictionary ActiveRecord model class name (PHP is
// case-insensitive-safe here since these are two different class names).
defined('BASEPATH') OR exit('No direct script access allowed');

class Dictionary_c extends MY_Controller
{
	public function index()
	{
		Analytics::track('pageview', '/dictionary', $this->current_user->id ?? null);

		$data = array(
			'meta_title' => 'Tamil Dictionary - Free Online Tamil-English Dictionary | ' . Setting::get('site_name'),
			'meta_description' => 'Search Tamil meanings, pronunciation, synonyms, antonyms and usage examples for free.',
		);

		$this->load->view('templates/header', $data);
		$this->load->view('dictionary/index', $data);
		$this->load->view('templates/footer');
	}

	/** GET /dictionary/word/(:any) - dedicated SEO-friendly word page */
	public function word($slug)
	{
		$word = Dictionary::find_by_slug_or_word($slug);
		if (!$word) show_404();

		$word->increment_search_count();

		$data = array(
			'word' => $word,
			'meta_title' => $word->word_english . ' meaning in Tamil (' . $word->word_tamil . ') | ' . Setting::get('site_name'),
			'meta_description' => strip_tags((string) $word->meaning_english),
			'is_favorite' => $this->current_user
				? (bool) Favorite::find('first', array('conditions' => array('user_id = ? AND type = ? AND ref_id = ?', $this->current_user->id, 'dictionary_word', $word->id)))
				: false,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('dictionary/word', $data);
		$this->load->view('templates/footer');
	}

	/** GET /dictionary/search/(:any) - AJAX live search, returns an HTML partial */
	public function search($query = '')
	{
		if (!$this->input->is_ajax_request()) show_404();

		$results = Dictionary::search_words($query, 10);
		$this->load->view('dictionary/_search_results', array('results' => $results));
	}

	public function toggle_favorite()
	{
		$this->require_login();
		if (!$this->input->is_ajax_request()) show_404();

		$word_id = (int) $this->input->post('word_id');
		$word = Dictionary::find($word_id);
		if (!$word) { tt_json(array('success' => false), 404); return; }

		$is_favorite = Favorite::toggle($this->current_user->id, 'dictionary_word', $word_id, $word->word_english);
		tt_json(array('success' => true, 'is_favorite' => $is_favorite));
	}
}
