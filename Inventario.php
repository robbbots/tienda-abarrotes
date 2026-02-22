<?php
// Requiere la clase Producto
require_once 'Producto.php';

/**
 * Clase Inventario
 * Gestiona la lista de productos.
 */
class Inventario {
    // Lista de objetos Producto
    private $productos;

    // Inicializa el inventario vacío
    public function __construct() {
        $this->productos = [];
    }

    // Añade un Producto al inventario
    public function agregarProducto(Producto $producto) {
        $this->productos[] = $producto;
    }

    // Muestra los productos del inventario
    public function mostrarInventario() {
        if (empty($this->productos)) {
            echo "El inventario está vacío.<br>\n";
            return;
        }

        echo "<h3>--- INVENTARIO DE LA TIENDA ---</h3>\n";
        foreach ($this->productos as $producto) {
            echo $producto->mostrarDetalles() . "<br>\n";
        }
        echo "-------------------------------<br>\n";
    }
}