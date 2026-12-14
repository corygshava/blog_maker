<?php
    require_once __DIR__.'/_controller.php';
    require_once __DIR__.'/../_classes/blog.php';

    class BlogController extends Controller{
        public function get_all(Input $input){
            $res = $this->dftres;
            $alldata = $input->all;
            $msg = "didnt even get to start";
            $out = null;

            // utils
                $update_runlog = function($wot) use (&$res){
                    $res['runlog'][] = $wot;
                };
                $update_msg = function($wot,$logit = true) use (&$msg,&$update_runlog){
                    $msg = $wot;
                    if($logit){
                        $update_runlog($wot);
                    }
                };
                $_msg = function($w,$l = true) use (&$update_msg){
                    $update_msg($w,$l);
                };
                $_rlg = function($w) use (&$update_runlog){
                    $update_runlog($w);
                };

            // ops begin
            // if($this->ili()){
            if(true){
                $res['success'] = true;
                $update_msg('starting the procedure');
                $reslt = false;

                $blogs = new Blog();
                $out = $blogs->paginate(20);
                $_msg("gotten all blogs");

                $res['result'] = $reslt;
                $res['sendme'] = $out;
                $res['message'] = $msg;
            }

            if(!self::$showlogs){
                if(array_key_exists('runlog',$res)){
                    unset($res['runlog']);
                }
            }

            return self::tojson($res);
        }
    }
?>