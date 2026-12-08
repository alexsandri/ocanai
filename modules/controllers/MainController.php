<?php

namespace modules\controllers;
use \Controller;

class MainController extends Controller {

    protected function template($viewName, $data = array()) {

        // $this->model('artikel');
        //
        // $artikel = $this->artikel->get(
        //     array(
        //         'limit' => '0,5'
        //     )
        // );
        //
        //
        // $this->model("kategori");
        //
        // $kategori = $this->kategori->get(
        //     array(
        //         'limit' => '0,5'
        //     )
        // );
        $myse=session_id();
        $this->model('visitor');
        $visitor_browser = $this->getBrowserType();
        $visited_page = $this->selfURL();
        $visitor_ip = $this->getUserIP();
        $visitor_refferer = $_SERVER['HTTP_USER_AGENT'];
        $kunjung=$this->visitor->getWhere(array('sessionid'=>$myse));
        if(count($kunjung)>0)
             {
               $updateArrayData = array(
               'hits'=>$kunjung[0]->hits+1
               );
               $update = $this->visitor->update($updateArrayData,array('sessionid'=>$myse));
             }
        else
        {
        $insert = $this->visitor->insert(
                  array(
                    'tgl' =>strtotime('now'),
                    'ip'  => $visitor_ip,
                    'browser' => $visitor_browser,
                    'refferer' => $visitor_refferer,
                    'page'=>$visited_page,
                    'sessionid'=>$myse,
                    'hits'=>1
                  )
              );
        }

        $view = $this->view('template');
        $view->bind('viewName', $viewName);
        $view->bind('data', array_merge($data, array()));
    }


    public function getUserIP() {
        // if( array_key_exists('HTTP_X_FORWARDED_FOR', $_SERVER) && !empty($_SERVER['HTTP_X_FORWARDED_FOR']) ) {
        //     if (strpos($_SERVER['HTTP_X_FORWARDED_FOR'], ',')>0) {
        //         $addr = explode(",",$_SERVER['HTTP_X_FORWARDED_FOR']);
        //         return trim($addr[0]);
        //     } else {
        //         return $_SERVER['HTTP_X_FORWARDED_FOR'];
        //     }
        // }
        // else {
        //     return $_SERVER['REMOTE_ADDR'];
        // }

        $ipaddress = '';
   if (getenv('HTTP_CLIENT_IP'))
       $ipaddress = getenv('HTTP_CLIENT_IP');
   else if(getenv('HTTP_X_FORWARDED_FOR'))
       $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
   else if(getenv('HTTP_X_FORWARDED'))
       $ipaddress = getenv('HTTP_X_FORWARDED');
   else if(getenv('HTTP_FORWARDED_FOR'))
       $ipaddress = getenv('HTTP_FORWARDED_FOR');
   else if(getenv('HTTP_FORWARDED'))
       $ipaddress = getenv('HTTP_FORWARDED');
   else if(getenv('REMOTE_ADDR'))
       $ipaddress = getenv('REMOTE_ADDR');
   else
       $ipaddress = 'IP Tidak Dikenali';
   return $ipaddress;
    }

public function selfURL() {
      $url =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
      return $url;
}

public function getBrowserType () {
  $agent = $_SERVER['HTTP_USER_AGENT'];
  $name = 'NA';
  if (preg_match('/MSIE/i', $agent) && !preg_match('/Opera/i', $agent)) {
      $name = 'Internet Explorer';
  } elseif (preg_match('/Firefox/i', $agent)) {
      $name = 'Mozilla Firefox';
  } elseif (preg_match('/Chrome/i', $agent)) {
      $name = 'Google Chrome';
  } elseif (preg_match('/Safari/i', $agent)) {
      $name = 'Apple Safari';
  } elseif (preg_match('/Opera/i', $agent)) {
      $name = 'Opera';
  } elseif (preg_match('/Netscape/i', $agent)) {
      $name = 'Netscape';
  }
  return $name;
}

}
?>
