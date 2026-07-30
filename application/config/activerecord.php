<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| php-activerecord configuration
| -------------------------------------------------------------------
| Loaded via application/config/autoload.php -> $autoload['config'][] or
| required directly from Loader hook. Place vendor/php-activerecord in
| application/third_party/php-activerecord and adjust the require path
| below if you install it elsewhere (e.g. via Composer).
*/

require_once APPPATH . 'third_party/php-activerecord/ActiveRecord.php';

// Pull the same credentials CI3 uses from database.php so there is one
// source of truth for DB connection settings.
require APPPATH . 'config/database.php';

AR\Config::initialize(function (AR\Config $cfg) use ($db) {
	$cfg->set_model_directory(APPPATH . 'models');
	$cfg->set_connections(array(
		'development' => 'mysql://' . $db['default']['username'] . ':' . $db['default']['password']
			. '@' . $db['default']['hostname'] . '/' . $db['default']['database'] . '?charset=utf8mb4',
		'production' => 'mysql://' . $db['default']['username'] . ':' . $db['default']['password']
			. '@' . $db['default']['hostname'] . '/' . $db['default']['database'] . '?charset=utf8mb4',
	));
	$cfg->set_default_connection(ENVIRONMENT === 'production' ? 'production' : 'development');
});
