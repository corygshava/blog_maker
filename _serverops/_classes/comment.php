<?php
	require_once __DIR__.'/_model.php';

	class Comment extends Model{
		public $fillable = [
			'alias',
			'comment',
		];

		public function __construct(){
			$this->init('comments');
		}
	}
?>
