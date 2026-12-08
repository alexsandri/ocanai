<?php
use \modules\controllers\MainController;
class homeController extends MainController {
    public function index() {
        $this->model('client'); // memanggil model artikel
        $data = $this->client->get(array(
            'limit' => '0,100'
        )); // mendapatkan data pada model artikel
        $this->template('home', array('client' => $data)); // view home yang sudah dimasukkan kedalam template
    }
}
?>
