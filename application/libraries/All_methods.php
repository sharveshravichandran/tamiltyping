<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
class All_methods {

    
    // if($this->user->id == 163)
    // {
                    
    //     $this->load->library('All_methods');
        
    //     $userid = $this->user->id;
    //     $folder_name = '/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }

    //     $folder_name = 'qrcode/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }
    //     $folder_name = 'qrcodecmt/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }
        
    //     $folder_name = 'raspberry_pi/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }
        
    //     $folder_name = 'stockmenu/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }
        
    //     $folder_name = 'nereports/';
    //     $all_methods = $this->all_methods->list_methods($folder_name);
    //     foreach($all_methods as $controller_name=>$method_name)
    //     {
    //         for($i=0;$i<count($method_name);$i++)
    //         {
    //             $edata = Controller_method_detail::find_by_folder_name_and_controller_name_and_method_name($folder_name, $controller_name, $method_name[$i]);
    //             if(!$edata)
    //             {
    //                 $c_m_data = new Controller_method_detail();
    //                 $c_m_data->folder_name = $folder_name;
    //                 $c_m_data->controller_name = $controller_name;
    //                 $c_m_data->method_name = $method_name[$i];
    //                 $c_m_data->modified_by = 2;
    //                 $c_m_data->save();
    //             }
    //         }
    //     }
    //     print_r($this->router->directory);
    //     print_r(PHP_EOL);
    //     print_r($this->router->class);
    //     print_r(PHP_EOL);
    //     print_r($this->router->method);
    //     print_r(PHP_EOL);
    //     exit();
    // }
    
    public function list_methods($folder_name=FALSE) {
        // Directory where your controllers are stored
        $controller_dir = APPPATH . 'controllers/';
        if($folder_name)
            $controller_dir = APPPATH . 'controllers/'.$folder_name;
        $allmethods = array();

        // Fetch all PHP files in the controller directory
        $files = scandir($controller_dir);

        // Remove '.' and '..' from the file list
        $files = array_diff($files, array('.', '..'));

        // Iterate through each file
        foreach ($files as $file) {
            // Check if it's a PHP file
            if (pathinfo($file, PATHINFO_EXTENSION) == 'php') {
                // Include the file
                if (strpos($file,'api') !== false) {
                    
                }
                else
                {
                    require_once($controller_dir . $file);
                    
                    log_message("error", "file " . $file);

                    // Get the name of the class (remove the '.php' extension)
                    $class_name = ucfirst(pathinfo($file, PATHINFO_FILENAME));

                    // Check if the class exists and is a subclass of CI_Controller
                    if (class_exists($class_name) && is_subclass_of($class_name, 'CI_Controller')) {
                        // Create reflection class
                        $reflection = new ReflectionClass($class_name);

                        log_message("error", "class_name " . $class_name);
                        // Get the methods
                        $methods = $reflection->getMethods();

                        // Print controller name
                        // echo "Controller: $class_name\n";
                        log_message("error", "Controller " . $class_name);

                        // Iterate through methods
                        $i=0;
                        foreach ($methods as $method) {
                            // Exclude constructor and methods inherited from parent classes
                            if (!$method->isConstructor() && $method->class === $class_name) {
                                // Print method name
                                // echo "  Method: " . $method->name . "\n";
                                $allmethods[$class_name][$i] = $method->name;
                                log_message("error", "Method " . $method->name);
                                $i++;
                            }
                        }
                    }
                }
            }
        }
        return $allmethods;
    }

}

