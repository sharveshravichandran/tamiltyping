<?php
    if(! function_exists("user_log"))
    {
        function user_log($call_from, $params)
        {
            $subjects = array(
                "tax" => "Tax Information Master.",
                "vendor" => "Fabric Process Vendor Master.",
                "yarnpurchase" => "Yarn Purchase Order.",
                "yarninward" => "Yarn Inward.",
                "knitprogram" => "Fabric Knit Program Order.",
                "fabricinward" => "Fabric Inward Receipt.",
                "fabricprogram" => "Fabric Process Order.",
            );

            $actions = array(
                "add" => " created ",
                "update" => " created ",
                "modify" => " modified ",
                "change" => " changed the status of ",
                "remove" => " deleted ",
                "get" => " retrieved ",
            );

            $CI =& get_instance();

            list($class, $method) = explode("::", $call_from);

            $action_index = 0;
            $action_index = current(preg_grep("/^" . strtolower(substr($method, 0, 3)) . "/", array_keys($actions)));

            if(!$action_index || strlen($action_index) <= 0)
            {
                $action = " unknown action on ";
            }
            else 
            {
                $action = $actions[$action_index];
            }

            $class_index = 0;
            $class_index = array_key_exists(strtolower($class), $subjects) ? strtolower($class) : 0;

            // log_message('error', $class . " - " . $class_index);

            if($class_index)
                $subject = $subjects[strtolower($class_index)];
            else
                $subject = "Unknown Document";

            $description = "";
            $description .= $action;
            $description .= stripos("aeiou", substr($subject, 0, 1)) ? "an " : "a ";
            $description .= $subject . " ";


            $data = array(
                "userid" => $CI->user->id,
                "subject" => $subject, 
                "action" => $action,
                "description" => $description,
                "ref_model" => ucfirst($class),
                "ref_id" => $params["id"],
                "ref_link" => $params["target"]
            );
            
            $CI->load->model("crm/useractionlog");
            $ulog = new Useractionlog();
            $ulog->add_useractionlog($data);
        }
    }
?>