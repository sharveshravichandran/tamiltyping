<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: typing_history
 */
class TypingHistory extends ActiveRecord\Model
{
	static $table_name = 'typing_histories';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
	);

	public static function log($user_id, $session_id, $input_text, $output_text, $scheme = 'phonetic')
	{
		$row = new self();
		$row->user_id = $user_id;
		$row->session_id = $session_id;
		$row->input_text = $input_text;
		$row->output_text = $output_text;
		$row->scheme = $scheme;
		$row->char_count = mb_strlen($output_text);
		$row->word_count = trim($output_text) === '' ? 0 : count(preg_split('/\s+/u', trim($output_text)));
		$row->created_at = date('Y-m-d H:i:s');
		$row->save();
		return $row;
	}
}
