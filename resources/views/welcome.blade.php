{{-- Main Welcome Page Layout --}}
{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Valley Nursery School - Nurturing Young Minds in Nature's Lap</title>
    <meta name="description" content="Green Valley Nursery School - Premier early childhood education in a natural, nurturing environment. Play-based learning, experienced teachers, and a green campus. Enroll your child today!">
    <meta name="keywords" content="nursery school, preschool, early childhood education, Green Valley, play-based learning, kindergarten">
    
    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Custom CSS for animations --}}
    <style>
        :root {
            --primary-green: #2E7D32;
            --primary-green-light: #4CAF50;
            --primary-green-dark: #1B5E20;
            --accent-orange: #FF9800;
            --accent-orange-light: #FFB74D;
            --soft-green: #E8F5E9;
            --soft-orange: #FFF3E0;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .font-quicksand {
            font-family: 'Quicksand', sans-serif;
        }
        
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fade-in-down {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slide-in-left {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slide-in-right {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes pulse-gentle {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes leaf-sway {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }
        
        .animate-fade-in-up { animation: fade-in-up 1s ease-out forwards; }
        .animate-fade-in-down { animation: fade-in-down 1s ease-out forwards; }
        .animate-slide-in-left { animation: slide-in-left 1s ease-out forwards; }
        .animate-slide-in-right { animation: slide-in-right 1s ease-out forwards; }
        .animate-pulse-gentle { animation: pulse-gentle 3s ease-in-out infinite; }
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-leaf-sway { animation: leaf-sway 3s ease-in-out infinite; transform-origin: top center; }
        
        .animation-delay-100 { animation-delay: 100ms; }
        .animation-delay-200 { animation-delay: 200ms; }
        .animation-delay-300 { animation-delay: 300ms; }
        .animation-delay-400 { animation-delay: 400ms; }
        .animation-delay-500 { animation-delay: 500ms; }
        .animation-delay-600 { animation-delay: 600ms; }
        .animation-delay-700 { animation-delay: 700ms; }
        .animation-delay-800 { animation-delay: 800ms; }
        .animation-delay-1000 { animation-delay: 1000ms; }
        
        .scroll-smooth { scroll-behavior: smooth; }
        
        .bg-gradient-nature {
            background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 50%, #81C784 100%);
        }
        
        .bg-gradient-sunset {
            background: linear-gradient(135deg, #FF9800 0%, #FFB74D 50%, #FFCC80 100%);
        }
        
        .text-gradient-nature {
            background: linear-gradient(135deg, #2E7D32, #4CAF50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-leaf {
            position: absolute;
            opacity: 0.15;
            pointer-events: none;
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(46, 125, 50, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1B5E20 0%, #388E3C 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(46, 125, 50, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #F57C00 0%, #FF9800 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(255, 152, 0, 0.4);
        }
        
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #2E7D32, #4CAF50);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .program-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(46, 125, 50, 0.2);
        }
        
        .program-card .program-icon {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .program-card:hover .program-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-item {
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateX(8px);
        }
        
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            box-shadow: 0 20px 40px -10px rgba(46, 125, 50, 0.15);
        }
        
        .stat-counter {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2E7D32, #4CAF50);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        @media (max-width: 768px) {
            .stat-counter { font-size: 2.5rem; }
        }
        
        .leaf-decoration {
            position: absolute;
            opacity: 0.08;
            pointer-events: none;
        }
        
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        
        .focus-ring:focus {
            outline: none;
            ring: 2px;
            ring-offset: 2px;
            ring-color: #4CAF50;
        }
        
        /* Parallax effect */
        .parallax-bg {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        
        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    
    {{-- Livewire Styles --}}
    @livewireStyles
</head>
<body class="font-sans antialiased scroll-smooth text-gray-800">

    {{-- Navigation Header --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between h-16 md:h-20">
                {{-- Logo --}}
                <a href="#home" class="flex items-center group">
                    <div class="relative w-12 h-12 md:w-14 md:h-14 bg-gradient-nature rounded-2xl flex items-center justify-center mr-3 group-hover:rotate-3 transition-transform duration-300">
                        <i class="fas fa-seedling text-white text-2xl md:text-3xl animate-pulse-gentle"></i>
                        {{-- Floating leaves --}}
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-300 rounded-full opacity-70 animate-float" style="animation-delay: 0ms;"></div>
                        <div class="absolute -bottom-1 -left-1 w-3 h-3 bg-green-400 rounded-full opacity-70 animate-float" style="animation-delay: 1000ms;"></div>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900 text-lg md:text-xl">Green Valley</div>
                        <div class="text-xs md:text-sm text-green-600 -mt-0.5 font-quicksand font-medium">Nursery School</div>
                    </div>
                </a>
                
                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center space-x-1 md:space-x-2">
                    <a href="#home" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Home</a>
                    <a href="#about" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">About</a>
                    <a href="#programs" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Programs</a>
                    <a href="#features" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Features</a>
                    <a href="#testimonials" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Reviews</a>
                    <a href="#gallery" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Gallery</a>
                    <a href="#contact" class="nav-link text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Contact</a>
                </div>
                
                {{-- CTA Buttons --}}
                <div class="hidden md:flex items-center space-x-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-6 py-2.5 rounded-full font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-300">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-green-700 hover:text-green-800 font-semibold px-4 py-2.5 rounded-full border-2 border-green-300 hover:border-green-400 transition-all duration-300">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-secondary text-white px-6 py-2.5 rounded-full font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-300">
                                    <i class="fas fa-user-plus mr-2"></i>Enroll Now
                                </a>
                            @endif
                        @endauth
                    @else
                        <a href="#contact" class="btn-primary text-white px-6 py-2.5 rounded-full font-semibold text-sm shadow-lg hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-envelope mr-2"></i>Admissions
                        </a>
                    @endif
                </div>
                
                {{-- Mobile Menu Button --}}
                <div class="lg:hidden">
                    <button id="mobile-menu-btn" class="text-gray-700 hover:text-green-700 p-2 rounded-lg hover:bg-green-50 transition-colors" aria-label="Toggle menu">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="lg:hidden hidden bg-white border-t border-green-100 animate-fade-in-down">
            <div class="container mx-auto px-6 py-4 space-y-2">
                <a href="#home" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Home</a>
                <a href="#about" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">About</a>
                <a href="#programs" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Programs</a>
                <a href="#features" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Features</a>
                <a href="#testimonials" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Reviews</a>
                <a href="#gallery" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Gallery</a>
                <a href="#contact" class="nav-link block text-gray-700 hover:text-green-700 font-medium px-3 py-2 rounded-lg transition-colors">Contact</a>
                <div class="pt-4 border-t border-green-100 flex flex-col space-y-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary text-white px-6 py-3 rounded-full font-semibold text-center shadow-lg">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-green-700 font-semibold px-6 py-3 rounded-full border-2 border-green-300 text-center">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-secondary text-white px-6 py-3 rounded-full font-semibold text-center shadow-lg">
                                    <i class="fas fa-user-plus mr-2"></i>Enroll Now
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{-- HERO SECTION --}}
        <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-green-50 via-white to-orange-50">
            {{-- Animated Background Elements --}}
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                {{-- Floating Leaves --}}
                <div class="leaf-decoration top-10 left-5 animate-float" style="animation-delay: 0ms; animation-duration: 6s;">
                    <i class="fas fa-leaf text-green-500 text-4xl rotate-45"></i>
                </div>
                <div class="leaf-decoration top-20 right-10 animate-float" style="animation-delay: 1s; animation-duration: 7s;">
                    <i class="fas fa-seedling text-green-400 text-3xl"></i>
                </div>
                <div class="leaf-decoration top-1/2 left-3 animate-float" style="animation-delay: 2s; animation-duration: 5s;">
                    <i class="fas fa-leaf text-green-600 text-2xl rotate--45"></i>
                </div>
                <div class="leaf-decoration top-3/4 right-5 animate-float" style="animation-delay: 1.5s; animation-duration: 8s;">
                    <i class="fas fa-sprout text-green-500 text-3xl"></i>
                </div>
                <div class="leaf-decoration bottom-20 left-10 animate-float" style="animation-delay: 0.5s; animation-duration: 6.5s;">
                    <i class="fas fa-leaf text-green-400 text-4xl rotate-90"></i>
                </div>
                <div class="leaf-decoration bottom-10 right-20 animate-float" style="animation-delay: 2.5s; animation-duration: 7.5s;">
                    <i class="fas fa-seedling text-green-500 text-2xl"></i>
                </div>
                
                {{-- Decorative Circles --}}
                <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-green-200/30 rounded-full blur-3xl animate-pulse-gentle" style="animation-duration: 8s;"></div>
                <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-orange-200/30 rounded-full blur-3xl animate-pulse-gentle" style="animation-duration: 10s;"></div>
                <div class="absolute top-1/2 left-1/2 w-64 h-64 bg-green-300/20 rounded-full blur-3xl animate-pulse-gentle" style="animation-duration: 12s;"></div>
            </div>
            
            <div class="container mx-auto px-6 py-20 md:py-32 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    {{-- Hero Content --}}
                    <div class="text-center lg:text-left">
                        {{-- Badge --}}
                        <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6 animate-fade-in-up" style="animation-delay: 100ms;">
                            <i class="fas fa-award text-green-600"></i>
                            <span>Certified Early Childhood Education Excellence Award 2024</span>
                        </div>
                        
                        {{-- Main Headline --}}
                        <h1 class="font-quicksand font-bold text-4xl md:text-5xl lg:text-6xl xl:text-7xl leading-tight mb-6 animate-fade-in-up" style="animation-delay: 200ms;">
                            <span class="text-gray-900">Nurturing Young Minds</span><br>
                            <span class="text-gradient-nature">in Nature's Lap</span>
                        </h1>
                        
                        {{-- Subheadline --}}
                        <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-xl mx-auto lg:mx-0 animate-fade-in-up" style="animation-delay: 300ms;">
                            Green Valley Nursery School provides a safe, natural, and stimulating environment where children aged 1.5 to 5.5 years learn through play, exploration, and discovery.
                        </p>
                        
                        {{-- Trust Indicators --}}
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-6 mb-8 animate-fade-in-up" style="animation-delay: 400ms;">
                            <div class="flex items-center gap-2 text-green-700 bg-green-50 px-4 py-2 rounded-full">
                                <i class="fas fa-check-circle text-green-600"></i>
                                <span class="font-medium">15+ Years Excellence</span>
                            </div>
                            <div class="flex items-center gap-2 text-orange-700 bg-orange-50 px-4 py-2 rounded-full">
                                <i class="fas fa-check-circle text-orange-600"></i>
                                <span class="font-medium">500+ Happy Graduates</span>
                            </div>
                            <div class="flex items-center gap-2 text-blue-700 bg-blue-50 px-4 py-2 rounded-full">
                                <i class="fas fa-check-circle text-blue-600"></i>
                                <span class="font-medium">25+ Qualified Teachers</span>
                            </div>
                        </div>
                        
                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 animate-fade-in-up" style="animation-delay: 500ms;">
                            <a href="#contact" class="btn-primary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 group">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-user-plus"></i>
                                    Enroll Your Child
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </span>
                            </a>
                            <a href="#programs" class="btn-secondary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl transition-all duration-300">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-book-open"></i>
                                    Our Programs
                                </span>
                            </a>
                            <a href="https://wa.me/919876543210" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-full font-semibold shadow-lg transition-all duration-300 flex items-center gap-2">
                                <i class="fab fa-whatsapp text-xl"></i>
                                <span class="hidden sm:inline">WhatsApp Us</span>
                            </a>
                        </div>
                    </div>
                    
                    {{-- Hero Image / Illustration --}}
                    <div class="relative animate-fade-in-up" style="animation-delay: 600ms;">
                        <div class="relative">
                            {{-- Main Illustration Container --}}
                            <div class="relative w-full aspect-square max-w-md mx-auto">
                                {{-- Background Shape --}}
                                <div class="absolute inset-0 bg-gradient-nature rounded-3xl opacity-10 blur-2xl"></div>
                                <div class="absolute inset-0 bg-gradient-sunset rounded-3xl opacity-10 blur-2xl" style="transform: rotate(15deg);"></div>
                                
                                {{-- Illustration Image --}}
                                <div class="relative z-10 bg-white rounded-3xl shadow-2xl p-2 md:p-4 overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1543002588-bfa74002f7e0?w=800&q=80" 
                                         alt="Happy children learning at Green Valley Nursery School" 
                                         class="w-full h-96 md:h-[400px] object-cover rounded-2xl">
                                </div>
                                
                                {{-- Floating Stats --}}
                                <div class="absolute -top-4 -right-4 md:-top-6 md:-right-6 animate-float">
                                    <div class="bg-white rounded-2xl shadow-xl p-4 md:p-5 min-w-[160px]">
                                        <div class="text-3xl md:text-4xl font-bold text-gradient-nature">15+</div>
                                        <div class="text-sm text-gray-600 font-medium">Years of Excellence</div>
                                    </div>
                                </div>
                                
                                <div class="absolute -bottom-6 -left-4 md:-bottom-8 md:-left-6 animate-float" style="animation-delay: 1s;">
                                    <div class="bg-white rounded-2xl shadow-xl p-4 md:p-5 min-w-[180px]">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-child text-green-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <div class="text-2xl font-bold text-gray-900">500+</div>
                                                <div class="text-sm text-gray-600">Happy Graduates</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="absolute top-1/2 -right-8 md:-right-10 animate-float" style="animation-delay: 1.5s;">
                                    <div class="bg-white rounded-2xl shadow-xl p-4 md:p-5 min-w-[160px]">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                                                <i class="fas fa-chalkboard-teacher text-orange-600 text-xl"></i>
                                            </div>
                                            <div>
                                                <div class="text-2xl font-bold text-gray-900">25+</div>
                                                <div class="text-sm text-gray-600">Expert Teachers</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Scroll Indicator --}}
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <a href="#about" class="text-green-500 hover:text-green-600 transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
        </section>

        {{-- ABOUT SECTION --}}
        <section id="about" class="py-20 md:py-32 bg-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 w-64 h-64 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-64 h-64 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                    {{-- Image Side --}}
                    <div class="relative order-2 lg:order-1">
                        <div class="relative">
                            <div class="absolute -inset-4 bg-gradient-nature rounded-3xl opacity-10 blur-2xl"></div>
                            <div class="relative z-10 bg-white rounded-3xl shadow-2xl overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=800&q=80" 
                                     alt="Green Valley Nursery School campus with children playing" 
                                     class="w-full h-[500px] object-cover">
                                
                                {{-- Experience Badge --}}
                                <div class="absolute bottom-6 left-6 bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-5 md:p-6 min-w-[200px] animate-float">
                                    <div class="flex items-center gap-4">
                                        <div class="w-14 h-14 bg-gradient-nature rounded-xl flex items-center justify-center">
                                            <i class="fas fa-award text-white text-2xl"></i>
                                        </div>
                                        <div>
                                            <div class="text-3xl font-bold text-gray-900">15+</div>
                                            <div class="text-sm text-gray-600 font-medium">Years Experience</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Floating Elements --}}
                            <div class="absolute -top-4 -right-4 w-20 h-20 bg-green-100 rounded-full flex items-center justify-center opacity-80 animate-pulse-gentle">
                                <i class="fas fa-leaf text-green-500 text-3xl"></i>
                            </div>
                            <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center opacity-80 animate-pulse-gentle" style="animation-delay: 1s;">
                                <i class="fas fa-seedling text-orange-500 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Content Side --}}
                    <div class="order-1 lg:order-2">
                        <div class="animate-fade-in-up">
                            <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                                <i class="fas fa-info-circle text-green-600"></i>
                                <span>About Green Valley Nursery School</span>
                            </div>
                            
                            <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-6 leading-tight">
                                Where Every Child <span class="text-gradient-nature">Blossoms Naturally</span>
                            </h2>
                            
                            <div class="space-y-4 text-gray-600 leading-relaxed mb-8">
                                <p class="text-lg">
                                    Established in 2009, Green Valley Nursery School has been a beacon of excellence in early childhood education. Nestled in a lush green campus, we believe that nature is the best classroom for young minds.
                                </p>
                                <p>
                                    Our philosophy centers on the belief that children learn best through play, exploration, and meaningful interactions with their environment. We combine the Montessori method with modern early childhood education practices to create a holistic learning experience.
                                </p>
                                <p>
                                    Our dedicated team of qualified educators creates a warm, inclusive atmosphere where each child feels valued, confident, and excited to learn.
                                </p>
                            </div>
                            
                            {{-- Features Grid --}}
                            <div class="grid sm:grid-cols-2 gap-4 mb-8">
                                <div class="feature-item flex items-start gap-3 p-4 bg-green-50 rounded-2xl hover:bg-green-100 transition-all duration-300">
                                    <div class="w-10 h-10 bg-green-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-tree text-green-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Nature-Based Learning</h4>
                                        <p class="text-sm text-gray-600">Outdoor classrooms & gardens</p>
                                    </div>
                                </div>
                                <div class="feature-item flex items-start gap-3 p-4 bg-orange-50 rounded-2xl hover:bg-orange-100 transition-all duration-300">
                                    <div class="w-10 h-10 bg-orange-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-brain text-orange-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Montessori Approach</h4>
                                        <p class="text-sm text-gray-600">Child-led exploration</p>
                                    </div>
                                </div>
                                <div class="feature-item flex items-start gap-3 p-4 bg-blue-50 rounded-2xl hover:bg-blue-100 transition-all duration-300">
                                    <div class="w-10 h-10 bg-blue-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-heart text-blue-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Emotional Intelligence</h4>
                                        <p class="text-sm text-gray-600">Empathy & social skills</p>
                                    </div>
                                </div>
                                <div class="feature-item flex items-start gap-3 p-4 bg-purple-50 rounded-2xl hover:bg-purple-100 transition-all duration-300">
                                    <div class="w-10 h-10 bg-purple-200 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-music text-purple-600"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Creative Arts</h4>
                                        <p class="text-sm text-gray-600">Music, art & dance</p>
                                    </div>
                                </div>
                            </div>
                            
                            <a href="#programs" class="inline-flex items-center gap-2 btn-primary text-white px-6 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all duration-300">
                                <i class="fas fa-arrow-right"></i>
                                Explore Our Programs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- STATS SECTION --}}
        <section class="py-16 bg-gradient-nature relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">
                    <div class="animate-fade-in-up" style="animation-delay: 100ms;">
                        <div class="stat-counter mb-2" data-count="15">0</div>
                        <div class="text-white/90 font-medium text-lg">Years Excellence</div>
                    </div>
                    <div class="animate-fade-in-up" style="animation-delay: 200ms;">
                        <div class="stat-counter mb-2" data-count="500">0</div>
                        <div class="text-white/90 font-medium text-lg">Happy Graduates</div>
                    </div>
                    <div class="animate-fade-in-up" style="animation-delay: 300ms;">
                        <div class="stat-counter mb-2" data-count="25">0</div>
                        <div class="text-white/90 font-medium text-lg">Expert Teachers</div>
                    </div>
                    <div class="animate-fade-in-up" style="animation-delay: 400ms;">
                        <div class="stat-counter mb-2" data-count="8">0</div>
                        <div class="text-white/90 font-medium text-lg">Learning Spaces</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- PROGRAMS SECTION --}}
        <section id="programs" class="py-20 md:py-32 bg-gray-50 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-20 left-10 w-72 h-72 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-10 w-72 h-72 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                {{-- Section Header --}}
                <div class="text-center mb-16 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-book-open text-green-600"></i>
                        <span>Our Programs</span>
                    </div>
                    <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-4">
                        Tailored for Every <span class="text-gradient-nature">Developmental Stage</span>
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Our curriculum is designed to meet the unique developmental needs of each age group, fostering growth in cognitive, social, emotional, and physical domains.
                    </p>
                </div>
                
                {{-- Programs Grid --}}
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {{-- Program 1: Playgroup --}}
                    <article class="program-card animate-fade-in-up" style="animation-delay: 100ms;">
                        <div class="relative h-48 bg-gradient-to-br from-green-400 to-green-600">
                            <div class="absolute inset-0 bg-black/10"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-baby text-white text-6xl opacity-20"></i>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between">
                                <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">1.5 - 2.5 Years</span>
                                <span class="bg-white text-green-700 px-3 py-1 rounded-full text-sm font-medium">Playgroup</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="program-icon w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-baby text-green-600 text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-2">Playgroup</h3>
                            <p class="text-gray-600 mb-4">Gentle introduction to social settings through sensory play, music, and movement activities.</p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-green-500 text-xs"></i>Sensory exploration</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-green-500 text-xs"></i>Language development</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-green-500 text-xs"></i>Motor skills</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-green-500 text-xs"></i>Social interaction</li>
                            </ul>
                            <a href="#contact" class="inline-flex items-center gap-2 text-green-700 font-semibold hover:text-green-800 transition-colors">
                                Learn More <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </article>
                    
                    {{-- Program 2: Nursery --}}
                    <article class="program-card animate-fade-in-up" style="animation-delay: 200ms;">
                        <div class="relative h-48 bg-gradient-to-br from-blue-400 to-blue-600">
                            <div class="absolute inset-0 bg-black/10"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-seedling text-white text-6xl opacity-20"></i>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between">
                                <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">2.5 - 3.5 Years</span>
                                <span class="bg-white text-blue-700 px-3 py-1 rounded-full text-sm font-medium">Nursery</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="program-icon w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-seedling text-blue-600 text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-2">Nursery</h3>
                            <p class="text-gray-600 mb-4">Building foundations in literacy, numeracy, and social skills through structured play.</p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-blue-500 text-xs"></i>Phonics & pre-reading</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-blue-500 text-xs"></i>Number recognition</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-blue-500 text-xs"></i>Fine motor skills</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-blue-500 text-xs"></i>Creative expression</li>
                            </ul>
                            <a href="#contact" class="inline-flex items-center gap-2 text-blue-700 font-semibold hover:text-blue-800 transition-colors">
                                Learn More <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </article>
                    
                    {{-- Program 3: LKG --}}
                    <article class="program-card animate-fade-in-up" style="animation-delay: 300ms;">
                        <div class="relative h-48 bg-gradient-to-br from-orange-400 to-orange-600">
                            <div class="absolute inset-0 bg-black/10"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-book text-white text-6xl opacity-20"></i>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between">
                                <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">3.5 - 4.5 Years</span>
                                <span class="bg-white text-orange-700 px-3 py-1 rounded-full text-sm font-medium">LKG</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="program-icon w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-book text-orange-600 text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-2">Lower KG (LKG)</h3>
                            <p class="text-gray-600 mb-4">Structured academic preparation with emphasis on reading, writing, and mathematical concepts.</p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-orange-500 text-xs"></i>Reading & writing</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-orange-500 text-xs"></i>Basic mathematics</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-orange-500 text-xs"></i>Science exploration</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-orange-500 text-xs"></i>Problem solving</li>
                            </ul>
                            <a href="#contact" class="inline-flex items-center gap-2 text-orange-700 font-semibold hover:text-orange-800 transition-colors">
                                Learn More <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </article>
                    
                    {{-- Program 4: UKG --}}
                    <article class="program-card animate-fade-in-up" style="animation-delay: 400ms;">
                        <div class="relative h-48 bg-gradient-to-br from-purple-400 to-purple-600">
                            <div class="absolute inset-0 bg-black/10"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-6xl opacity-20"></i>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex justify-between">
                                <span class="bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-medium">4.5 - 5.5 Years</span>
                                <span class="bg-white text-purple-700 px-3 py-1 rounded-full text-sm font-medium">UKG</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="program-icon w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                                <i class="fas fa-graduation-cap text-purple-600 text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-2">Upper KG (UKG)</h3>
                            <p class="text-gray-600 mb-4">Comprehensive school readiness program ensuring smooth transition to primary education.</p>
                            <ul class="space-y-2 mb-6">
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-purple-500 text-xs"></i>Advanced literacy</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-purple-500 text-xs"></i>Mathematical thinking</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-purple-500 text-xs"></i>Project-based learning</li>
                                <li class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check text-purple-500 text-xs"></i>Leadership skills</li>
                            </ul>
                            <a href="#contact" class="inline-flex items-center gap-2 text-purple-700 font-semibold hover:text-purple-800 transition-colors">
                                Learn More <i class="fas fa-arrow-right text-sm"></i>
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        {{-- FEATURES SECTION --}}
        <section id="features" class="py-20 md:py-32 bg-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 w-64 h-64 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-64 h-64 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center mb-16 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-star text-green-600"></i>
                        <span>Why Choose Green Valley</span>
                    </div>
                    <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-4">
                        Excellence in Every <span class="text-gradient-nature">Detail</span>
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        From our green campus to our qualified educators, every aspect is designed for your child's optimal growth.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {{-- Feature 1 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 100ms;">
                        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-tree text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Green Campus</h3>
                        <p class="text-gray-600 leading-relaxed">2-acre lush campus with gardens, trees, and outdoor learning spaces. Children connect with nature daily through gardening, nature walks, and outdoor classrooms.</p>
                    </div>
                    
                    {{-- Feature 2 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 200ms;">
                        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-user-graduate text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Qualified Educators</h3>
                        <p class="text-gray-600 leading-relaxed">All teachers hold Montessori/ECCE certifications with 5+ years experience. Regular training ensures they stay updated with latest early childhood education practices.</p>
                    </div>
                    
                    {{-- Feature 3 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 300ms;">
                        <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-shield-alt text-orange-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Safe & Secure</h3>
                        <p class="text-gray-600 leading-relaxed">CCTV surveillance, secure entry/exit, child-safe furniture, first-aid trained staff, and strict hygiene protocols. Your child's safety is our top priority.</p>
                    </div>
                    
                    {{-- Feature 4 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 400ms;">
                        <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-utensils text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Nutritious Meals</h3>
                        <p class="text-gray-600 leading-relaxed">Fresh, organic meals prepared daily in our kitchen. Menu designed by nutritionists for growing children. Special dietary needs accommodated with care.</p>
                    </div>
                    
                    {{-- Feature 5 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 500ms;">
                        <div class="w-14 h-14 bg-pink-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-music text-pink-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Holistic Development</h3>
                        <p class="text-gray-600 leading-relaxed">Music, dance, art, yoga, and sports integrated into daily curriculum. Annual day, sports day, and cultural celebrations build confidence and creativity.</p>
                    </div>
                    
                    {{-- Feature 6 --}}
                    <div class="card-hover p-8 bg-gray-50 rounded-2xl border border-gray-100 hover:border-green-200 animate-fade-in-up" style="animation-delay: 600ms;">
                        <div class="w-14 h-14 bg-teal-100 rounded-xl flex items-center justify-center mb-5 group-hover:rotate-3 transition-transform duration-300">
                            <i class="fas fa-users text-teal-600 text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900 mb-3">Parent Partnership</h3>
                        <p class="text-gray-600 leading-relaxed">Regular parent-teacher meetings, daily updates via app, workshops, and volunteer opportunities. We believe parents are essential partners in education.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- TESTIMONIALS SECTION --}}
        <section id="testimonials" class="py-20 md:py-32 bg-gray-50 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-20 left-10 w-72 h-72 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-20 right-10 w-72 h-72 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center mb-16 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-comments text-green-600"></i>
                        <span>Parent Reviews</span>
                    </div>
                    <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-4">
                        Trusted by <span class="text-gradient-nature">500+ Families</span>
                    </h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Hear from parents who have witnessed their children's transformation at Green Valley.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-6">
                    {{-- Testimonial 1 --}}
                    <div class="testimonial-card animate-fade-in-up" style="animation-delay: 100ms;">
                        <div class="flex gap-1 mb-4">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            "Green Valley has been a blessing for our daughter. She went from shy and clingy to confident and curious. The teachers genuinely care, and the green campus is magical. She comes home excited every day!"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-female text-green-600"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Priya Sharma</div>
                                <div class="text-sm text-gray-500">Mother of Anaya (Nursery)</div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Testimonial 2 --}}
                    <div class="testimonial-card animate-fade-in-up" style="animation-delay: 200ms;">
                        <div class="flex gap-1 mb-4">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            "The Montessori approach combined with outdoor learning is exactly what we wanted. Our son learned to read at 4, but more importantly, he learned to love learning. The teachers are exceptional!"
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-male text-blue-600"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Rajesh Kumar</div>
                                <div class="text-sm text-gray-500">Father of Arjun (LKG)</div>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Testimonial 3 --}}
                    <div class="testimonial-card animate-fade-in-up" style="animation-delay: 300ms;">
                        <div class="flex gap-1 mb-4">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            "Best decision we made! The parent app keeps us updated, meals are healthy, and the annual day performance showed how confident our daughter became. Green Valley feels like a second family."
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-female text-orange-600"></i>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">Meera Patel</div>
                                <div class="text-sm text-gray-500">Mother of Kiara (UKG)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- GALLERY SECTION --}}
        <section id="gallery" class="py-20 md:py-32 bg-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 w-64 h-64 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-64 h-64 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center mb-12 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-images text-green-600"></i>
                        <span>Campus Gallery</span>
                    </div>
                    <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-4">
                        A Glimpse into Our <span class="text-gradient-nature">Green World</span>
                    </h2>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- Gallery Item 1 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 100ms;">
                        <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=600&q=80" 
                             alt="Children playing in garden" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Outdoor Play Area</span>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 2 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 200ms;">
                        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=600&q=80" 
                             alt="Classroom learning" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Bright Classrooms</span>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 3 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 300ms;">
                        <img src="https://images.unsplash.com/photo-1543002588-bfa74002f7e0?w=600&q=80" 
                             alt="Art and craft activity" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Creative Arts Studio</span>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 4 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 400ms;">
                        <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?w=600&q=80" 
                             alt="Music and movement" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Music & Movement</span>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 5 --}}
                    <div class="md:col-span-2 group relative aspect-[2/1] overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 500ms;">
                        <img src="https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=800&q=80" 
                             alt="School campus view" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <div>
                                <h3 class="text-white font-bold text-xl mb-1">Our Green Campus</h3>
                                <p class="text-white/80">2 acres of nature-inspired learning spaces</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 6 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 600ms;">
                        <img src="https://images.unsplash.com/photo-1519345182560-3f2917c472ef?w=600&q=80" 
                             alt="Library and reading corner" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Reading Corner</span>
                        </div>
                    </div>
                    
                    {{-- Gallery Item 7 --}}
                    <div class="group relative aspect-square overflow-hidden rounded-2xl shadow-lg animate-fade-in-up" style="animation-delay: 700ms;">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=600&q=80" 
                             alt="Children eating healthy meal" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <span class="text-white font-medium">Dining Hall</span>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-10 animate-fade-in-up" style="animation-delay: 800ms;">
                    <a href="#contact" class="inline-flex items-center gap-2 btn-primary text-white px-8 py-3 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all duration-300">
                        Schedule a Campus Tour <i class="fas fa-calendar-alt"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- CTA SECTION --}}
        <section class="py-20 md:py-32 bg-gradient-nature relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-white rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10 text-center">
                <div class="animate-fade-in-up max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-gift"></i>
                        <span>Limited Seats Available for 2024-25</span>
                    </div>
                    <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-white mb-6">
                        Give Your Child the <span class="text-yellow-200">Best Start</span> in Life
                    </h2>
                    <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">
                        Join the Green Valley family today. Early bird admissions open with special benefits. Don't miss the opportunity to nurture your child's potential in nature's embrace.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="#contact" class="bg-white text-green-700 px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl hover:bg-green-50 transition-all duration-300 group">
                            <span class="flex items-center gap-2">
                                <i class="fas fa-user-plus"></i>
                                Apply Now
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>
                        <a href="https://wa.me/919876543210" target="_blank" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:bg-white/10 transition-all duration-300 flex items-center gap-2">
                            <i class="fab fa-whatsapp text-xl"></i>
                            <span>Chat on WhatsApp</span>
                        </a>
                        <a href="tel:+919876543210" class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:bg-white/10 transition-all duration-300 flex items-center gap-2 hidden sm:flex">
                            <i class="fas fa-phone-alt"></i>
                            <span>Call Us</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- CONTACT SECTION --}}
        <section id="contact" class="py-20 md:py-32 bg-gray-50 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-10 left-10 w-64 h-64 bg-green-200 rounded-full blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-64 h-64 bg-orange-200 rounded-full blur-3xl"></div>
            </div>
            
            <div class="container mx-auto px-6 relative z-10">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
                    {{-- Contact Info --}}
                    <div class="animate-fade-in-up">
                        <div class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-medium mb-6">
                            <i class="fas fa-envelope text-green-600"></i>
                            <span>Get in Touch</span>
                        </div>
                        <h2 class="font-quicksand font-bold text-3xl md:text-4xl lg:text-5xl text-gray-900 mb-6">
                            Let's Start Your Child's <span class="text-gradient-nature">Journey Together</span>
                        </h2>
                        <p class="text-lg text-gray-600 mb-8">
                            Have questions? Want to schedule a visit? We'd love to hear from you. Our team is ready to help you make the best choice for your child's future.
                        </p>
                        
                        {{-- Contact Details --}}
                        <div class="space-y-6 mb-8">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Visit Our Campus</h4>
                                    <p class="text-gray-600">Green Valley Nursery School<br>123 Green Valley Road, Sector 15<br>New Delhi - 110075, India</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone-alt text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Call Us</h4>
                                    <p class="text-gray-600">+91 98765 43210<br><span class="text-sm">Mon-Fri: 8:00 AM - 4:00 PM</span></p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-orange-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Email Us</h4>
                                    <p class="text-gray-600">admissions@greenvalleynursery.com<br><span class="text-sm">info@greenvalleynursery.com</span></p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">School Hours</h4>
                                    <p class="text-gray-600">Playgroup & Nursery: 9:00 AM - 12:00 PM<br>LKG & UKG: 8:30 AM - 1:00 PM<br>Daycare: 8:00 AM - 6:00 PM</p>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Social Media --}}
                        <div class="flex gap-4">
                            <a href="#" class="w-12 h-12 bg-green-600 hover:bg-green-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                                <i class="fab fa-facebook-f text-white text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-blue-600 hover:bg-blue-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                                <i class="fab fa-instagram text-white text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-red-600 hover:bg-red-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                                <i class="fab fa-youtube text-white text-xl"></i>
                            </a>
                            <a href="https://wa.me/919876543210" target="_blank" class="w-12 h-12 bg-green-500 hover:bg-green-600 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                                <i class="fab fa-whatsapp text-white text-xl"></i>
                            </a>
                        </div>
                    </div>
                    
                    {{-- Contact Form --}}
                    <div class="animate-fade-in-up" style="animation-delay: 200ms;">
                        <div class="bg-white rounded-3xl shadow-2xl p-6 md:p-8">
                            <h3 class="font-bold text-2xl text-gray-900 mb-6">Schedule a Visit</h3>
                            <form id="contact-form" class="space-y-5" action="#" method="POST">
                                @csrf
                                <div class="grid sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="parent_name" class="block text-sm font-medium text-gray-700 mb-2">Parent's Name *</label>
                                        <input type="text" id="parent_name" name="parent_name" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50"
                                               placeholder="Your full name">
                                    </div>
                                    <div>
                                        <label for="child_name" class="block text-sm font-medium text-gray-700 mb-2">Child's Name</label>
                                        <input type="text" id="child_name" name="child_name"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50"
                                               placeholder="Child's full name">
                                    </div>
                                </div>
                                
                                <div class="grid sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                        <input type="email" id="email" name="email" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50"
                                               placeholder="your@email.com">
                                    </div>
                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                                        <input type="tel" id="phone" name="phone" required
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50"
                                               placeholder="+91 98765 43210">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="program" class="block text-sm font-medium text-gray-700 mb-2">Program of Interest *</label>
                                    <select id="program" name="program" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50 appearance-none bg-no-repeat bg-right pr-10"
                                            style="background-image: url(\"data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e\"); background-position: right 0.5rem center; background-size: 1.5em 1.5em;">
                                        <option value="">Select a program</option>
                                        <option value="playgroup">Playgroup (1.5 - 2.5 years)</option>
                                        <option value="nursery">Nursery (2.5 - 3.5 years)</option>
                                        <option value="lkg">Lower KG (3.5 - 4.5 years)</option>
                                        <option value="ukg">Upper KG (4.5 - 5.5 years)</option>
                                        <option value="daycare">Daycare (8 AM - 6 PM)</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea id="message" name="message" rows="4"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 bg-gray-50 resize-none"
                                              placeholder="Any specific questions or preferred visit date?"></textarea>
                                </div>
                                
                                <button type="submit"
                                        class="w-full btn-primary text-white py-4 rounded-xl font-semibold text-lg shadow-xl hover:shadow-2xl transition-all duration-300 group flex items-center justify-center gap-2">
                                    <i class="fas fa-paper-plane"></i>
                                    <span>Schedule Visit</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </form>
                            
                            <p class="text-center text-sm text-gray-500 mt-6">
                                By submitting, you agree to our <a href="#" class="text-green-600 hover:underline">Privacy Policy</a> and <a href="#" class="text-green-600 hover:underline">Terms of Service</a>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white py-16 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-green-500 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-orange-500 rounded-full blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                {{-- School Info --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-nature rounded-xl flex items-center justify-center mr-3">
                            <i class="fas fa-seedling text-white text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white text-xl">Green Valley</div>
                            <div class="text-sm text-green-300 -mt-1">Nursery School</div>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-6">
                        Nurturing young minds in nature's lap since 2009. Where every child blossoms through play, exploration, and love.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-green-600 hover:bg-green-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-pink-600 hover:bg-pink-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 hover:bg-red-700 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                            <i class="fab fa-youtube text-white"></i>
                        </a>
                        <a href="https://wa.me/919876543210" target="_blank" class="w-10 h-10 bg-green-500 hover:bg-green-600 rounded-xl flex items-center justify-center transition-all duration-300 group hover:scale-110">
                            <i class="fab fa-whatsapp text-white"></i>
                        </a>
                    </div>
                </div>
                
                {{-- Quick Links --}}
                <div>
                    <h3 class="font-bold text-lg text-white mb-4">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>About Us</a></li>
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>Programs</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>Features</a></li>
                        <li><a href="#gallery" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>Gallery</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-chevron-right text-xs"></i>Contact</a></li>
                    </ul>
                </div>
                
                {{-- Programs --}}
                <div>
                    <h3 class="font-bold text-lg text-white mb-4">Our Programs</h3>
                    <ul class="space-y-3">
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-baby text-xs"></i>Playgroup (1.5-2.5 yrs)</a></li>
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-seedling text-xs"></i>Nursery (2.5-3.5 yrs)</a></li>
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-book text-xs"></i>LKG (3.5-4.5 yrs)</a></li>
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-graduation-cap text-xs"></i>UKG (4.5-5.5 yrs)</a></li>
                        <li><a href="#programs" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2"><i class="fas fa-moon text-xs"></i>Daycare (8 AM-6 PM)</a></li>
                    </ul>
                </div>
                
                {{-- Contact Info --}}
                <div>
                    <h3 class="font-bold text-lg text-white mb-4">Contact Info</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-green-400 mt-1"></i>
                            <span class="text-gray-400 text-sm">123 Green Valley Road, Sector 15<br>New Delhi - 110075, India</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-phone-alt text-blue-400"></i>
                            <span class="text-gray-400 text-sm">+91 98765 43210</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-envelope text-orange-400"></i>
                            <span class="text-gray-400 text-sm">admissions@greenvalleynursery.com</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-clock text-purple-400"></i>
                            <span class="text-gray-400 text-sm">Mon-Fri: 8:00 AM - 4:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Copyright --}}
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-gray-400 text-sm text-center md:text-left">
                        © {{ date('Y') }} Green Valley Nursery School. All rights reserved.
                    </p>
                    <div class="flex items-center gap-6 text-center md:justify-end">
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Privacy Policy</a>
                        <span class="text-gray-700">|</span>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Terms of Service</a>
                        <span class="text-gray-700">|</span>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Button --}}
    <div class="fixed bottom-6 right-6 z-50 animate-fade-in-up" style="animation-delay: 1000ms;">
        <a href="https://wa.me/919876543210" target="_blank" 
           class="bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 group flex items-center justify-center"
           aria-label="Chat on WhatsApp">
            <i class="fab fa-whatsapp text-2xl group-hover:scale-110 transition-transform duration-300"></i>
            <span class="sr-only">Chat on WhatsApp</span>
        </a>
        <div class="absolute bottom-full right-0 mb-2 bg-gray-900 text-white px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
            Chat with us on WhatsApp
        </div>
    </div>

    {{-- Scroll to Top Button --}}
    <div class="fixed bottom-6 left-6 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300" id="scroll-top">
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                class="bg-green-600 hover:bg-green-700 text-white p-3 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 group"
                aria-label="Scroll to top">
            <i class="fas fa-arrow-up text-lg group-hover:-translate-y-1 transition-transform duration-300"></i>
        </button>
    </div>

    {{-- Livewire Scripts --}}
    @livewireScripts
    
    {{-- Custom JavaScript --}}
    <script>
        // Initialize variables
        let lastScroll = 0;
        const navbar = document.getElementById('navbar');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const scrollTopBtn = document.getElementById('scroll-top');
        
        // Mobile Menu Toggle
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                const icon = this.querySelector('svg');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.innerHTML = '<path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>';
                } else {
                    icon.innerHTML = '<path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>';
                }
            });
        }
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileMenu) mobileMenu.classList.add('hidden');
                if (mobileMenuBtn) {
                    const icon = mobileMenuBtn.querySelector('svg');
                    icon.innerHTML = '<path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>';
                }
            });
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = 80; // Account for fixed navbar
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Navbar background on scroll & scroll to top button
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            // Navbar styling
            if (navbar) {
                if (currentScroll > 100) {
                    navbar.classList.add('bg-white', 'shadow-md');
                    navbar.classList.remove('bg-white/95');
                } else {
                    navbar.classList.remove('bg-white', 'shadow-md');
                    navbar.classList.add('bg-white/95');
                }
            }
            
            // Scroll to top button
            if (scrollTopBtn) {
                if (currentScroll > 300) {
                    scrollTopBtn.classList.remove('opacity-0', 'invisible');
                    scrollTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    scrollTopBtn.classList.add('opacity-0', 'invisible');
                    scrollTopBtn.classList.remove('opacity-100', 'visible');
                }
            }
            
            lastScroll = currentScroll;
        });
        
        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('[data-count]');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 10);
                } else {
                    counter.innerText = target;
                }
            });
        }
        
        // Intersection Observer for counter animation
        const statsSection = document.querySelector('.bg-gradient-nature');
        if (statsSection) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            
            observer.observe(statsSection);
        }
        
        // Form submission handling
        const contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = this.querySelector('button[type="submit"]');
                const originalHTML = btn.innerHTML;
                
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
                btn.disabled = true;
                
                // Simulate form submission
                setTimeout(() => {
                    btn.innerHTML = '<i class="fas fa-check mr-2"></i>Request Sent!';
                    btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                    btn.classList.add('bg-green-500');
                    
                    // Reset form
                    this.reset();
                    
                    setTimeout(() => {
                        btn.innerHTML = originalHTML;
                        btn.disabled = false;
                        btn.classList.remove('bg-green-500');
                        btn.classList.add('bg-green-600', 'hover:bg-green-700');
                    }, 3000);
                }, 1500);
            });
        }
        
        // Add active class to nav links on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link');
        
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.clientHeight;
                if (window.pageYOffset >= sectionTop && window.pageYOffset < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
        
        // Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }
                        observer.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
        
        // Parallax effect for hero section
        const heroSection = document.getElementById('home');
        if (heroSection) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                const leaves = heroSection.querySelectorAll('.leaf-decoration');
                
                leaves.forEach((leaf, index) => {
                    const speed = 0.1 + (index * 0.05);
                    leaf.style.transform = `translateY(${scrolled * speed}px)`;
                });
            });
        }
    </script>
</body>
</html>