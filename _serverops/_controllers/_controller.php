<?php
	require_once __DIR__.'/../_classes/input.php';

	abstract class Controller{
		public static $showlogs = true;
		public $dftres = [
			"success" => false,
			"result" => false,
			"message" => "default message",
			"sendme" => []
		];

		public static function tojson($wot) {
			return json_encode($wot,JSON_PRETTY_PRINT);
		}
		public static function commonData() {
			// useless here but why TF not include it
			return [];
		}

		public function ili(){
			// implement auth logic if i ever feel like it
			return true;
		}

		public function ReqTemplate(Input $req){
			// "borrowed" from hypernote
			$res = $this->dftres;
			$alldata = $req->all;
			$msg = "didnt even get to start";
			$out = null;

			/*
			$passed = $req->validate([
				'condition' => ['required']
			]);
			// */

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
			if($this->ili()){
				$res['success'] = true;
				$update_msg('starting the procedure');
				$reslt = false;

				$cmdt = self::commondata();
				$out = $cmdt['permissions'];
				$mdta = random_int(0,14);
				$reslt = $mdta >= 7;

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