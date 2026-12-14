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
    }
?>