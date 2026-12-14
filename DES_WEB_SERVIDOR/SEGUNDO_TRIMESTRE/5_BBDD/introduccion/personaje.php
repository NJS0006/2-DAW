<?php

    // CLASE PERSONAJE: El molde con el que crearemos los personajes del juego
    // Este fichero define SOLO la clase y lo usaremos en el siguiente fichero para crear los objetos
    
    class Personaje{
        
        // PROPIEDADES: Los datos que tendra cada personaje
        public string $nombre;
        public int $vida;
        public int $ataque;

        // CONSTANTES DE CLASE: un valor fijjo que e sigual para TODOS los personajes
        const VIDA_MAXIMA = 100;

        // CONSTRUCTORES: Se ejecuta automaticamente al hacer new
        public function __construct($nombre, $ataque){

            // "$this->" El objeto que estoy creando 
            $this->nombre = $nombre;
            $this->ataque = $ataque;
            $this->vida = self::VIDA_MAXIMA; // PARA ACCEDER A UNA CONSTANTE SE UTILIZA `self::` (si, dos puntos)

        }

        // METODO QUE DEVUELVE UN VALOR

        public function EstaVivo(){
            return $this->vida > 0;
        }

        // ESTE METODO CAMBIA UNA PROPIEDAD DEL PROPIO OBJETO
        public function recibirTortas($daño){
            return $this->vida = $this->vida - $daño;

            if($this->vida < 0){
                $this->vida = 0;
            }
        }

        // METODO QUE RECIBE OTRO OBJETO Y LLAMA A UNO DE SUS METODOS
        public function atacar($enemigo){
            $daño = rand(1, $this->ataque); //Daño aleatorio entre 1 y el ataque del bicho
            $enemigo->recibirTortas($daño);
            return $this->nombre . " tortea a " . $enemigo->nombre . " y le quita " . $daño . " de vida ";
        }
    
    }