@extends('layouts.app')

@section('title', 'Home - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white py-20 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1">
                <div class="w-80 h-80 bg-white rounded-lg shadow-2xl overflow-hidden">
                    <div class="w-full h-full bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
                        <i class="fas fa-user-circle text-9xl text-purple-500 opacity-50"></i>
                    </div>
                </div>
            </div>
            
            <div class="order-1 md:order-2">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 leading-tight">
                    Hi, I'm {{ $name }}
                </h1>
                <p class="text-xl md:text-2xl mb-6 text-purple-100">
                    {{ $title }}
                </p>
                <p class="text-lg mb-8 text-purple-100">
                    {{ $bio }}
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <a href="{{ route('about') }}" class="btn-primary bg-white text-purple-600 px-8 py-3 rounded-lg font-bold inline-flex items-center justify-center hover:bg-gray-100">
                        Learn More About Me
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold inline-flex items-center justify-center hover:bg-white hover:text-purple-600 transition">
                        Get In Touch
                        <i class="fas fa-envelope ml-2"></i>
                    </a>
                </div>
                
                <div class="flex gap-6">
                    <a href="https://linkedin.com/in/sokhoeurn-ham-12b013346" target="_blank" class="text-white hover:text-purple-200 text-3xl">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="https://github.com/hamsokhoeurn3-byte" target="_blank" class="text-white hover:text-purple-200 text-3xl">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="mailto:{{ $email }}" class="text-white hover:text-purple-200 text-3xl">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="bg-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center card-hover">
                <div class="text-4xl font-bold text-purple-600 mb-2">3+</div>
                <p class="text-gray-600">Years of Experience</p>
            </div>
            <div class="text-center card-hover">
                <div class="text-4xl font-bold text-purple-600 mb-2">10+</div>
                <p class="text-gray-600">Technical Skills</p>
            </div>
            <div class="text-center card-hover">
                <div class="text-4xl font-bold text-purple-600 mb-2">4</div>
                <p class="text-gray-600">Certifications</p>
            </div>
            <div class="text-center card-hover">
                <div class="text-4xl font-bold text-purple-600 mb-2">2</div>
                <p class="text-gray-600">Languages</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Skills Preview -->
<section class="section-gradient py-20 px-4">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">
            Core Competencies
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <div class="bg-white rounded-lg p-8 card-hover shadow-lg">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Backend Development</h3>
                <p class="text-gray-600 mb-4">Expertise in PHP, Laravel, Node.js, and RESTful APIs. Building scalable and secure server-side applications.</p>
                <a href="{{ route('skills') }}" class="text-purple-600 font-semibold hover:text-purple-800">
                    View Details <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="bg-white rounded-lg p-8 card-hover shadow-lg">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Frontend Development</h3>
                <p class="text-gray-600 mb-4">Proficient in HTML5, CSS3, JavaScript, Bootstrap, and modern frameworks. Creating responsive and user-friendly interfaces.</p>
                <a href="{{ route('skills') }}" class="text-purple-600 font-semibold hover:text-purple-800">
                    View Details <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="bg-white rounded-lg p-8 card-hover shadow-lg">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Database Design</h3>
                <p class="text-gray-600 mb-4">Experience with MySQL, PostgreSQL, and data modeling. Optimizing queries and ensuring data integrity.</p>
                <a href="{{ route('skills') }}" class="text-purple-600 font-semibold hover:text-purple-800">
                    View Details <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Work Together?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Let's discuss how I can help bring your ideas to life with modern web development solutions.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-lg font-bold inline-flex items-center">
            Start a Conversation
            <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>
@endsection
