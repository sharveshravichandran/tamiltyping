<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Small JSON response helper shared by AJAX / REST controllers.
 */

if (!function_exists('tt_json')) {
	function tt_json($data, $status_code = 200)
	{
		$ci =& get_instance();
		$ci->output
			->set_content_type('application/json', 'utf-8')
			->set_status_header($status_code)
			->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
	}
}
