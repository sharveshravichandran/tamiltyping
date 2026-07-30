<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller
{
	public function index()
	{
		Analytics::track('pageview', '/');

		$data = array(
			'meta_title' => Setting::get('site_name') . ' - ' . Setting::get('site_tagline'),
			'meta_description' => Setting::get('default_meta_description'),
			'daily_word' => DailyWord::for_today(),
			'popular_words' => Dictionary::find('all', array('order' => 'search_count DESC', 'limit' => 8)),
			'latest_grammar' => Grammar::find('all', array(
				'conditions' => array('is_published = 1'),
				'order' => 'created_at DESC',
				'limit' => 3,
			)),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer');
	}
}
