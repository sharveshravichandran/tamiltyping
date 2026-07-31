<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dictionary model
 * Table: dictionary
 */
class Dictionary extends ActiveRecord\Model
{
	static $table_name = 'dictionaries';

	static $validates_presence_of = array(
		array('word_english'),
		array('slug'),
	);
	    static $attribute_type_map = array(
        'created_at' => 'string',
        'updated_at' => 'string'
    );


	/**
	 * Full-text style search across Tamil word, English word and meaning.
	 * Falls back to LIKE for short queries where FULLTEXT needs 4+ chars.
	 */
	public static function search_words($query, $limit = 10)
	{
		$query = trim($query);
		if ($query === '') return array();

		if (mb_strlen($query) >= 4) {
			$results = static::find('all', array(
				'conditions' => array(
					"MATCH(word_tamil, word_english, meaning_english) AGAINST (? IN BOOLEAN MODE)",
					$query . '*'
				),
				'limit' => $limit,
			));
			if (!empty($results)) return $results;
		}

		return static::find('all', array(
			'conditions' => array(
				'word_tamil LIKE ? OR word_english LIKE ?',
				'%' . $query . '%', '%' . $query . '%'
			),
			'limit' => $limit,
			'order' => 'search_count DESC',
		));
	}

	public static function find_by_slug_or_word($slug)
	{
		return static::find('first', array(
			'conditions' => array('slug = ? OR word_english = ?', $slug, $slug),
		));
	}

	public function increment_search_count()
	{
		$this->search_count = (int) $this->search_count + 1;
		$this->save();
	}

	public function examples_array()
	{
		return $this->examples ? json_decode($this->examples, true) : array();
	}

	public function synonyms_array()
	{
		return $this->synonyms ? json_decode($this->synonyms, true) : array();
	}

	public function antonyms_array()
	{
		return $this->antonyms ? json_decode($this->antonyms, true) : array();
	}
}
