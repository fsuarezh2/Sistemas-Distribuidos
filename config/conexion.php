<?php

    class Conexion extends Mysqli{
        function __construct(){
            parent::__construct('192.168.1.172','fernando','2303','sd_2025');
            $this->connect_error == NULL ? 'Conexion exitosa a la BD' : die('Error al conectar a la BD');
        }

    }