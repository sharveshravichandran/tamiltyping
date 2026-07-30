<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: settings - simple key/value site configuration, cached per-request.
 */
class Setting extends ActiveRecord\Model
{
	static $table_name = 'settings';

	private static $cache = null;

	public static function get($key, $default = null)
	{
		if (self::$cache === null) {
			self::$cache = array();
			foreach (static::find('all') as $row) {
				self::$cache[$row->setting_key] = $row->setting_value;
			}
		}
		return array_key_exists($key, self::$cache) ? self::$cache[$key] : $default;
	}

	public static function set($key, $value)
	{
		$row = static::find('first', array('conditions' => array('setting_key = ?', $key)));
		if (!$row) {
			$row = new self();
			$row->setting_key = $key;
		}
		$row->setting_value = $value;
		$row->save();
		self::$cache = null; // invalidate
	}
}
