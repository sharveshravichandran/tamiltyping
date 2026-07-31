<?php

class Activerecord
{
    public function __construct()
    {
        require_once FCPATH . 'vendor/autoload.php';

        include APPPATH . 'config/database.php';

        $connection =
            'mysql://' .
            $db['default']['username'] . ':' .
            $db['default']['password'] . '@' .
            $db['default']['hostname'] . '/' .
            $db['default']['database'];

        ActiveRecord\Config::initialize(function ($cfg) use ($connection)
        {
            $cfg->set_model_directory(APPPATH . 'models');

            $cfg->set_connections(array(
                'default' => $connection
            ));

            $cfg->set_default_connection('default');
        });

        ActiveRecord\Connection::$datetime_format = 'Y-m-d H:i:s';
        ActiveRecord\DateTime::$DEFAULT_FORMAT = 'iso8601';
    }
}