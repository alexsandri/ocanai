<?php
use \modules\controllers\MainController;
class WebController extends MainController{
    public function index() {
        $this->template('web', array());
    }
}
?>
