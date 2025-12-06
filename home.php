<?php
// -------------------------------------------------------------------------
// PASO 1: INCLUIR CONEXIÓN Y LÓGICA PHP PARA LEER PRODUCTOS
// -------------------------------------------------------------------------
require 'conexion.php'; // Asegúrate de que este archivo existe y está correcto

$panes = [];
$error_conexion = '';

// Lógica para LEER (Obtener todos los panes para la vista pública)
try {
    // Consulta la base de datos para obtener todos los productos, ordenados por nombre
    $stmt = $pdo->query("SELECT * FROM panes ORDER BY nombre ASC");
    $panes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si hay un error de conexión o consulta, lo guardamos para mostrar un mensaje
    $error_conexion = "Error al cargar los productos. Por favor, inténtalo de nuevo más tarde.";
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
    <title>Nuestra Panadería Artesanal - Sabores Frescos</title>
    <!-- Carga de Tailwind CSS desde CDN para estilos modernos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Carga de Font Awesome para iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        // Configuración de colores de Tailwind para el tema de panadería (marrón y ámbar)
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: { 
                            500: '#f59e0b',
                            600: '#d97706',
                            800: '#92400e',
                            900: '#78350f',
                        },
                        sand: '#f7f3e8', // Color beige claro para fondos
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sand text-gray-800 font-sans">

    <!-- Header / Navbar -->
    <header class="bg-amber-900 shadow-lg sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-bread-slice text-3xl text-sand"></i>
                <span class="text-3xl font-extrabold text-white tracking-tight">
                    Panadería "El Horno Dorado"
                </span>
            </div>
            <nav class="space-x-4">
                <a href="home.php" class="text-white font-medium hover:text-amber-300 transition duration-150">Inicio</a>
                <a href="#" class="text-white font-medium hover:text-amber-300 transition duration-150">Contacto</a>
                <!-- Link de ejemplo al Panel Admin (se puede ocultar en producción) -->
                <a href="#" class="text-amber-300 border border-amber-300 px-3 py-1 rounded-full text-sm hover:bg-amber-800 transition duration-150">Admin</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-cover bg-center h-96 relative" style="background-image: url('https://placehold.co/1920x400/92400e/ffffff?text=Pan+Artesanal+y+Fresco');">
        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
            <div class="text-center p-6 bg-white/20 backdrop-blur-sm rounded-xl shadow-2xl">
                <h1 class="text-5xl font-extrabold text-white mb-3 tracking-wide">
                    Hecho con Amor, Horneado a la Perfección
                </h1>
                <p class="text-xl text-amber-200">Descubre nuestros productos frescos, directamente de nuestro horno a tu mesa.</p>
            </div>
        </div>
    </section>

    <!-- Main Content: Product Grid -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-4xl font-bold text-slate-800 mb-10 text-center border-b-4 border-amber-600 inline-block mx-auto pb-2">
            Nuestros Productos Frescos
        </h2>

        <?php if (!empty($error_conexion)): ?>
            <!-- Mostrar mensaje de error de conexión si ocurre -->
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg" role="alert">
                <p class="font-bold">¡Error!</p>
                <p><?php echo $error_conexion; ?></p>
            </div>
        <?php elseif (count($panes) > 0): ?>
            <!-- Grid de Productos -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <?php foreach ($panes as $pan): ?>
                <div class="bg-white rounded-xl shadow-xl overflow-hidden transform hover:scale-[1.03] transition duration-300 border border-amber-100">
                    
                    <!-- Imagen del Producto -->
                    <div class="h-48 bg-gray-100 flex items-center justify-center overflow-hidden">
                        <img src="<?php echo htmlspecialchars($pan['imagen']); ?>" 
                             alt="Imagen de <?php echo htmlspecialchars($pan['nombre']); ?>" 
                             class="w-full h-full object-cover transition duration-300 hover:opacity-80"
                             onerror="this.onerror=null; this.src='https://placehold.co/400x300/d2b48c/8b4513?text=<?php echo urlencode($pan['nombre']); ?>';">
                    </div>

                    <div class="p-5">
                        <!-- Nombre y Precio -->
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-bold text-amber-900"><?php echo htmlspecialchars($pan['nombre']); ?></h3>
                            <span class="text-2xl font-extrabold text-amber-600">$<?php echo number_format($pan['precio'], 2); ?></span>
                        </div>
                        
                        <!-- Descripción -->
                        <p class="text-gray-500 text-sm mb-4 line-clamp-3">
                            <?php echo htmlspecialchars($pan['descripcion']); ?>
                        </p>

                        <!-- Botón de Acción -->
                        <button class="w-full bg-amber-600 text-white py-3 rounded-lg font-semibold hover:bg-amber-700 transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fa-solid fa-shopping-basket"></i> Añadir al Carrito
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Mostrar mensaje si no hay productos -->
            <div class="p-12 text-center text-gray-500 bg-white rounded-xl shadow-lg border-2 border-dashed border-gray-300">
                <i class="fa-solid fa-magnifying-glass-minus text-6xl mb-4 opacity-50"></i>
                <h3 class="text-2xl font-semibold mb-2">¡Nuestra vitrina está vacía!</h3>
                <p>Parece que no hay productos disponibles. Vuelve más tarde o contacta al administrador.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-amber-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center">
            <p>&copy; <?php echo date("Y"); ?> Panadería El Horno Dorado. Todos los derechos reservados.</p>
            <p class="text-sm mt-2 text-amber-300">Contacto: info@hornodourado.com</p>
        </div>
    </footer>
    <a href="https://wa.me/04245215679?text=Hola,%20me%20interesan%20sus%20productos%20de%20panader%C3%ADa." 
       target="_blank" 
       class="fixed bottom-4 right-4 z-50 
              bg-green-500 hover:bg-green-600 
              text-white 
              p-4 rounded-full 
              shadow-lg hover:shadow-xl 
              transition duration-300 
              transform hover:scale-110"
       aria-label="Chatear por WhatsApp">
        
        <i class="fa-brands fa-whatsapp text-3xl"></i>
    </a>

</body>
</html>
</body>
</html>