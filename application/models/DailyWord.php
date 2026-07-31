<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DailyWord extends ActiveRecord\Model
{
    static $table_name = 'daily_words';

    static $primary_key = 'id';

    public static function for_today()
    {
        $today = date('Y-m-d');

        $row = static::find('first', array(
            'conditions' => array('DATE(created_at) = ?', $today)
        ));

        if ($row) {
            return $row;
        }

        return static::find('first', array(
            'order' => 'RAND()'
        ));
    }
}