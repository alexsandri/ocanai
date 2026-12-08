<?php

use \modules\controllers\MainController;
class WebhostController extends MainController {
    public function index() {
        $this->template('webhost', array());
    }
}
?>
