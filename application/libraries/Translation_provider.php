<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Thin adapter over a real machine-translation API. Building an actual
 * translation model from scratch is out of scope for a hand-written app;
 * this class is the single place to plug in a vendor once you've chosen
 * and funded one. Two common options:
 *
 *   - Google Cloud Translation API (paid, best Tamil quality)
 *   - LibreTranslate (self-hostable, free, lower quality)
 *
 * Set Setting::set('translation_provider', 'google' | 'libretranslate')
 * and Setting::set('translation_api_key', '...') from Admin > Settings,
 * then fill in the matching branch below.
 */
class Translation_provider
{
	private $ci;

	public function __construct()
	{
		$this->ci =& get_instance();
		$this->ci->load->helper('response_helper');
	}

	public function translate($text, $source_lang, $target_lang)
	{
		$provider = Setting::get('translation_provider', 'none');

		switch ($provider) {
			case 'google':
				return $this->translate_via_google($text, $source_lang, $target_lang);
			case 'libretranslate':
				return $this->translate_via_libretranslate($text, $source_lang, $target_lang);
			default:
				return array('success' => false, 'message' => 'No translation provider configured.');
		}
	}

	private function translate_via_google($text, $source_lang, $target_lang)
	{
		$api_key = Setting::get('translation_api_key');
		if (!$api_key) return array('success' => false, 'message' => 'Google Translate API key missing.');

		$url = 'https://translation.googleapis.com/language/translate/v2?key=' . urlencode($api_key);
		$payload = array(
			'q' => $text,
			'target' => $target_lang,
			'format' => 'text',
		);
		if ($source_lang !== 'auto') $payload['source'] = $source_lang;

		$ch = curl_init($url);
		curl_setopt_array($ch, array(
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => http_build_query($payload),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 8,
		));
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($http_code !== 200 || !$response) {
			return array('success' => false, 'message' => 'Google Translate request failed.');
		}

		$data = json_decode($response, true);
		$translated = $data['data']['translations'][0]['translatedText'] ?? null;

		return $translated
			? array('success' => true, 'text' => html_entity_decode($translated))
			: array('success' => false, 'message' => 'Unexpected response from Google Translate.');
	}

	private function translate_via_libretranslate($text, $source_lang, $target_lang)
	{
		// Point this at your self-hosted instance, e.g. http://localhost:5000/translate
		$endpoint = Setting::get('libretranslate_endpoint', 'http://localhost:5000/translate');

		$ch = curl_init($endpoint);
		curl_setopt_array($ch, array(
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => json_encode(array(
				'q' => $text,
				'source' => $source_lang,
				'target' => $target_lang,
				'format' => 'text',
			)),
			CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_TIMEOUT => 8,
		));
		$response = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($http_code !== 200 || !$response) {
			return array('success' => false, 'message' => 'LibreTranslate request failed.');
		}

		$data = json_decode($response, true);
		return isset($data['translatedText'])
			? array('success' => true, 'text' => $data['translatedText'])
			: array('success' => false, 'message' => 'Unexpected response from LibreTranslate.');
	}
}
