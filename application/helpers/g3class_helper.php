<?php 
    if(! function_exists("toobject"))
    {
        function toobject($array)
        {
            if(!is_array($array))
                return $array;
            
            $result = new stdClass();

            foreach($array as $key=>$value)
            {
                $result->$key = (is_array($value) ? toobject($value) : (is_object($value) ? $value : toobject($value)));
            }

            return $result;
        }
    }
?>