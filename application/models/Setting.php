<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: settings - simple key/value site configuration, cached per-request.
 */
class Setting extends ActiveRecord\Model
{
	static $table_name = 'settings';

	private static $settings_cache  = null;

	public static function get($key, $default = null)
	{
		if (self::$settings_cache  === null) {
			self::$settings_cache  = array();
			foreach (static::find('all') as $row) {
				self::$settings_cache [$row->setting_key] = $row->setting_value;
			}
		}
		return array_key_exists($key, self::$settings_cache ) ? self::$settings_cache [$key] : $default;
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
