<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Security helper - explicit XSS output escaping and input sanitization.
 * global_xss_filtering is deliberately OFF in config.php because CI's
 * XSS filter mangles multibyte Tamil UTF-8 sequences; escaping is instead
 * applied explicitly at output time via tt_esc(), and input is validated
 * per-field in each controller using form_validation / prepared statements.
 */

if (!function_exists('tt_esc')) {
	function tt_esc($value)
	{
		if ($value === null) return '';
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('tt_clean_input')) {
	/**
	 * Strips control characters and trims, without touching valid UTF-8
	 * (Tamil script) bytes the way FILTER_SANITIZE_STRING historically did.
	 */
	function tt_clean_input($value)
	{
		if ($value === null) return '';
		$value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value);
		return trim($value);
	}
}

if (!function_exists('tt_slugify')) {
	function tt_slugify($text)
	{
		$text = trim($text);
		$text = mb_strtolower($text, 'UTF-8');
		$text = preg_replace('/[^a-z0-9\-\s]/u', '', $text);
		$text = preg_replace('/[\s\-]+/', '-', $text);
		return trim($text, '-');
	}
}

if (!function_exists('tt_rate_limit_check')) {
	/**
	 * Simple file-cache backed rate limiter for AJAX tool endpoints
	 * (typing convert / translate) to protect against abuse without
	 * needing Redis for a v1 deployment.
	 */
	function tt_rate_limit_check($bucket, $max_per_minute = 60)
	{
		$ci =& get_instance();
		$ci->load->driver('cache', array('adapter' => 'file'));

		$key = 'ratelimit_' . $bucket . '_' . md5($_SERVER['REMOTE_ADDR'] ?? 'unknown');
		$count = (int) $ci->cache->get($key);

		if ($count >= $max_per_minute) {
			return false;
		}

		$ci->cache->save($key, $count + 1, 60);
		return true;
	}
}
