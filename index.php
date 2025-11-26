<?php
    require_once'funciones/funciones.php';
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            if (isset($_GET['id'])){
                echo json_encode(Usuarios::getUsuarioId($_GET['id']));
            }else{
                echo json_encode(Usuarios::getUsuarioAll());
            }

            break;

        case 'POST':
            $data = json_decode(file_get_contents('php://input'));
            if ($data != NULL){
                if(Usuarios::insert($data->ws_nom,$data->ws_ape, $data->ws_pas,$data->ws_sta)){
                    http_response_code(200);
                }else{
                    http_response_code(400);
                }  
            }else{
                http_response_code(400);
            }

            break;

        case 'PUT':
            $data = json_decode(file_get_contents('php://input'));
            if ($data != NULL){
                if(Usuarios::update($data->id,$data->ws_nom,$data->ws_ape, $data->ws_pas,$data->ws_sta)){
                    http_response_code(200);
                }else{
                    http_response_code(400);
                }  
            }else{
                http_response_code(400);
            }

            break;

        case 'DELETE':
            if (isset($_GET['id'])){
                if(Usuarios::delete($_GET['id'])){
                    http_response_code(200);
                }else{
                    http_response_code(400);
                }
            }else{
                http_response_code(400);
            }

            break;
        
        default:
            # code...
            break;
    }