<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seo extends CI_Controller
{
	public function sitemap()
	{
		$this->output->set_content_type('application/xml', 'utf-8');

		$urls = array(
			array('loc' => base_url(), 'priority' => '1.0'),
			array('loc' => base_url('tamil-typing'), 'priority' => '0.9'),
			array('loc' => base_url('translate'), 'priority' => '0.9'),
			array('loc' => base_url('dictionary'), 'priority' => '0.9'),
			array('loc' => base_url('learn-english'), 'priority' => '0.8'),
			array('loc' => base_url('blog'), 'priority' => '0.7'),
		);

		foreach (BlogPost::published(500, 0) as $post) {
			$urls[] = array('loc' => base_url('blog/' . $post->slug), 'priority' => '0.6', 'lastmod' => $post->updated_at);
		}

		foreach (Dictionary::find('all', array('limit' => 5000, 'order' => 'search_count DESC')) as $word) {
			$urls[] = array('loc' => base_url('dictionary/' . $word->slug), 'priority' => '0.5');
		}

		$xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
		$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
		foreach ($urls as $u) {
			$xml .= '<url><loc>' . tt_esc($u['loc']) . '</loc>';
			if (!empty($u['lastmod'])) $xml .= '<lastmod>' . date('c', strtotime($u['lastmod'])) . '</lastmod>';
			$xml .= '<priority>' . $u['priority'] . '</priority></url>' . PHP_EOL;
		}
		$xml .= '</urlset>';

		echo $xml;
	}

	public function robots()
	{
		$this->output->set_content_type('text/plain', 'utf-8');
		$lines = array(
			'User-agent: *',
			'Allow: /',
			'Disallow: /admin',
			'Disallow: /dashboard',
			'Disallow: /notes',
			'Sitemap: ' . base_url('sitemap.xml'),
		);
		echo implode("\n", $lines);
	}
}
