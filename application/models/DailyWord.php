<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: daily_words - one dictionary entry pinned per calendar date.
 */
class DailyWord extends ActiveRecord\Model
{
	static $table_name = 'daily_words';

	static $belongs_to = array(
		array('dictionary', 'class_name' => 'Dictionary', 'foreign_key' => 'dictionary_id'),
	);

	public static function for_today()
	{
		$today = date('Y-m-d');
		$row = static::find('first', array('conditions' => array('show_date = ?', $today)));
		if ($row) return $row;

		// Fallback: deterministically pick a word so there is always something to show
		// even if the admin hasn't scheduled today's word yet.
		$word = Dictionary::find('first', array('order' => 'RAND()'));
		if (!$word) return null;

		$row = new self();
		$row->dictionary_id = $word->id;
		$row->show_date = $today;
		$row->created_at = date('Y-m-d H:i:s');
		$row->save();
		return $row;
	}
}
