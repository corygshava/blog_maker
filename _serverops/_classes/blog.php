<?php
    require_once __DIR__.'/_model.php';

    class Blog extends Model{
        public $fillable = [
            'title',
            'body',
            'xtracode',
            'doctype',
            'created_at',
            'updated_at',
        ];

        public function __construct(){
            $this->init('blogs');
        }
    }
?>