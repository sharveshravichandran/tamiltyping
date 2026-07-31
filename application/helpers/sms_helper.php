<?php
if ( ! function_exists('sendSMS'))
{
    function sendSMS($head, $msg, $number, $userid)
    {
        $secret_key='brTM7aHVNkeJZok89Eg2mg';
        // $url="http://online.chennaisms.com/api/mt/SendSMS?user=demo2020&password=abcd555&senderid=" . $head . "&channel=Trans&DCS=0&flashsms=0&number=91" . $number ."&text=" . $msg . "&route=28";
        $user_agent='Mozilla/5.0 (Windows NT 6.1; rv:8.0) Gecko/20100101 Firefox/8.0';
        
        // $urldata = array("user"=>"vijay.mis",
        //                 "password"=>"Victory20!^",
        //                 "senderid"=>$head,
        //                 "channel"=>"Trans",
        //                 "DCS"=>0,
        //                 "flashsms"=>0,
        //                 "number"=>"91" . $number,
        //                 "text"=>$msg,
        //                 "route"=>28);
        $urldata = array("apikey"=>$secret_key,
                        "senderid"=>$head,
                        "channel"=>"Trans",
                        "DCS"=>0,
                        "flashsms"=>0,
                        "number"=>"91" . $number,
                        "text"=>$msg,
                        "route"=>28);
        $url = "http://online.chennaisms.com/api/mt/SendSMS?" . http_build_query($urldata);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT, $user_agent);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        $data = curl_exec($ch);
        curl_close($ch);
        $status= json_decode($data, true);
        
        // print_r($url);
        // print_r($status);
        // echo var_dump($status);
        // exit();

        $log = new Smslog();
        $log->number = $number;
        $log->message = $msg;
        $log->statuscode = $status['ErrorCode'];
        $log->statusmsg = $status['ErrorMessage'];
        $log->smsjobid = $status['JobId'];
        $log->messageid = $status['MessageData'][0]['MessageId'];
        $log->created_by = $userid;
        $log->save();

        if($status['ErrorCode'] == "000")
        {
          return TRUE;
        }
        else
        {
            return FALSE;
        }
    }
}
?>