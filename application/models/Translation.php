<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: translations
 * Also doubles as a lookup cache keyed on source_hash, so identical
 * translate requests do not hit the paid provider API repeatedly.
 */
class Translation extends ActiveRecord\Model
{
	static $table_name = 'translations';

	static $belongs_to = array(
		array('user', 'class_name' => 'User', 'foreign_key' => 'user_id'),
	);

	public static function find_cached($source_text, $source_lang, $target_lang)
	{
		$hash = self::make_hash($source_text, $source_lang, $target_lang);
		return static::find('first', array('conditions' => array('source_hash = ?', $hash)));
	}

	public static function make_hash($source_text, $source_lang, $target_lang)
	{
		return hash('sha256', $source_lang . '|' . $target_lang . '|' . $source_text);
	}

	public static function store($user_id, $source_text, $source_lang, $target_lang, $translated_text, $provider)
	{
		$row = new self();
		$row->user_id = $user_id;
		$row->source_lang = $source_lang;
		$row->target_lang = $target_lang;
		$row->source_text = $source_text;
		$row->source_hash = self::make_hash($source_text, $source_lang, $target_lang);
		$row->translated_text = $translated_text;
		$row->provider = $provider;
		$row->created_at = date('Y-m-d H:i:s');
		$row->save();
		return $row;
	}
}
