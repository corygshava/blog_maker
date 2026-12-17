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
				$search = $alldata['search'];

				if($search != null){
					$bl_1 = (clone $blogs);
					$bl_2 = (clone $blogs);
					$arr = $bl_1->get_all(true)->where('title','like',$search)->get();
					$arr2 = $bl_2->get_all(true)->where('body','like',$search)->get();
					$allnew = [...$arr, ...$arr2];
					$blogs2 = (clone $blogs);
					$out = $blogs2->setdata($allnew)->latest()->set_use_as_is(true)->paginate(20);
					$_rlg([
						'titles found' => $arr,
						'blog body found' => $arr2,
						'parsed_stuff' => $allnew,
						// 'blogs2' => $blogs2,
						// 'con1' => $bl_1,
						// 'con2' => $bl_2,
					]);
				} else {
					$out = $blogs->latest()->paginate(20);
				}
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

		public function get_all_stats(Input $input){
			$res = $this->dftres;
			$alldata = $input->all;
			$msg = "didnt even get to start";
			$out = null;

			$rr = [
				"icon" => "fa fa-chevron-up",
				"valtype" => "number",
				"value" => "test stat",
				"label" => "test stat",
				"pluralize" => false,
			];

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
				$stat = function($obj) use ($rr){
					return [
						...$rr,
						...$obj
					];
				};

			// ops begin
			// if($this->ili()){
			if(true){
				$res['success'] = true;
				$update_msg('starting the procedure');
				$reslt = true;
				$out = [];

				$blogs = new Blog();
				$outcount = $blogs->get_all(true)->count();
				$st = $stat([
					"value" => $outcount,
					"label" => "blog",
					"pluralize" => true,
				]);
				$out[] = $st;

				$outcount = (clone $blogs)->where('xtracode','<>',"")->count();
				$st = $stat([
					"value" => $outcount,
					"label" => "with scripts"
				]);
				$out[] = $st;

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

		public function delete(Input $input){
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

			$good = isset($alldata['recid']);

			// ops begin
			if($this->ili() && $good){
				$rid = $alldata['recid'];
				$res['success'] = true;
				$_msg('checking input');
				$_rlg(["input" => $alldata]);
				$reslt = false;

				$recs = new Blog();
				$rec = $recs->get_all(true)->where('id','=',$rid)->delete();

				// $cmdt = self::commondata();
				$out = true;
				$reslt = true;

				// $mdta = random_int(0,14);
				// $reslt = $mdta >= 7;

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