<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Translation_provider
{
	private $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	/**
	 * Translates text using MyMemory (free, no key required).
	 * Only supports en<->ta per this project's scope.
	 *
	 * @param string $text
	 * @param string $source_lang 'en', 'ta', or 'auto'
	 * @param string $target_lang 'en' or 'ta'
	 * @return array ['success' => bool, 'text' => string|null, 'message' => string|null]
	 */
	public function translate($text, $source_lang, $target_lang)
	{
		// MyMemory doesn't support 'auto' - infer direction if needed
		if ($source_lang === 'auto') {
			$source_lang = $this->_guess_lang($text, $target_lang);
		}

		if (!in_array($source_lang, array('en', 'ta')) || !in_array($target_lang, array('en', 'ta'))) {
			return array('success' => false, 'text' => null, 'message' => 'Only English and Tamil are supported.');
		}

		if ($source_lang === $target_lang) {
			return array('success' => false, 'text' => null, 'message' => 'Source and target languages must differ.');
		}

		$langpair = $source_lang . '|' . $target_lang;

		$params = array(
			'q'        => $text,
			'langpair' => $langpair,
		);

		$contact_email = Setting::get('translation_api_key');
		if ($contact_email) {
			$params['de'] = $contact_email;
		}

		$url = 'https://api.mymemory.translated.net/get?' . http_build_query($params);

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL            => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT        => 10,
			CURLOPT_SSL_VERIFYPEER => true,
		));

		$response  = curl_exec($curl);
		$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$curl_err  = curl_error($curl);
		curl_close($curl);

		if ($curl_err || $http_code !== 200 || !$response)
		{
			log_message('error', 'MyMemory request failed: ' . $curl_err . ' HTTP ' . $http_code);
			return array('success' => false, 'text' => null, 'message' => 'Translation service unavailable.');
		}

		$data = json_decode($response, true);

		if (!isset($data['responseData']))
		{
			log_message('error', 'MyMemory unexpected response: ' . $response);
			return array('success' => false, 'text' => null, 'message' => 'Translation failed.');
		}

		$translated = $data['responseData']['translatedText'] ?? '';

		if (trim($translated) === '' && !empty($data['matches']) && is_array($data['matches']))
		{
			$best = null;
			foreach ($data['matches'] as $match)
			{
				if (empty($match['translation']) || trim($match['translation']) === '') {
					continue;
				}

				$match_score   = isset($match['match']) ? (float) $match['match'] : 0;
				$quality_score = is_numeric($match['quality']) ? (float) $match['quality'] : 0;

				if ($best === null
					|| $match_score > $best['match_score']
					|| ($match_score === $best['match_score'] && $quality_score > $best['quality_score']))
				{
					$best = array(
						'text'          => $match['translation'],
						'match_score'   => $match_score,
						'quality_score' => $quality_score,
					);
				}
			}
			if ($best !== null) {
				$translated = $best['text'];
			}
		}

		if (trim($translated) === '')
		{
			log_message('error', 'MyMemory returned no usable translation: ' . $response);
			return array('success' => false, 'text' => null, 'message' => 'No translation found for this text.');
		}

		return array('success' => true, 'text' => $translated, 'message' => null);
	}

	private function _guess_lang($text, $target_lang)
	{
		if (preg_match('/[\x{0B80}-\x{0BFF}]/u', $text)) {
			return 'ta';
		}
		return 'en';
	}
}