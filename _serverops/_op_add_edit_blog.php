<?php
	require_once __DIR__.'/_classes/blog.php';
	require_once __DIR__.'/_classes/_resutils.php';

	// sleep(6);
	$blogs = new Blog();
	$res = $blogs->dftres;

	$data = file_get_contents('php://input');
	$p_data = json_decode($data, true);
	$_rlg(['post data' => $_POST]);
	$_rlg(['post gotten' => $p_data]);
	$_rlg(['all input' => $input]);
	$newcat = null;

	$_msg('adding to categories');
	$_msg('checking availability');

	$blogs->get_all();
	$g_blogs = $blogs->count();
	$is_taken = false;
	$_rlg(["blogs" => $g_blogs]);

	if($is_taken){
		$_msg('category name is taken');
	} else {
		$_msg('adding category name');
		$recid = $input['edit_id'];
		$newrec = [
			'title' => $input['blog_title'],
			'body' => $input['blog_body'],
			'xtracode' => $input['blog_code'],
			'doctype' => $input['doctype'],
		];

		if($recid !== ""){
			$myblog_cnt = $blogs->where('id','=',$recid)->count();
			
			if($myblog_cnt == 0){
				$_msg('invalid blog id');
			} else {
				$newrec['id'] = $recid;
				$blogs->update($newrec);
				$reslt = true;
				$_msg("blog entry updated");
			}
		} else {
			$_msg("blog entry added");
			$blogs->add_one($newrec);
			$reslt = true;
		}

		$newcat = $blogs->latest()->first();
		// $newcat = $newrec;
	}

	$res['sendme'] = $newcat;
	$res['result'] = $reslt;
	$res['message'] = $msg;

	echo json_encode($res);
?>