<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: notifications
 */
class Notification extends ActiveRecord\Model
{
	static $table_name = 'notifications';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
	);

	public static function unread_count($user_id)
	{
		return static::count(array('conditions' => array('user_id = ? AND is_read = 0', $user_id)));
	}
}
