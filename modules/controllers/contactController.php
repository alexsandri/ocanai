<?php

use \modules\controllers\MainController;

class ContactController extends MainController {

    public function index() {
        $this->template('contact', array());
    }
}
?>
