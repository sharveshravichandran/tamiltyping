<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: favorites
 */
class Favorite extends ActiveRecord\Model
{
	static $table_name = 'favorites';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
	);

	public static function toggle($user_id, $type, $ref_id, $content = null)
	{
		$existing = static::find('first', array(
			'conditions' => array('user_id = ? AND type = ? AND ref_id = ?', $user_id, $type, $ref_id),
		));

		if ($existing) {
			$existing->delete();
			return false; // now un-favorited
		}

		$row = new self();
		$row->user_id = $user_id;
		$row->type = $type;
		$row->ref_id = $ref_id;
		$row->content = $content;
		$row->created_at = date('Y-m-d H:i:s');
		$row->save();
		return true; // now favorited
	}
}
