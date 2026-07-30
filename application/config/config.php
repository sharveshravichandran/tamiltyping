<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['base_url'] = 'https://tamiltyping.mrwhite.website/';
$config['index_page'] = '';
$config['uri_protocol'] = 'REQUEST_URI';
$config['url_suffix'] = '';
$config['language'] = 'english';
$config['charset'] = 'UTF-8';
$config['enable_hooks'] = FALSE;
$config['subclass_prefix'] = 'MY_';
$config['composer_autoload'] = FALSE;
$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';
$config['allow_get_array'] = TRUE;

$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'tt_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = NULL;
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;

$config['cookie_prefix'] = '';
$config['cookie_domain'] = '';
$config['cookie_path'] = '/';
$config['cookie_secure'] = TRUE;
$config['cookie_httponly'] = TRUE;
$config['cookie_samesite'] = 'Lax';

// -----------------------------------------------------------
// CSRF protection - required for all POST/AJAX forms
// -----------------------------------------------------------
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire'] = 7200;
$config['csrf_regenerate'] = TRUE;
$config['csrf_exclude_uris'] = array('api/v1/typing/convert', 'api/v1/translate', 'api/v1/dictionary/.*');

$config['standardize_newlines'] = FALSE;
$config['global_xss_filtering'] = FALSE; // handled explicitly per-input via security_helper, avoids double-encoding Tamil text
$config['csp'] = FALSE;
$config['compress_output'] = TRUE;
$config['time_reference'] = 'local';
$config['rewrite_short_tags'] = FALSE;
$config['proxy_ips'] = '';

// App-specific
$config['app_name'] = 'TamilTyping';
$config['app_tagline'] = 'Free Tamil Typing, Translation & Dictionary';
$config['rate_limit_requests'] = 60; // per IP per minute for AJAX tool endpoints

// -----------------------------------------------------------
// Bootstrap php-activerecord on every request. This can't go through
// $autoload['config'] (that mechanism requires the file to define a
// $config array, which activerecord.php intentionally doesn't).
// -----------------------------------------------------------
require_once __DIR__ . '/activerecord.php';
