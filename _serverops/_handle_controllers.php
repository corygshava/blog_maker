<?php
    // $rt is processed as the route in the form controller/method
    // this helps with other stuff later
    require_once __DIR__.'/_classes/reactions.php';
    require_once __DIR__.'/_classes/_resutils.php';

    $rt = isset($rt) ? $rt : '';
    $parts = explode('/',$rt);
    $_msg("started working");

    if(count($parts) < 2){
        $_msg("invalid request");
    } else {
        $con = $parts[0];
        $meth = $parts[1];
        $fyl = __DIR__."/_controllers/{$con}Controller.php";
        if(!is_file($fyl)){
            $_msg("invalid Controller");
        } else {
            require_once $fyl;
            $classname = "{$con}Controller";
            $instance = new $classname();
            $valid = method_exists($instance, $meth);

            if(!$valid){
                $_msg("invalid method");
            } else {
                $result = $instance->$meth($npt);
                echo $result;
                exit();
            }
        }
    }

    $sample = new Reaction();
    $rs = $sample->dftres;
    $rs['success'] = true;
    $rs['message'] = $msg;
    $rs['result'] = false;

    echo json_encode($rs, JSON_PRETTY_PRINT);
    exit();
?>