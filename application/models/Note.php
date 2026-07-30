<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: notes
 */
class Note extends ActiveRecord\Model
{
	static $table_name = 'notes';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
		array('folder', 'class_name' => 'NoteFolder', 'foreign_key' => 'folder_id'),
	);

	public static function for_user($user_id, $folder_id = null)
	{
		$conditions = $folder_id
			? array('user_id = ? AND folder_id = ?', $user_id, $folder_id)
			: array('user_id = ?', $user_id);

		return static::find('all', array('conditions' => $conditions, 'order' => 'updated_at DESC'));
	}
}
