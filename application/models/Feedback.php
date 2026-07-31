<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Table: feedback
 */
class Feedback extends ActiveRecord\Model
{
	static $table_name = 'feedbacks';

	static $validates_presence_of = array(
		array('message'),
	);
}
