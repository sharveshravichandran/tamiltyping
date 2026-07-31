<?php

use ElephantIO\Client;
use ElephantIO\Engine\SocketIO\Version2X;

if (!function_exists("socketNotification")) 
{
    function socketNotification()
    {
        $client = new Client(new Version2X('http://garmint.in:7472'));

        $client->initialize();

        $client->emit('from server', ['msg'=>'Current Time From Server']);

        $client->close();

        return TRUE;
    }
}