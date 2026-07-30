<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: quiz_scores
 */
class QuizScore extends ActiveRecord\Model
{
	static $table_name = 'quiz_scores';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
		array('quiz', 'class_name' => 'Quiz', 'foreign_key' => 'quiz_id'),
	);

	public static function record($user_id, $quiz_id, $is_correct)
	{
		$row = new self();
		$row->user_id = $user_id;
		$row->quiz_id = $quiz_id;
		$row->is_correct = $is_correct ? 1 : 0;
		$row->attempted_at = date('Y-m-d H:i:s');
		$row->save();
		return $row;
	}
}
