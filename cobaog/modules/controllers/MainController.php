<?php

namespace modules\controllers;
use \Controller;
//use \Login;

class MainController extends Controller {

    protected $login;
    protected $akses;
    public function __construct() {

    }

protected function template($viewName, $data = array()) {
        $view = $this->view('template');
        $view->bind('viewName', $viewName);
        $view->bind('data', array_merge($data, array()));
    }
}
?>
