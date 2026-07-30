<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/
require_once FCPATH . "vendor/autoload.php";

$hook['pre_system'] = function() {
        $dotenv = new Dotenv\Dotenv(FCPATH);
        $dotenv->load();
};

$hook['display_override'] = array(
        'class' => 'debug_toolbar', 
        'function' => 'render', 
        'filename' => 'debug_toolbar.php', 
        'filepath' => 'hooks');