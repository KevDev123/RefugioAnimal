<?php
    class Bases{
        //manejar direccion de la carpeta raiz en el servidor

        //Dirección de servidor apache
        private static $servers = 'http://localhost';
        //puerto de comunicacion de apache / dejar vacio si es 80
        private static $ports = '8666';
        //Nombre de la carpeta raiz del proyecto
        private static $folder = 'AnimalSociety/';
        //Nombre de la carpeta de recursos
        private static $files = 'Content';
        //Identificador donde se construira la url
        private static $dirs;

        //Funcion para construir la url y manejarla interna en esta clase
        private static function dirAssigned(){

            //Asignar direccion de servidor del sitio
            self::$dirs = self:: $servers;

            //Validar si se personalizó el puerto (debe quedar vacio si es 80)
            if (self::$ports != ''){
                //Direccion del servidor más puerto
                self::$dirs .= ':' . self::$ports . '/';
            }else{
                //Direccion más barra diagonal cuando el puerto es 80
                self::$dirs .= '/';
            }

            //Agregar la carpeta raíz del proyecto
            self::$dirs .= self::$folder;

            //Devolver la url construida

            return self::$dirs;
        }

        //Función para acceder a los archivos css
        public static function styleBuilds(){
            $direct = self::dirAssigned() . self::$files . '/css/bootstrap.min.css';
            echo $direct;
        }

        //Función para acceder a los archivos js
        public static function sciptBuilds(){
            $direct = self::dirAssigned() . self::$files . '/js/bootstrap.bundle.min.js';
            echo $direct;
        }

        //Función para acceder a los archivos icons
        public static function iconsBuilds(){
            $direct = self::dirAssigned() . self::$files . '/icon/icofont.min.css';
            echo $direct;
        }

        //Función para llamar imagenes de manera dinámica
        public static function makeImage($file){
            $direct = self::dirAssigned() . self::$files . '/img/' . $file;
            echo $direct;
        }

    }
?>