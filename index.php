<?php
// Requerir dependencias
require_once 'Inventario.php';

echo "<h2>Sistema de Gestión de Abarrotes</h2>";

// Inicializar inventario
$miInventario = new Inventario();

// Crear productos
$producto1 = new Producto(1, 'Arroz San Pedro 1kg', 25.50, 50);
$producto2 = new Producto(2, 'Leche Deslactosada 1L', 28.00, 30);
$producto3 = new Producto(3, 'Frijol Negro 1kg', 35.00, 20);

// Agregar productos al inventario
$miInventario->agregarProducto($producto1);
$miInventario->agregarProducto($producto2);
$miInventario->agregarProducto($producto3);

// Mostrar inventario
$miInventario->mostrarInventario();

// Prueba: actualizar stock
echo "<i>Actualizando stock de Arroz (llegaron 15 unidades nuevas)...</i><br><br>";
$producto1->actualizarStock(15); // +15 unidades

// Mostrar inventario actualizado
$miInventario->mostrarInventario();

// Depuración opcional: descomenta para inspeccionar variables
// echo "<h3>Depuración de variables (var_dump):</h3>";
// echo "<pre>";
// var_dump($miInventario);
// echo "</pre>";
?>