<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: quizzes
 */
class Quiz extends ActiveRecord\Model
{
	static $table_name = 'quizzes';

	public static function daily_set($count = 5)
	{
		return static::find('all', array(
			'conditions' => array('is_active = 1'),
			'order' => 'RAND()',
			'limit' => $count,
		));
	}

	public function options_array()
	{
		return json_decode($this->options, true) ?: array();
	}
}
