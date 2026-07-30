<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends MY_Controller
{
	public function index()
	{
		$page = max(1, (int) $this->input->get('page'));
		$per_page = 10;

		$data = array(
			'meta_title' => 'Blog - Tamil Typing Tips & English Learning | ' . Setting::get('site_name'),
			'meta_description' => 'Guides on Tamil typing, Tamil keyboard layouts, Tamil grammar and English vocabulary.',
			'posts' => BlogPost::published($per_page, ($page - 1) * $per_page),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('blog/index', $data);
		$this->load->view('templates/footer');
	}

	public function post($slug)
	{
		$post = BlogPost::find_by_slug_published($slug);
		if (!$post) show_404();

		$post->increment_views();

		$data = array(
			'post' => $post,
			'meta_title' => ($post->meta_title ?: $post->title) . ' | ' . Setting::get('site_name'),
			'meta_description' => $post->meta_description ?: $post->excerpt,
		);

		$this->load->view('templates/header', $data);
		$this->load->view('blog/post', $data);
		$this->load->view('templates/footer');
	}
}
