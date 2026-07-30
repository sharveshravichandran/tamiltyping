<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'core/MY_Controller.php';

class Dictionary_api extends MY_Controller
{
	public function word($slug)
	{
		$word = \Dictionary::find_by_slug_or_word($slug);
		if (!$word) { tt_json(array('error' => 'Word not found'), 404); return; }

		tt_json(array(
			'word_tamil' => $word->word_tamil,
			'word_english' => $word->word_english,
			'ipa' => $word->ipa,
			'pronunciation' => $word->pronunciation,
			'part_of_speech' => $word->part_of_speech,
			'meaning_tamil' => $word->meaning_tamil,
			'meaning_english' => $word->meaning_english,
			'examples' => $word->examples_array(),
			'synonyms' => $word->synonyms_array(),
			'antonyms' => $word->antonyms_array(),
		));
	}
}
