<?php
//Requerimos la clase base
require_once 'Producto.php';

/**
 * *Clase derivada: Perecedero
 * *Extiende de la clase Producto. Demuestra el uso de la herencia.
 */ 
class Perecedero extends Producto {
    //Atributo exclusivo de la subclase
    private $fechaCaducidad;

    /**
     * Constructor de la subclase
     */
    public function __construct($id, $nombre, $precio, $cantidadEnStock, $fechaCaducidad) {
        //Reutilizacion de codigo: Llamamos al constructor de la clase Padre (Producto)
        parent::__construct($id, $nombre, $precio, $cantidadEnStock);
        
        //Inicializamos el atributo exlcusivo
        $this->fechaCaducidad = $fechaCaducidad;
    }

    /**
     * Sobreescritura de metodos
     * *Modificamos el metodo original para incluir la fecha de caducidad
     * */
    public function verificarEstado() {
        return "El producto {$this->nombre} caduca el {$this->fechaCaducidad}. ¡Revisar de inmediato!";
    }
}
?>
    

