<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_Controller.php';

class Translate extends MY_Controller
{
	public function index()
	{
		if ($this->input->method() !== 'post') { tt_json(array('error' => 'POST required'), 405); return; }
		if (!tt_rate_limit_check('api_translate', 30)) { tt_json(array('error' => 'Rate limit exceeded'), 429); return; }

		$source_text = tt_clean_input($this->input->post('text'));
		$source_lang = $this->input->post('source_lang') ?: 'auto';
		$target_lang = $this->input->post('target_lang') ?: 'ta';

		if ($source_text === '') { tt_json(array('error' => 'text is required'), 422); return; }

		$cached = Translation::find_cached($source_text, $source_lang, $target_lang);
		if ($cached) { tt_json(array('translated_text' => $cached->translated_text, 'cached' => true)); return; }

		if (Setting::get('translation_provider', 'none') === 'none') {
			tt_json(array('error' => 'Translation provider not configured'), 503);
			return;
		}

		$this->load->library('Translation_provider');
		$result = $this->translation_provider->translate($source_text, $source_lang, $target_lang);

		if (!$result['success']) { tt_json(array('error' => $result['message'] ?? 'Translation failed'), 502); return; }

		Translation::store(null, $source_text, $source_lang, $target_lang, $result['text'], Setting::get('translation_provider'));
		tt_json(array('translated_text' => $result['text']));
	}
}
