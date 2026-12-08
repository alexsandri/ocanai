<?php
session_start();
// define configurations
define('ROOT', dirname(__FILE__));
define('DS', DIRECTORY_SEPARATOR);

// now require file
require_once "config.php";
require_once "library/database.class.php";

require_once "library/model.class.php";
require_once "library/view.class.php";
require_once "library/controller.class.php";

require_once "library/alert.class.php";
require_once "library/login.class.php";

require_once "library/class.phpmailer.php";

function __autoload($className) {
    $fileName = str_replace("\\", DS, $className) . '.php';
    if(!file_exists($fileName)) {
        return false;
    }
    include $fileName;
}


//now let begin for make it MVC
$page = (isset($_GET['page']) && $_GET['page']) ? $_GET['page'] : 'home';
//$controller = ROOT . DS . 'modules' . DS . 'controllers' . DS . $page .'Controller.php';
$controller = ROOT . DS . 'modules' . DS . 'controllers' . DS . $page .'Controller.php';

if(file_exists($controller)) {
    require_once $controller;
    $action = (isset($_GET['action']) && $_GET['action']) ? $_GET['action'] : 'index';
    $controllerName = ucfirst($page). 'Controller';
    $obj = new $controllerName();

    if(method_exists($obj, $action)) {

        $args = array();
        if(count($_GET) > 2){
            $parts = array_slice($_GET, 2);

            foreach ($parts as $part) {
                array_push($args, $part);
            }
        }
        $checktoken=true;
        if($page='account'){
          $checktoken=false;
        }
        if ($checktoken) {
    			$datauser		= $_SESSION["login"];
    	        $key 			= isset($_POST["key"]) ? $_POST["key"] : (isset($_GET["key"]) ? $_GET["key"] : "");
    	        //$key2 			= isset($_POST["key2"]) ? $_POST["key2"] : (isset($_GET["key2"]) ? $_GET["key2"] : "");
    	    if ($key == '') {
    				$key 			= isset($_GET["key"]) ? $_GET["key"] : "";
    			}
    	    $module			= isset($_POST["module"]) ? $_POST["module"] : (isset($_GET["module"]) ? $_GET["module"] : "");
    			$pagehash 		= md5($page);

    			$session_id 	= session_id();
    			$module_name 	= $page;
    			$ip_address 	= $_SESSION["ip_address"];
    			$login_time 	= $_SESSION["login_time"];
    			$username 		= $datauser->user;
    			$pagekey 		= '';
    			if ($module == '' || strtolower($module) == strtolower($page)) {
    				if (isset($_SESSION[$pagehash])) {
    					$pagekey 		= $_SESSION[$pagehash];
    				}
    			}
    			else {
    				if (isset($_SESSION[md5($module.$page)])) {
    					$pagekey 		= $_SESSION[md5($module.$page)];
    				}
            //echo "ini adalah ".$module.$page;
    			}

    			$dataverification = md5($session_id.'-'.$module_name.'-'.$ip_address.'-'.$login_time.'-'.$pagekey.'-'.$username);
    			$dataverification2 = $session_id.'-'.$module_name.'-'.$ip_address.'-'.$login_time.'-'.$pagekey.'-'.$username;

    			if ($key !== $dataverification) {
            echo '<h3 align="left"><b>&nbsp;</b></h3>
            <div class="row" style="padding:0px 10px 20px 10px;">
                <div class="col-lg-12">
                    <h3 align="left"><b>No Access</b></h3>
                    <div class="form-group">
                        Sori.. you don\'t have access for this transaction..!!
                    </div>
                </div>
            </div>';
    				if ($key != '') {
              echo "Anda tidak punya akses untuk melakukan proses ini.";
    				}
    				else {
    					echo "Anda tidak punya akses untuk melakukan proses ini.";
    				}
    				die();
    			}

    		}

        call_user_func_array(array($obj, $action), $args);

    }else die('Action Not Found !');

}else die('Controller Not Found !');
