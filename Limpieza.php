<?php
require_once 'Producto.php';

/**
 * *Clase Derivada: Limpieza
 * Extiende de la clase Producto.
 */
class Limpieza extends Producto {
    private $advertenciaToxica;

    public function __construct($id, $nombre, $precio, $cantidadEnStock, $advertenciaToxica) {
        // Reutilizamos el constructor padre
        parent::__construct($id, $nombre, $precio, $cantidadEnStock);
        $this->advertenciaToxica = $advertenciaToxica;
    }

    //Sobreescribimos el metodo
    public function mostrarDetalles() {
        return parent::mostrarDetalles() . " | Advertencia: {$this->advertenciaToxica}";
    }
}
?>


