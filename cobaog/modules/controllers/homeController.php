<?php
use \modules\controllers\MainController;
class HomeController extends MainController {
    public function index() {
      $this->template('home', array());
    }

    public function pendaftaran() {
        $this->model('pendaftaran');
        $error      = array();
        $success    = null;

        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama      = isset($_POST["nama"]) ? $_POST["nama"] : "";
            $kupon      = isset($_POST["kupon"]) ? $_POST["kupon"] : "";
            $jenis     = isset($_POST["jenis"]) ? $_POST["jenis"] : "";

            $cr=$this->pendaftaran->getWhere(array('kupon'=>$kupon));
              if(count($cr)>0)
              {
                  array_push($error,"Nomor Kupon ini <b>".$kupon."</b> ini sudah digunakan");
              }

            if(count($error) == 0) {
                $insert = $this->pendaftaran->insert(
                    array(
                      'nama'=>$nama,
                      'kupon'=>$kupon,
                      'jenis'=>$jenis,
                      'createdate'=>date("Y-m-d h:i:s")
                    )
                );

                if($insert) {
                    $success = "Pendaftaran berhasil disimpan.";
                }
            }
        }
        $this->template('konfirmasi', array('error' => $error, 'success' => $success,'nama'=>$nama,'kupon'=>$kupon,'jenis'=>$jenis));
    }


    public function yangdaftar() {
      $this->model('pendaftaran');
      $dt=$this->pendaftaran->get();
      $this->template('yangdaftar', array('dt'=>$dt));
    }
}
?>
