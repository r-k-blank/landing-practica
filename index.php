<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Practica - Pagina Principală</title>
    <!-- TailwindCSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    
    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="text-2xl font-bold text-blue-600">
                    Landing Practica
                </div>
                
                <!-- Links Desktop  -->
                <div class="hidden md:flex space-x-6">
                    <a href="#home" class="text-gray-700 hover:text-blue-600 transition">Acasă</a>
                    <a href="#beneficii" class="text-gray-700 hover:text-blue-600 transition">Beneficii</a>
                    <a href="#contact" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu  -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-2">
                <a href="#home" class="block text-gray-700 hover:text-blue-600 py-2">Acasă</a>
                <a href="#beneficii" class="block text-gray-700 hover:text-blue-600 py-2">Beneficii</a>
                <a href="#contact" class="block text-gray-700 hover:text-blue-600 py-2">Contact</a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <!-- Text Content -->
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">
                        Bine ai venit la Landing Practica!
                    </h1>
                    <p class="text-xl mb-8">
                        Descoperă soluții inovatoare pentru dezvoltarea ta profesională. 
                        Transformă-ți visele în realitate cu ajutorul nostru!
                    </p>
                    <a href="#contact" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition inline-block">
                        Contactează-ne
                    </a>
                </div>
                
                <!-- Image -->
                <div class="md:w-1/2 flex justify-center">
                    <div class="w-64 h-64 md:w-96 md:h-96 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-32 h-32 md:w-48 md:h-48 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFICII SECTION -->
    <section id="beneficii" class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-12 text-gray-800">
                De ce să ne alegi pe noi?
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-gray-800">Rapiditate</h3>
                    <p class="text-gray-600">
                        Oferim soluții rapide și eficiente pentru toate nevoile tale. 
                        Timpul tău este prețios pentru noi.
                    </p>
                </div>
                
                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-gray-800">Securitate</h3>
                    <p class="text-gray-600">
                        Datele tale sunt protejate cu cele mai noi tehnologii de securitate. 
                        Confidențialitatea ta este prioritatea noastră.
                    </p>
                </div>
                
                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-gray-800">Suport 24/7</h3>
                    <p class="text-gray-600">
                        Echipa noastră este disponibilă non-stop pentru a te ajuta. 
                        Nu ești niciodată singur cu problemele tale.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FORMULAR DE CONTACT -->
    <section id="contact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4 text-gray-800">
                Contactează-ne
            </h2>
            <p class="text-center text-gray-600 mb-12">
                Ai întrebări? Completează formularul și îți vom răspunde în cel mai scurt timp!
            </p>
            
            <form action="send.php" method="POST" class="max-w-lg mx-auto bg-gray-50 p-8 rounded-lg shadow-md">
                <!-- Câmp Nume -->
                <div class="mb-6">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Nume</label>
                    <input 
                        type="text" 
                        id="name"
                        name="name" 
                        placeholder="Numele tău" 
                        class="border border-gray-300 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        required
                    >
                </div>
                
                <!-- Câmp Email -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input 
                        type="email" 
                        id="email"
                        name="email" 
                        placeholder="email@exemplu.com" 
                        class="border border-gray-300 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        required
                    >
                </div>
                
                <!-- Câmp Mesaj -->
                <div class="mb-6">
                    <label for="message" class="block text-gray-700 font-semibold mb-2">Mesaj</label>
                    <textarea 
                        id="message"
                        name="message" 
                        placeholder="Scrie mesajul tău aici..." 
                        rows="5"
                        class="border border-gray-300 p-3 w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        required
                    ></textarea>
                </div>
                
                <!-- Buton -->
                <button 
                    type="submit" 
                    class="w-full bg-blue-600 text-white p-3 rounded-lg font-semibold hover:bg-blue-700 transition"
                >
                    Trimite Mesajul
                </button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-sm">
                        © <?php echo date('Y'); ?> Landing Practica. Toate drepturile rezervate.
                    </p>
                </div>
                
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-blue-400 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="#" class="hover:text-blue-400 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </a>
                    <a href="#" class="hover:text-blue-400 transition">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.223-.548.223l.188-2.85 5.18-4.68c.223-.198-.054-.308-.346-.11l-6.4 4.02-2.76-.918c-.6-.187-.612-.6.125-.89l10.782-4.156c.5-.176.943.11.78.89z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript pentru mobile menu -->
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>