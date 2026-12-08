<?php

use \modules\controllers\MainController;
class MobileController extends MainController {
    public function index() {
        $this->template('mobile', array());
    }

}
?>
