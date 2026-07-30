<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Translate extends MY_Controller
{
	public function index()
	{
		Analytics::track('pageview', '/translate', $this->current_user->id ?? null);

		$data = array(
			'meta_title' => 'English to Tamil Translator - Free Online | ' . Setting::get('site_name'),
			'meta_description' => 'Free English to Tamil and Tamil to English translator with voice input and history.',
			'history' => $this->current_user
				? Translation::find('all', array('conditions' => array('user_id = ?', $this->current_user->id), 'order' => 'created_at DESC', 'limit' => 10))
				: array(),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('translate/index', $data);
		$this->load->view('templates/footer');
	}

	/**
	 * Real machine translation requires a provider (Google Cloud Translate,
	 * Azure Translator, or a self-hosted LibreTranslate instance) — that
	 * can't be built from scratch and needs an API key/vendor decision.
	 * This action is fully wired end-to-end: rate limiting, caching,
	 * history logging — it just needs Setting::get('translation_provider')
	 * / 'translation_api_key' populated and the matching case implemented
	 * below to go live.
	 */
	public function translate_text()
	{
		if (!$this->input->is_ajax_request()) show_404();

		if (!tt_rate_limit_check('translate', 30)) {
			tt_json(array('success' => false, 'message' => 'Too many requests, please slow down.'), 429);
			return;
		}

		$source_text = tt_clean_input($this->input->post('source_text'));
		$source_lang = $this->input->post('source_lang') ?: 'auto';
		$target_lang = $this->input->post('target_lang') ?: 'ta';

		if ($source_text === '') {
			tt_json(array('success' => false, 'message' => 'Enter some text to translate.'));
			return;
		}

		$cached = Translation::find_cached($source_text, $source_lang, $target_lang);
		if ($cached) {
			tt_json(array('success' => true, 'translated_text' => $cached->translated_text, 'cached' => true));
			return;
		}

		$provider = Setting::get('translation_provider', 'none');

		if ($provider === 'none') {
			tt_json(array(
				'success' => false,
				'message' => 'Translation provider is not configured yet. Set translation_provider and translation_api_key in Admin > Settings.',
			));
			return;
		}

		$this->load->library('Translation_provider');
		$result = $this->translation_provider->translate($source_text, $source_lang, $target_lang);

		if (!$result['success']) {
			tt_json(array('success' => false, 'message' => $result['message'] ?? 'Translation failed.'));
			return;
		}

		Translation::store($this->current_user->id ?? null, $source_text, $source_lang, $target_lang, $result['text'], $provider);

		tt_json(array('success' => true, 'translated_text' => $result['text']));
	}
}
