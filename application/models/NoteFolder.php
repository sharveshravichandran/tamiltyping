<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: note_folders
 */
class NoteFolder extends ActiveRecord\Model
{
	static $table_name = 'note_folders';

	static $has_many = array(
		array('notes', 'class_name' => 'Note', 'foreign_key' => 'folder_id'),
	);
}
