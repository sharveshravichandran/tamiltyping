<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = 'errors/page_missing';
$route['translate_uri_dashes'] = TRUE;

// Core tools
$route['tamil-typing']                  = 'typing/index';
$route['tamil-typing/save']             = 'typing/save';
$route['translate']                     = 'translate/index';
$route['translate/do']                  = 'translate/translate_text';
$route['dictionary']                    = 'dictionary_c/index';
$route['dictionary/search/(:any)']      = 'dictionary_c/search/$1';
$route['dictionary/favorite']           = 'dictionary_c/toggle_favorite';
$route['dictionary/(:any)']             = 'dictionary_c/word/$1';

$route['learn-english']                 = 'learn/index';
$route['learn-english/grammar/(:any)']  = 'learn/grammar/$1';
$route['learn-english/quiz']            = 'learn/quiz';
$route['learn-english/quiz/submit']     = 'learn/submit_quiz';
$route['word-of-the-day']               = 'learn/word_of_the_day';

$route['notes']                         = 'notes/index';
$route['notes/(:num)']                  = 'notes/view/$1';

$route['blog']                          = 'blog/index';
$route['blog/(:any)']                   = 'blog/post/$1';

$route['login']                         = 'auth/login';
$route['register'] = 'auth/register';
$route['logout'] = 'auth/logout';
$route['auth/google']                   = 'auth/google_login';
$route['auth/google/callback']          = 'auth/google_callback';

$route['dashboard']                     = 'dashboard/index';
$route['dashboard/history']             = 'dashboard/history';
$route['dashboard/favorites']           = 'dashboard/favorites';

$route['admin']                         = 'admin/dashboard/index';
$route['admin/users']                   = 'admin/users/index';
$route['admin/dictionary']              = 'admin/words/index';
$route['admin/blog']                    = 'admin/blog/index';
$route['admin/settings']                = 'admin/settings/index';

$route['api/v1/typing/convert']         = 'api/typing/convert';
$route['api/v1/translate']              = 'api/translate/index';
$route['api/v1/dictionary/(:any)']      = 'api/dictionary_api/word/$1';

$route['sitemap.xml']                   = 'seo/sitemap';
$route['robots.txt']                    = 'seo/robots';
