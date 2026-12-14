<?php
    // this class is used to process input

    class Input{
        public $all = [];

        public function __construct(){
            $data = file_get_contents('php://input');
            $p_data = json_decode($data, true);
            $getdata = $_GET == null ? [] : $_GET;
            $postdata = $_POST == null ? [] : $_POST;
            $passeddata = $p_data == null ? [] : $p_data;
            $input = [
                ...$getdata,
                ...$postdata,
                ...$passeddata,
            ];

            $this->all = $input;
        }
    }
?>