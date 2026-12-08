<?php
use \modules\controllers\MainController;
class ItsupportController extends MainController {
    public function index() {
      $this->template('itsupport', array());
    }
}
?>
