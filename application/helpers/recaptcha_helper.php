<?php
if ( ! function_exists('validateCaptcha'))
{
    function validateCaptcha($str)
    {
        $secret_key=RECAPTCHA_KEY;
        $ip_user=$this->input->ip_address();
        $url="https://www.google.com/recaptcha/api/siteverify?secret=".$secret_key."&response=".$str."&remoteip=".$ip_user;
        $user_agent='Mozilla/5.0 (Windows NT 6.1; rv:8.0) Gecko/20100101 Firefox/8.0';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT,$user_agent);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $data = curl_exec($ch);
        curl_close($ch);
        $status= json_decode($data,true);
        if($status['success'])
        {
          return true;
        }
        else
        {
            $this->session->set_flashdata('recaptcha', 'incorrect captcha');
            return false;
        }
    }
}
?>