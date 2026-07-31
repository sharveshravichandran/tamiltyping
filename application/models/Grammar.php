<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: grammar - lessons for grammar, idioms, phrasal verbs, skills.
 */
class Grammar extends ActiveRecord\Model
{
	static $table_name = 'grammars';

	    static $attribute_type_map = array(
			'created_at' => 'string',
			'updated_at' => 'string'
		);
	public static function by_category($category, $limit = 20)
	{
		return static::find('all', array(
			'conditions' => array('category = ? AND is_published = 1', $category),
			'order' => 'created_at DESC',
			'limit' => $limit,
		));
	}

	public static function find_by_slug($slug)
	{
		return static::find('first', array('conditions' => array('slug = ? AND is_published = 1', $slug)));
	}
}
