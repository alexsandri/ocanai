<?php
use \modules\controllers\MainController;
class Page404Controller extends MainController {

    public function index() {
        $this->template('page404', array());
    }

}
?>
