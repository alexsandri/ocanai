<?php
use \modules\controllers\MainController;
class SoftwareController extends MainController {
    public function index() {
        $this->template('software', array());
    }

    public function arduino(){
       $this->model("client");		
       $insert = $this->client->insert(
        array(
          'nama'=> 'arduino',
          'image'=> 'a'
     	    )
 	);
    }
}

?>

