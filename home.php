<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>After Pass - La mejor vida nocturna de Argentina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --neon-green: #00ff9d;
            --neon-purple: #bd00ff;
            --neon-blue: #00b8ff;
            --neon-pink: #ff00c8;
        }
        .text-neon-green { color: var(--neon-green); }
        .text-neon-purple { color: var(--neon-purple); }
        .text-neon-blue { color: var(--neon-blue); }
        .text-neon-pink { color: var(--neon-pink); }
        .border-neon-green { border-color: var(--neon-green); }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #000000;
            color: #ffffff;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #000000 0%, #0a0a20 100%);
        }
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .chat-bubble:hover {
            background-color: #f1f1f1;
        }
        .tab-active {
            border-bottom: 3px solid #00ff9d;
            color: #00ff9d;
            font-weight: 600;
        }
        .notification-dot {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 12px;
            height: 12px;
            background-color: #ff4757;
            border-radius: 50%;
        }
    </style>
</head>
<body class="text-gray-800">
    <!-- Navigation Bar -->
    <nav class="gradient-bg text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="#" class="text-2xl font-bold">After Pass</a>
                    <div class="hidden md:flex space-x-6">
                        <a href="#" class="hover:text-gray-200 transition">Inicio</a>
                        <a href="#" class="hover:text-gray-200 transition">Eventos</a>
                        <a href="#" class="hover:text-gray-200 transition">Explorar</a>
                        <a href="#" class="hover:text-gray-200 transition">Chat</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="p-2 rounded-full hover:bg-white hover:bg-opacity-20 transition">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="notification-dot"></span>
                        </button>
                    </div>
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="#" class="text-white hover:text-gray-200 transition">Iniciar sesión</a>
                        <a href="#" class="bg-neon-green text-black font-medium px-4 py-2 rounded-full hover:bg-opacity-90 transition">Registrarse</a>
                        <div class="flex items-center space-x-2">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Profile" class="w-8 h-8 rounded-full object-cover">
                            <span class="font-medium">Juan Pérez</span>
                        </div>
                    </div>
                    <button class="md:hidden p-2">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="md:hidden bg-white shadow-lg hidden" id="mobileMenu">
        <div class="container mx-auto px-4 py-2 flex flex-col space-y-2">
            <a href="#" class="py-2 border-b border-gray-100">Inicio</a>
            <a href="#" class="py-2 border-b border-gray-100">Eventos</a>
            <a href="#" class="py-2 border-b border-gray-100">Explorar</a>
            <a href="#" class="py-2 border-b border-gray-100">Chat</a>
            <a href="#" class="py-2 border-b border-gray-100">Iniciar sesión</a>
            <a href="#" class="py-2 border-b border-gray-100 text-neon-green font-medium">Registrarse</a>
            <a href="#" class="py-2">Mi Perfil</a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        <!-- Hero Section -->
        <section class="mb-8">
            <div class="gradient-bg rounded-2xl p-6 text-white border border-gray-700">
                <h1 class="text-3xl md:text-4xl font-bold mb-4">Encuentra los mejores after parties en Argentina</h1>
                <p class="mb-6 text-lg">Descubre eventos exclusivos, conoce gente nueva y vive la noche como nunca antes.</p>
                <div class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4">
                    <button class="bg-black text-neon-green font-bold py-3 px-6 rounded-full hover:bg-gray-800 transition border border-neon-green">Explorar eventos</button>
                    <button class="bg-transparent border-2 border-neon-green text-neon-green font-bold py-3 px-6 rounded-full hover:bg-neon-green hover:bg-opacity-10 transition">Crear evento</button>
                </div>
            </div>
        </section>

        <!-- Event Categories -->
        <section class="mb-8">
            <h2 class="text-2xl font-bold mb-4">Categorías populares</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-black p-4 rounded-xl shadow-sm flex items-center space-x-3 hover:shadow-md transition cursor-pointer border border-neon-green">
                    <div class="bg-gray-900 p-3 rounded-lg">
                        <i class="fas fa-music text-neon-green"></i>
                    </div>
                    <span class="font-medium text-white">Música</span>
                </div>
                <div class="bg-black p-4 rounded-xl shadow-sm flex items-center space-x-3 hover:shadow-md transition cursor-pointer border border-neon-purple">
                    <div class="bg-gray-900 p-3 rounded-lg">
                        <i class="fas fa-cocktail text-neon-purple"></i>
                    </div>
                    <span class="font-medium text-white">Bares</span>
                </div>
                <div class="bg-black p-4 rounded-xl shadow-sm flex items-center space-x-3 hover:shadow-md transition cursor-pointer border border-neon-blue">
                    <div class="bg-gray-900 p-3 rounded-lg">
                        <i class="fas fa-utensils text-neon-blue"></i>
                    </div>
                    <span class="font-medium text-white">Gastronomía</span>
                </div>
                <div class="bg-black p-4 rounded-xl shadow-sm flex items-center space-x-3 hover:shadow-md transition cursor-pointer border border-neon-pink">
                    <div class="bg-gray-900 p-3 rounded-lg">
                        <i class="fas fa-theater-masks text-neon-pink"></i>
                    </div>
                    <span class="font-medium text-white">Arte</span>
                </div>
            </div>
        </section>

        <!-- Featured Events -->
        <section class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Eventos destacados</h2>
                <a href="#" class="text-purple-600 font-medium hover:underline">Ver todos</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Event Card 1 -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden event-card transition duration-300">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Event" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-white bg-opacity-90 px-2 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-1"></i>
                            <span>Palermo, BA</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-lg">After Party Techno</h3>
                            <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">Música</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">La mejor música electrónica con DJs internacionales en un lugar exclusivo.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-calendar-day text-gray-400"></i>
                                <span class="text-sm">Sáb 24 Jun, 23:00</span>
                            </div>
                            <button class="bg-purple-600 text-white px-4 py-1 rounded-full text-sm hover:bg-purple-700 transition">Asistiré</button>
                        </div>
                    </div>
                </div>

                <!-- Event Card 2 -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden event-card transition duration-300">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Event" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-white bg-opacity-90 px-2 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-1"></i>
                            <span>Recoleta, BA</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-lg">Noche de Cócteles</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">Bares</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Degustación de cócteles premium con mixólogos profesionales.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-calendar-day text-gray-400"></i>
                                <span class="text-sm">Vie 23 Jun, 21:00</span>
                            </div>
                            <button class="bg-purple-600 text-white px-4 py-1 rounded-full text-sm hover:bg-purple-700 transition">Asistiré</button>
                        </div>
                    </div>
                </div>

                <!-- Event Card 3 -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden event-card transition duration-300">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1497032628192-86f99bcd76bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Event" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3 bg-white bg-opacity-90 px-2 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-1"></i>
                            <span>San Telmo, BA</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-lg">Cena con Música en Vivo</h3>
                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">Gastronomía</span>
                        </div>
                        <p class="text-gray-600 text-sm mb-3">Menú degustación con show de jazz en vivo en un ambiente íntimo.</p>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-1">
                                <i class="fas fa-calendar-day text-gray-400"></i>
                                <span class="text-sm">Dom 25 Jun, 20:30</span>
                            </div>
                            <button class="bg-purple-600 text-white px-4 py-1 rounded-full text-sm hover:bg-purple-700 transition">Asistiré</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Upcoming Events -->
        <section class="mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">Próximos eventos</h2>
                <a href="#" class="text-purple-600 font-medium hover:underline">Ver todos</a>
            </div>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <!-- Event Item 1 -->
                <div class="p-4 border-b border-gray-100 flex items-center hover:bg-gray-50 transition">
                    <div class="flex-shrink-0 mr-4">
                        <div class="bg-purple-100 text-purple-800 w-12 h-12 rounded-lg flex flex-col items-center justify-center">
                            <span class="font-bold">JUN</span>
                            <span class="text-sm">26</span>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-medium">Fiesta Retro 90s</h3>
                        <p class="text-sm text-gray-600">La mejor música de los 90s en un ambiente único</p>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                        <button class="text-purple-600 hover:text-purple-800">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Event Item 2 -->
                <div class="p-4 border-b border-gray-100 flex items-center hover:bg-gray-50 transition">
                    <div class="flex-shrink-0 mr-4">
                        <div class="bg-blue-100 text-blue-800 w-12 h-12 rounded-lg flex flex-col items-center justify-center">
                            <span class="font-bold">JUN</span>
                            <span class="text-sm">28</span>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-medium">Noche de Karaoke</h3>
                        <p class="text-sm text-gray-600">Demuestra tu talento o diviértete cantando con amigos</p>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                        <button class="text-purple-600 hover:text-purple-800">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Event Item 3 -->
                <div class="p-4 flex items-center hover:bg-gray-50 transition">
                    <div class="flex-shrink-0 mr-4">
                        <div class="bg-yellow-100 text-yellow-800 w-12 h-12 rounded-lg flex flex-col items-center justify-center">
                            <span class="font-bold">JUN</span>
                            <span class="text-sm">30</span>
                        </div>
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-medium">Stand Up Comedy</h3>
                        <p class="text-sm text-gray-600">Los mejores comediantes de Argentina en un solo lugar</p>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                        <button class="text-purple-600 hover:text-purple-800">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="mb-8">
            <h2 class="text-2xl font-bold mb-4">Eventos cerca de ti</h2>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="h-64 bg-gray-200 flex items-center justify-center relative">
                    <!-- This would be replaced with actual Google Maps integration -->
                    <i class="fas fa-map-marked-alt text-4xl text-gray-400"></i>
                    <div class="absolute bottom-4 left-4 bg-white px-4 py-2 rounded-lg shadow-md">
                        <button class="text-purple-600 font-medium">Ver mapa completo</button>
                    </div>
                </div>
                <div class="p-4">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-info-circle text-purple-600"></i>
                        <span class="text-sm">Activa tu ubicación para ver eventos más cercanos</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Bottom Navigation (Mobile) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-lg border-t border-gray-200">
        <div class="flex justify-around items-center py-3">
            <a href="#" class="flex flex-col items-center text-purple-600">
                <i class="fas fa-home text-xl"></i>
                <span class="text-xs mt-1">Inicio</span>
            </a>
            <a href="#" class="flex flex-col items-center text-gray-500 hover:text-purple-600 transition">
                <i class="fas fa-search text-xl"></i>
                <span class="text-xs mt-1">Explorar</span>
            </a>
            <a href="#" class="flex flex-col items-center text-gray-500 hover:text-purple-600 transition">
                <i class="fas fa-calendar-alt text-xl"></i>
                <span class="text-xs mt-1">Eventos</span>
            </a>
            <a href="#" class="flex flex-col items-center text-gray-500 hover:text-purple-600 transition">
                <i class="fas fa-comment-dots text-xl"></i>
                <span class="text-xs mt-1">Chat</span>
            </a>
        </div>
    </div>

    <!-- Event Modal (Hidden by default) -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden" id="eventModal">
        <div class="bg-white rounded-xl max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" alt="Event" class="w-full h-48 object-cover rounded-t-xl">
                <button class="absolute top-3 right-3 bg-white bg-opacity-80 p-2 rounded-full hover:bg-opacity-100 transition" id="closeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-2xl font-bold">After Party Techno</h2>
                        <div class="flex items-center mt-1">
                            <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                            <span>Niceto Club, Palermo, BA</span>
                        </div>
                    </div>
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Música</span>
                </div>

                <div class="flex items-center space-x-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-day text-gray-400 mr-2"></i>
                        <span>Sáb 24 Jun, 23:00</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-money-bill-wave text-gray-400 mr-2"></i>
                        <span>$1500</span>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold mb-2">Descripción</h3>
                    <p class="text-gray-700">La mejor música electrónica con DJs internacionales en un lugar exclusivo. Contaremos con la presencia de DJ Snake y Martin Garrix en una noche inolvidable. Dress code: elegante sport.</p>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold mb-2">Organizador</h3>
                    <div class="flex items-center">
                        <img src="https://randomuser.me/api/portraits/men/41.jpg" alt="Organizer" class="w-10 h-10 rounded-full mr-3">
                        <div>
                            <p class="font-medium">Fiestas VIP Argentina</p>
                            <p class="text-sm text-gray-500">+15 eventos organizados</p>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="font-bold mb-2">Ubicación</h3>
                    <div class="h-40 bg-gray-200 rounded-lg flex items-center justify-center">
                        <i class="fas fa-map-marked-alt text-3xl text-gray-400"></i>
                    </div>
                    <button class="mt-2 text-purple-600 font-medium flex items-center">
                        <i class="fas fa-directions mr-2"></i>
                        <span>Cómo llegar</span>
                    </button>
                </div>

                <div class="flex space-x-3">
                    <button class="flex-1 bg-purple-600 text-white py-3 rounded-full font-bold hover:bg-purple-700 transition">Asistiré</button>
                    <button class="w-12 h-12 flex items-center justify-center bg-gray-100 rounded-full hover:bg-gray-200 transition">
                        <i class="fas fa-share-alt text-gray-600"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.querySelector('button.md\\:hidden').addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });

        // Simulate opening an event modal
        document.querySelectorAll('.event-card, .hover\\:bg-gray-50').forEach(card => {
            card.addEventListener('click', function() {
                document.getElementById('eventModal').classList.remove('hidden');
            });
        });

        // Close modal
        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('eventModal').classList.add('hidden');
        });

        // Close modal when clicking outside
        document.getElementById('eventModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
            }
        });

        // Tab functionality
        const tabs = document.querySelectorAll('.tab');
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                tabs.forEach(t => t.classList.remove('tab-active'));
                this.classList.add('tab-active');
            });
        });
    </script>
</body>
</html>
