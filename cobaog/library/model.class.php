<?php
class Model{

    public $db;
    protected $tableName;

    public function __construct(){
        $this->db = new Database();
    }

    public function model($modelName){
        require_once ROOT . DS . 'modules' . DS . 'models' . DS . $modelName . 'Model.php';
        $className = ucfirst($modelName) . 'Model';
        $this->$modelName = new $className();
    }

    public function getNextId() {
        $newid = "-";
        $result = $this->db->getNextId()->toObject();
        $newid = $result[0]->id;
        return $newid;
    }

    public function get($params = "") {

        $sql = "SELECT*FROM " . $this->tableName;

        if(is_array($params)) {
            if(isset($params["limit"])) {

                $sql .= " LIMIT " . $params["limit"];
            }
        }

        $this->db->query($sql);

        return $this->db->execute()->toObject();
    }


    public function rows() {
        return $this->db->getAll($this->tableName)->numRows();
    }

    public function getWhere($params) {

        return $this->db->getWhere($this->tableName, $params)->toObject();
    }

    public function getNotWhere($params) {

        return $this->db->getNotWhere($this->tableName, $params)->toObject();
    }

    public function delete($where = array()) {

        return $this->db->delete($this->tableName, $where);
    }

    public function getJoin($tableJoin, $params, $join = "JOIN", $where = "") {

        $sql = "SELECT*FROM " . $this->tableName;

        if(is_array($tableJoin)) {

            foreach($tableJoin as $table) {

                $sql .= " ". $join ." " . $table . " ";
            }

        }else {
            $sql .= " ". $join ." " . $tableJoin . " ";
        }

        foreach($params as $key => $value) {

            $sql .=" ON " . $key . " = " . $value . " ";
        }

        if($where && is_array($where)) {

            $sql .= " WHERE ";
            $i = 0;

            foreach($where as $key => $value) {

                $sql .= " " . $key . "='" . $value . "' ";

                $i++;
                if($i < count($where)) {

                    $sql .=" AND ";
                }
            }

        }

        $this->db->query($sql);

        return $this->db->execute()->toObject();
    }

    public function insert($data = array()) {

        $insert = $this->db->insert($this->tableName, $data);

        if($insert) {
            return true;
        }

        return false;
    }

    public function update($data = array(), $where = array()) {

        $update = $this->db->update($this->tableName, $data, $where);

        if($update) {
            return true;
        }

        return false;
    }

    public function sendEmail($to, $subject, $message, $receivername) {
  		if ($to == '') {
  			$to = 'malinpermato@gmail.com';
  		}
  		$mail             = new PHPMailer();
  		$mail->IsSMTP(); // mengirimkan sinyal ke class PHPMail untuk menggunakan SMTP
  		//$mail->SMTPDebug  = 2;                     // mengaktifkan debug mode (untuk ujicoba)
  												   // 1 = Error dan pesan
  												   // 2 = Pesan saja
  		$mail->SMTPAuth   = true;                  // aktifkan autentikasi SMTP
  		//$mail->SMTPSecure = "tls";
      $mail->SMTPSecure = "ssl";                 // jenis kemananan
  		// $mail->Host       = "email.batam.go.id";      // masukkan GMAIL sebagai smtp server
  		// $mail->Port       = "587";                   // masukkan port yang digunakan oleh SMTP Gmail
  		// $mail->Username   = "ptsp-noreply@batam.go.id";  // GMAIL username
  		// $mail->Password   = "WeA74n8MKw";            // GMAIL password

      $mail->Host       = "srv57.niagahoster.com";      // masukkan GMAIL sebagai smtp server
  		$mail->Port       = "465";                   // masukkan port yang digunakan oleh SMTP Gmail
  		$mail->Username   = "pendaftaran@simlattas.com";  // GMAIL username
  		$mail->Password   = "Batam@2020";
  		$mail->SetFrom('pendaftaran@simlattas.com', 'No-Reply-Simlattas'); // masukkan alamat pengririm dan nama pengirim jika alamat email tidak sama, maka yang digunakan alamat email untuk username
  		$mail->Subject    = $subject;
  		$mail->MsgHTML($message);//masukkan isi dari email
  		$address = $to;
  		//$mail->AddAddress($address, $address); //masukkan penerima
  		$arrAddress = explode(',', $to);
  		if (count($arrAddress) > 1) {
  			for($i = 0;$i < count($arrAddress);$i++) {
  				$mail->AddAddress($arrAddress[$i], $arrAddress[$i]);
  			}
  		}
  		else {
  			$mail->AddAddress($address, $address); //masukkan penerima
  		}

  		$datauser = [];
  		$username = 'user';
  		if (isset($_SESSION["login"])) {
  			$datauser = $_SESSION["login"];
  			$username = $datauser->username;
  		}
  		try {
  			if(!$mail->Send()) {
  			  	$successMsg = "failed-Mailer Error: " . $mail->ErrorInfo; // jika pesan tidak terkirim
  			} else {
  			  	$successMsg = "succeed-Sukses kirim email OI : ";
  			}
  		}
  		catch (Exception $e) {
  		    $successMsg = "failed-".$e->getMessage();
  		}
  		catch (RuntimeException $e) {
  		    $successMsg = "failed-".$e->getMessage();
  		}

  		return $successMsg;
  	}
}
?>
