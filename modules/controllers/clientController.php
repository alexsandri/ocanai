<?php
use \modules\controllers\MainController;
class ClientController extends MainController {
    public function index() {
      $this->model('client'); // memanggil model artikel

      $data = $this->client->get(array(
          'limit' => '0,100'
      ));
      $this->template('client', array('client'=>$data));
    }
}
?>
