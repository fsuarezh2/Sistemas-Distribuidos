<?php
    require_once 'config/conexion.php';
    class Usuarios{
        public static function getUsuarioAll(){
            $db = new Conexion();  
            $query = 'SELECT * FROM  ws_usuarios;';
            $resutl = $db->query($query);
            $data=[];
            if ($resutl-> num_rows){
                while($row= $resutl->fetch_assoc()){
                    $data[]= [
                        'id'=>$row['id'],
                        'ws_nom'=>$row['ws_nom'],
                        'ws_ape'=>$row['ws_ape'],
                        'ws_pas'=>$row['ws_pas'],
                        'ws_sta'=>$row['ws_sta'],
                    ];
                }
                return $data;
            } 
            return $data;  
        }

        public static function getUsuarioId($id_usuario){
            $db = new Conexion();  
            $query = 'SELECT * FROM  ws_usuarios where id='.$id_usuario.';';
            $resutl = $db->query($query);
            $data=[];
            if ($resutl-> num_rows){
                while($row= $resutl->fetch_assoc()){
                    $data[]= [
                        'id'=>$row['id'],
                        'ws_nom'=>$row['ws_nom'],
                        'ws_ape'=>$row['ws_ape'],
                        'ws_pas'=>$row['ws_pas'],
                        'ws_sta'=>$row['ws_sta'],
                    ];
                }
                return $data;
            } 
            return $data;  
        }

        public static function insert($ws_nom, $ws_ape, $ws_pas, $ws_sta ){
            $db = new Conexion();  
            $query = " INSERT INTO ws_usuarios ( ws_nom, ws_ape , ws_pas , ws_sta) VALUES ( '".$ws_nom."', '".$ws_ape."','".$ws_pas."', '".$ws_sta."');";
            $db->query($query);
            if($db->affected_rows){
                return true;
            }else{
                return false;
            }

        }

        public static function update($id, $ws_nom, $ws_ape, $ws_pas, $ws_sta ){
            $db = new Conexion();  
            $query = " UPDATE ws_usuarios set ws_nom='".$ws_nom."', ws_ape='".$ws_ape."', ws_pas='".$ws_pas."', ws_sta='".$ws_sta."' WHERE id='".$id."';";
            $db->query($query);
            if($db->affected_rows){
                return true;
            }else{
                return false;
            }

        }

        public static function delete($id){
            $db = new Conexion();  
            $query = " DELETE FROM ws_usuarios WHERE id='".$id."';";
            $db->query($query);
            if($db->affected_rows){
                return true;
            }else{
                return false;
            }

        }

    }

