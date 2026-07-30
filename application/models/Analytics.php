<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: analytics - lightweight event log for internal usage stats.
 * Kept intentionally simple; swap for a dedicated analytics service
 * (GA4, Plausible, etc.) once traffic justifies it.
 */
class Analytics extends ActiveRecord\Model
{
	static $table_name = 'analytics';

	public static function track($event_type, $page_url = null, $user_id = null)
	{
		$row = new self();
		$row->event_type = $event_type;
		$row->page_url = $page_url;
		$row->user_id = $user_id;
		$row->ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
		$row->user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
		$row->created_at = date('Y-m-d H:i:s');
		$row->save();
	}
}
