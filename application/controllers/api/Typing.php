<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_Controller.php';

/**
 * REST API v1 - /api/v1/typing/convert
 * Server-side mirror of assets/js/tamil-transliteration.js, for API
 * consumers that aren't running in a browser (mobile apps, integrations).
 * Kept behind application/libraries/Tamil_transliterator.php so the two
 * implementations share the same rule tables where practical.
 */
class Typing extends MY_Controller
{
	public function convert()
	{
		if ($this->input->method() !== 'post') { tt_json(array('error' => 'POST required'), 405); return; }
		if (!tt_rate_limit_check('api_typing', 60)) { tt_json(array('error' => 'Rate limit exceeded'), 429); return; }

		$text = tt_clean_input($this->input->post('text'));
		if ($text === '') { tt_json(array('error' => 'text is required'), 422); return; }

		$this->load->library('Tamil_transliterator');
		$converted = $this->tamil_transliterator->transliterate($text);

		tt_json(array('input' => $text, 'output' => $converted));
	}
}
