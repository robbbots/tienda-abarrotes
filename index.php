<?php
// Incluimos nuestras clases
require_once 'Inventario.php';
require_once 'Perecedero.php';
require_once 'Limpieza.php';

echo "<h2>Sistema de Gestión de Abarrotes - Versión 2.0 (Herencia)</h2>";

// Instanciamos el inventario
$miInventario = new Inventario();

// 1. Instanciamos un Producto normal (Clase Base)
$productoBase = new Producto(1, 'Frijol Negro 1kg', 35.00, 20);

// 2. Instanciamos un Producto Perecedero (Subclase)
//El último parámetro es el atributo exclusivo: la fecha de caducidad
$productoPerecedero = new Perecedero(2, 'Leche Deslactosada 1L', 28.00, 30, '2026-03-25');

// 3. Instanciamos un Producto de Limpieza (Subclase)
// El último parámetro es la advertencia
$productoLimpieza = new Limpieza(3, 'Cloro Multiusos 1L', 15.50, 40, 'Tóxico. No ingerir.');

// Agregamos todos al inventario
//El inventario los acepta a todos porque todos son o heredan de Producto.
$miInventario->agregarProducto($productoBase);
$miInventario->agregarProducto($productoPerecedero);
$miInventario->agregarProducto($productoLimpieza);

// Al mostrar el inventario, PHP llamará automáticamente al método sobrescrito
// de cada subclase.
$miInventario->mostrarInventario();

echo "<h3>--- Notificaciones del Sistema (Métodos Exclusivos) ---</h3>";

// 4. Prueba del método exclusivo de la subclase Perecedero
echo "<p>" . $productoPerecedero->verificarEstado() . "</p>";

?>