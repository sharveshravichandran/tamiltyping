<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends MY_Admin_Controller
{
	public function index()
	{
		$data = array(
			'meta_title' => 'Manage Blog',
			'posts' => BlogPost::find('all', array('order' => 'created_at DESC', 'limit' => 50)),
		);

		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/blog_index', $data);
		$this->load->view('admin/templates/footer');
	}

	public function create()
	{
		if ($this->input->method() === 'post') {
			$post = new BlogPost();
			$this->_fill_from_post($post);
			$post->user_id = $this->current_user->id;
			$post->created_at = date('Y-m-d H:i:s');
			$post->save();
			redirect('admin/blog');
			return;
		}

		$data = array('meta_title' => 'New Blog Post', 'post' => null);
		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/blog_form', $data);
		$this->load->view('admin/templates/footer');
	}

	public function edit($id)
	{
		$post = BlogPost::find((int) $id);
		if (!$post) show_404();

		if ($this->input->method() === 'post') {
			$this->_fill_from_post($post);
			$post->updated_at = date('Y-m-d H:i:s');
			$post->save();
			redirect('admin/blog');
			return;
		}

		$data = array('meta_title' => 'Edit Blog Post', 'post' => $post);
		$this->load->view('admin/templates/header', $data);
		$this->load->view('admin/blog_form', $data);
		$this->load->view('admin/templates/footer');
	}

	public function delete($id)
	{
		$post = BlogPost::find((int) $id);
		if ($post) $post->delete();
		redirect('admin/blog');
	}

	private function _fill_from_post($post)
	{
		$post->title = tt_clean_input($this->input->post('title'));
		$post->slug = tt_slugify($this->input->post('title'));
		$post->excerpt = tt_clean_input($this->input->post('excerpt'));
		$post->content = $this->input->post('content'); // rich text, escaped at render time
		$post->meta_title = tt_clean_input($this->input->post('meta_title'));
		$post->meta_description = tt_clean_input($this->input->post('meta_description'));
		$post->status = $this->input->post('status') === 'published' ? 'published' : 'draft';
		if ($post->status === 'published' && !$post->published_at) {
			$post->published_at = date('Y-m-d H:i:s');
		}
	}
}
