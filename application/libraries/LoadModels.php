<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require SYSDIR . '/helpers/directory_helper.php';
class LoadModels
{
    public static function getModels($foldername)
    {
        $models = array();
        $models = get_models_from_directory(APPPATH . 'models/'.$foldername, 0, FALSE, $foldername, 'U');
        return $models;
    }
}
