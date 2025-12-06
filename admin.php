<?php
// -------------------------------------------------------------------------
// PASO 1: INCLUIR CONEXIÓN Y LÓGICA PHP
// -------------------------------------------------------------------------
require 'conexion.php'; // Asegúrate de que este archivo existe y está correcto

$mensaje_estado = '';
$panes = [];

// A. Lógica para ELIMINAR un producto
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    try {
        $stmt = $pdo->prepare("DELETE FROM panes WHERE id = ?");
        $stmt->execute([$id]);
        $mensaje_estado = "success:El pan (ID: $id) ha sido eliminado correctamente.";
        header("Location: admin.php");
        exit();
    } catch (PDOException $e) {
        $mensaje_estado = "error:Error al eliminar: " . $e->getMessage();
    }
}

// B. Lógica para AGREGAR un nuevo producto
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $nombre = trim($_POST['nombre'] ?? '');
    $desc = trim($_POST['descripcion'] ?? '');
    // Asegurarse de que el precio es un número válido y positivo
    $precio = (float)($_POST['precio'] ?? 0.0);
    $imagen = trim($_POST['imagen'] ?? 'https://placehold.co/150x150/d2b48c/8b4513?text=Pan'); 

    if (empty($nombre) || $precio <= 0) {
         $mensaje_estado = "error:Nombre y Precio son campos obligatorios y válidos.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO panes (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nombre, $desc, $precio, $imagen]);
            $mensaje_estado = "success:Pan '$nombre' agregado exitosamente.";
            header("Location: admin.php"); 
            exit();
        } catch (PDOException $e) {
            $mensaje_estado = "error:Error al agregar: " . $e->getMessage();
        }
    }
}

// C. LEER (Obtener todos los panes)
try {
    $stmt = $pdo->query("SELECT * FROM panes ORDER BY id DESC");
    $panes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensaje_estado = "error:Error al cargar datos: " . $e->getMessage();
}

// -------------------------------------------------------------------------
// PASO 2: VISTA HTML/CSS MODERNA (TAILWIND)
// -------------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Panadería</title>
    <!-- Carga de Tailwind CSS desde CDN para estilos modernos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Carga de Font Awesome para iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: { // Usamos la paleta ámbar/marrón para el tema de panadería
                            500: '#f59e0b',
                            600: '#d97706',
                            800: '#92400e',
                            900: '#78350f',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="flex min-h-screen">
        <!-- Sidebar (Opcional, pero da look de Dashboard) -->
        <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-xl">
            <div class="p-6 text-center border-b border-slate-700 bg-amber-600">
                <i class="fa-solid fa-bread-slice text-3xl mb-2"></i>
                <h1 class="text-xl font-bold tracking-wider">PANADERÍA</h1>
                <p class="text-xs text-amber-100 opacity-75">Admin Panel</p>
            </div>
            <nav class="flex-1 py-6 px-3 space-y-2">
                <div class="flex items-center space-x-3 px-4 py-3 bg-slate-800 text-amber-400 rounded-lg">
                    <i class="fa-solid fa-box-open"></i>
                    <span class="font-medium">Gestión de Panes</span>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-y-auto">
            <div class="p-6 md:p-10">
                <div class="flex justify-between items-start md:items-center mb-8 gap-4">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-800">Inventario de Panes</h2>
                        <p class="text-gray-500 mt-1">Alta, Baja y Consulta de productos.</p>
                    </div>
                </div>

                <!-- Toast de Mensaje de Estado (PHP) -->
                <?php if (!empty($mensaje_estado)): 
                    list($tipo, $mensaje) = explode(':', $mensaje_estado, 2);
                    $bgColor = $tipo === 'success' ? 'bg-green-500' : 'bg-red-500';
                    $icon = $tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
                ?>
                <div id="php-toast" class="fixed top-5 right-5 z-50 p-4 rounded-lg text-white font-medium shadow-xl flex items-center gap-3 <?php echo $bgColor; ?>">
                    <i class="fa-solid <?php echo $icon; ?>"></i>
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
                <script>
                    // Ocultar el toast después de 4 segundos
                    setTimeout(() => {
                        const toast = document.getElementById('php-toast');
                        if (toast) toast.style.display = 'none';
                    }, 4000);
                </script>
                <?php endif; ?>

                <!-- Formulario para Agregar Nuevo Pan -->
                <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-amber-500 mb-8">
                    <h3 class="text-xl font-semibold mb-4 text-slate-700">Añadir Nuevo Pan</h3>
                    <form method="POST" action="admin.php" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                            <input type="text" name="nombre" placeholder="Ej: Baguette" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        </div>
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio ($)</label>
                            <input type="number" step="0.01" name="precio" placeholder="0.00" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        </div>
                         <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                            <input type="text" name="descripcion" placeholder="Descripción corta del producto" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            <button type="submit" name="crear" class="w-full bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg shadow-md transition transform hover:scale-[1.01] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-plus"></i> Guardar
                            </button>
                        </div>
                         <!-- En una implementación real, la URL de imagen sería un campo de subida de archivos -->
                         <input type="hidden" name="imagen" value="https://placehold.co/150x150/d2b48c/8b4513?text=Pan"> 
                    </form>
                </div>

                <!-- Tabla de Productos (Lectura) -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-sm uppercase tracking-wider">
                                    <th class="p-4 font-semibold border-b">Nombre</th>
                                    <th class="p-4 font-semibold border-b">Descripción</th>
                                    <th class="p-4 font-semibold border-b">Precio</th>
                                    <th class="p-4 font-semibold border-b text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody" class="divide-y divide-gray-100">
                                <?php if (count($panes) > 0): ?>
                                    <?php foreach ($panes as $pan): ?>
                                    <tr class="hover:bg-amber-50 transition">
                                        <td class="p-4 font-medium text-slate-800"><?php echo htmlspecialchars($pan['nombre']); ?></td>
                                        <td class="p-4 text-sm text-gray-600 max-w-xs truncate"><?php echo htmlspecialchars($pan['descripcion']); ?></td>
                                        <td class="p-4 font-bold text-amber-700">$<?php echo number_format($pan['precio'], 2); ?></td>
                                        <td class="p-4 text-right space-x-2">
                                            <!-- Botón de Eliminar -->
                                            <a href="admin.php?borrar=<?php echo $pan['id']; ?>" 
                                               onclick="return confirm('¿Estás seguro de ELIMINAR el pan <?php echo htmlspecialchars($pan['nombre']); ?>?');"
                                               class="text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 p-2 rounded-lg transition text-sm font-medium inline-flex items-center gap-1">
                                                <i class="fa-solid fa-trash-alt"></i> Eliminar
                                            </a>
                                            <!-- Nota: Para Editar se necesitaría otra página o un modal complejo con PHP -->
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="p-8 text-center text-gray-400">
                                            <i class="fa-solid fa-box-open text-4xl mb-3 opacity-50"></i>
                                            <p>No hay panes registrados en el inventario.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>