<?php
use \modules\controllers\MainController;
class PageController extends MainController {
    public function index() {
      $this->template('home', array());
    }

    public function det() {
      $id = isset($_GET["id"]) ? $_GET["id"] : "0";
      // $this->model('pendaftaran');
      // $dt=$this->pendaftaran->get();
      $this->template('det', array());
    }
}
?>
