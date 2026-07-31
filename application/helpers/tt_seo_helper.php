<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SEO helper - meta tags, OpenGraph, canonical URL, breadcrumb / article
 * JSON-LD structured data. Views call tt_seo_meta() once in <head>.
 */

if (!function_exists('tt_seo_meta')) {
	function tt_seo_meta($options = array())
	{
		$ci =& get_instance();

		$title = $options['title'] ?? Setting::get('site_name', 'TamilTyping');
		$description = $options['description'] ?? Setting::get('default_meta_description', '');
		$image = $options['image'] ?? base_url('assets/img/og-default.jpg');
		$canonical = $options['canonical'] ?? current_url();
		$type = $options['type'] ?? 'website';

		$html = '';
		$html .= '<title>' . tt_esc($title) . '</title>' . PHP_EOL;
		$html .= '<meta name="description" content="' . tt_esc($description) . '">' . PHP_EOL;
		$html .= '<link rel="canonical" href="' . tt_esc($canonical) . '">' . PHP_EOL;
		$html .= '<meta property="og:title" content="' . tt_esc($title) . '">' . PHP_EOL;
		$html .= '<meta property="og:description" content="' . tt_esc($description) . '">' . PHP_EOL;
		$html .= '<meta property="og:type" content="' . tt_esc($type) . '">' . PHP_EOL;
		$html .= '<meta property="og:url" content="' . tt_esc($canonical) . '">' . PHP_EOL;
		$html .= '<meta property="og:image" content="' . tt_esc($image) . '">' . PHP_EOL;
		$html .= '<meta name="twitter:card" content="summary_large_image">' . PHP_EOL;

		return $html;
	}
}

if (!function_exists('tt_breadcrumb_jsonld')) {
	function tt_breadcrumb_jsonld($items)
	{
		// $items = array(['name' => 'Home', 'url' => base_url()], ...)
		$list = array();
		foreach ($items as $i => $item) {
			$list[] = array(
				'@type' => 'ListItem',
				'position' => $i + 1,
				'name' => $item['name'],
				'item' => $item['url'],
			);
		}
		$data = array(
			'@context' => 'https://schema.org',
			'@type' => 'BreadcrumbList',
			'itemListElement' => $list,
		);
		return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
	}
}
