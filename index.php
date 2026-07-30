<?php
/*
 *---------------------------------------------------------------
 * TamilTyping - Front Controller (CodeIgniter 3 bootstrap)
 *---------------------------------------------------------------
 * This is the standard CI3 index.php. It expects a `system/` folder
 * (the CodeIgniter 3 framework core) to sit alongside this file —
 * that folder is NOT included in this project zip because it's
 * ~2,000 files of third-party framework code you should get straight
 * from the source, not hand-copied by an AI:
 *
 *   1. Download CodeIgniter 3 from https://codeigniter.com/download
 *      (or https://github.com/bcit-ci/CodeIgniter/releases)
 *   2. Copy ONLY its `system/` folder into this project root, next
 *      to this index.php, .htaccess, application/, assets/, database/
 *   3. Do NOT copy their `application/` folder — this project's
 *      application/ replaces it.
 *
 * Once system/ is in place, this file works unmodified.
 *---------------------------------------------------------------
 */

// -------------------------------------------------------------
//  ENVIRONMENT
// -------------------------------------------------------------
define('ENVIRONMENT', isset($_SERVER['CI_ENV']) ? $_SERVER['CI_ENV'] : 'development');

if (defined('ENVIRONMENT')) {
	switch (ENVIRONMENT) {
		case 'development':
			error_reporting(-1);
			ini_set('display_errors', 1);
			break;
		case 'testing':
		case 'production':
			ini_set('display_errors', 0);
			if (version_compare(PHP_VERSION, '5.3', '>=')) {
				error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT & ~E_USER_NOTICE & ~E_USER_DEPRECATED);
			} else {
				error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_USER_NOTICE);
			}
			break;
		default:
			header('HTTP/1.1 503 Service Unavailable.', true, 503);
			echo 'The application environment is not set correctly.';
			exit(1);
	}
}

// -------------------------------------------------------------
//  SYSTEM / APPLICATION FOLDER PATHS
// -------------------------------------------------------------
$system_path = 'system';
$application_folder = 'application';
// $view_folder left empty = uses application/views by default

// --------------------------------------------------------------------
// Do not touch below this line unless you fully understand what it does.
// --------------------------------------------------------------------

if (($_temp = realpath($system_path)) !== false) {
	$system_path = $_temp . DIRECTORY_SEPARATOR;
} else {
	$system_path = strtr(rtrim($system_path, '/\\'), '/\\', DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
}

if (!is_dir($system_path)) {
	header('HTTP/1.1 503 Service Unavailable.', true, 503);
	echo 'Your "system" folder path is not correct. Download CodeIgniter 3 and'
		. ' copy its system/ folder next to this index.php — see the comment'
		. ' at the top of this file for details.';
	exit(3);
}

define('SELF', pathinfo(__FILE__, PATHINFO_BASENAME));
define('BASEPATH', $system_path);
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
define('SYSDIR', basename(BASEPATH));

if (is_dir($application_folder)) {
	if (($_temp = realpath($application_folder)) !== false) {
		$application_folder = $_temp;
	} else {
		$application_folder = strtr(rtrim($application_folder, '/\\'), '/\\', DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR);
	}
} else {
	header('HTTP/1.1 503 Service Unavailable.', true, 503);
	echo 'Your "application" folder path is not correct.';
	exit(3);
}

define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);

if (!empty($view_folder) && is_dir($view_folder)) {
	if (($_temp = realpath($view_folder)) !== false) {
		$view_folder = $_temp;
	} else {
		$view_folder = strtr(rtrim($view_folder, '/\\'), '/\\', DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR);
	}
} else {
	$view_folder = APPPATH . 'views';
}

define('VIEWPATH', $view_folder . DIRECTORY_SEPARATOR);

// --------------------------------------------------------------------
// LOAD THE BOOTSTRAP FILE
// --------------------------------------------------------------------
require_once BASEPATH . 'core/CodeIgniter.php';
