<?php

/**
 * Clase Producto
 */
class Producto {
    // Cambiamos privados por protected para permitir acceso desde clases hijas si es necesario
    protected $id;
    protected $nombre;
    protected $precio;
    protected $cantidadEnStock;

    // Constructor
    public function __construct($id, $nombre, $precio, $cantidadEnStock) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->cantidadEnStock = $cantidadEnStock;
    }

    // Devuelve una línea con los detalles del producto
    public function mostrarDetalles() {
        return "ID: {$this->id} | Producto: {$this->nombre} | Precio: $" . number_format($this->precio, 2) . " | Stock: {$this->cantidadEnStock} unidades";
    }

    // Getters
    public function getNombre() {
        return $this->nombre;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getStock() {
        return $this->cantidadEnStock;
    }

    // Ajusta el stock sumando la cantidad indicada (puede ser negativa)
    public function actualizarStock($cantidad) {
        $this->cantidadEnStock += $cantidad;
    }
}