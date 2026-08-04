<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends ActiveRecord\Model
{
	static $table_name = 'users';

	static $has_many = array(
		array('typing_histories', 'class_name' => 'TypingHistory', 'foreign_key' => 'user_id'),
		array('translations', 'class_name' => 'Translation', 'foreign_key' => 'user_id'),
		array('favorites', 'class_name' => 'Favorite', 'foreign_key' => 'user_id'),
		array('notes', 'class_name' => 'Note', 'foreign_key' => 'user_id'),
		array('notifications', 'class_name' => 'Notification', 'foreign_key' => 'user_id'),
	);

	static $validates_presence_of = array(
		array('name'),
		array('email'),
	);

	static $validates_uniqueness_of = array(
		array('email'),
	);

	static $validates_format_of = array(
		array('email', 'with' => '/^[^@\s]+@[^@\s]+\.[^@\s]+$/'),
	);

	public function set_password($plain)
    {
        $this->assign_attribute(
            'password',
            password_hash($plain, PASSWORD_DEFAULT)
        );
    }

	public function verify_password($plain)
	{
		return $this->password && password_verify($plain, $this->password);
	}

	public function is_admin()
	{
		return $this->role === 'admin';
	}
}
