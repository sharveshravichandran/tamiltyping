<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: blog_posts
 */
class BlogPost extends ActiveRecord\Model
{
	static $table_name = 'blog_posts';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
	);

	static $validates_presence_of = array(
		array('title'),
		array('slug'),
		array('content'),
	);

	public static function published($limit = 10, $offset = 0)
	{
		return static::find('all', array(
			'conditions' => array('status = ?', 'published'),
			'order' => 'published_at DESC',
			'limit' => $limit,
			'offset' => $offset,
		));
	}

	public static function find_by_slug_published($slug)
	{
		return static::find('first', array(
			'conditions' => array('slug = ? AND status = ?', $slug, 'published'),
		));
	}

	public function increment_views()
	{
		$this->views = (int) $this->views + 1;
		$this->save();
	}
}
