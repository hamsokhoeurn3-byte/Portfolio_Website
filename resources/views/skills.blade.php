@extends('layouts.app')

@section('title', 'Skills - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold mb-4">Technical Skills</h1>
        <p class="text-xl text-purple-100">A comprehensive overview of my technical competencies and expertise</p>
    </div>
</section>

<!-- Skills Categories -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        @foreach($skillCategories as $index => $category)
            <div class="mb-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 pb-4 border-b-2 border-purple-600 flex items-center">
                    <span class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full flex items-center justify-center mr-4 text-xl font-bold">
                        {{ $index + 1 }}
                    </span>
                    {{ $category['category'] }}
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    @foreach($category['skills'] as $skill)
                        <div class="bg-white rounded-lg shadow-md p-6 card-hover border-l-4 border-purple-600">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $skill }}</h3>
                                <i class="fas fa-check-circle text-purple-600 text-2xl"></i>
                            </div>
                            <div class="mt-4 bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-purple-600 to-pink-600 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Skill Matrix Visualization -->
<section class="bg-gradient-to-br from-purple-50 to-pink-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Skill Proficiency Overview</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Expert Level -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center text-white text-2xl mr-4">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Expert Level</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-purple-600 rounded-full mr-3"></span>
                        PHP & Laravel
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-purple-600 rounded-full mr-3"></span>
                        MySQL & PostgreSQL
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-purple-600 rounded-full mr-3"></span>
                        HTML5 & CSS3
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-purple-600 rounded-full mr-3"></span>
                        Git & GitHub
                    </li>
                </ul>
            </div>

            <!-- Advanced Level -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-pink-600 rounded-full flex items-center justify-center text-white text-2xl mr-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Advanced Level</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-pink-600 rounded-full mr-3"></span>
                        JavaScript
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-pink-600 rounded-full mr-3"></span>
                        Bootstrap & Tailwind
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-pink-600 rounded-full mr-3"></span>
                        REST APIs
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-pink-600 rounded-full mr-3"></span>
                        System Analysis
                    </li>
                </ul>
            </div>

            <!-- Proficient Level -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-indigo-600 rounded-full flex items-center justify-center text-white text-2xl mr-4">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800">Proficient Level</h3>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full mr-3"></span>
                        Next.js
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full mr-3"></span>
                        Node.js
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full mr-3"></span>
                        Figma & UI Design
                    </li>
                    <li class="flex items-center text-gray-700">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full mr-3"></span>
                        Network Fundamentals
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Technology Stack -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">My Technology Stack</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @php
                $technologies = [
                    ['name' => 'PHP', 'icon' => 'fab fa-php', 'color' => 'from-purple-600 to-purple-700'],
                    ['name' => 'Laravel', 'icon' => 'fas fa-terminal', 'color' => 'from-red-600 to-red-700'],
                    ['name' => 'JavaScript', 'icon' => 'fab fa-js', 'color' => 'from-yellow-600 to-yellow-700'],
                    ['name' => 'HTML5', 'icon' => 'fab fa-html5', 'color' => 'from-orange-600 to-orange-700'],
                    ['name' => 'CSS3', 'icon' => 'fab fa-css3', 'color' => 'from-blue-600 to-blue-700'],
                    ['name' => 'MySQL', 'icon' => 'fas fa-database', 'color' => 'from-indigo-600 to-indigo-700'],
                    ['name' => 'Git', 'icon' => 'fab fa-git', 'color' => 'from-orange-700 to-orange-800'],
                    ['name' => 'Bootstrap', 'icon' => 'fab fa-bootstrap', 'color' => 'from-purple-700 to-purple-800'],
                    ['name' => 'Next.js', 'icon' => 'fas fa-layer-group', 'color' => 'from-gray-800 to-gray-900'],
                ];
            @endphp
            
            @foreach($technologies as $tech)
                <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                    <div class="bg-gradient-to-br {{ $tech['color'] }} text-white w-20 h-20 rounded-lg flex items-center justify-center mx-auto mb-4 text-4xl">
                        <i class="{{ $tech['icon'] }}"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $tech['name'] }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Soft Skills -->
<section class="bg-gray-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Soft Skills & Competencies</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-6 flex items-center">
                    <i class="fas fa-lightbulb mr-3"></i>Problem Solving
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    Strong analytical and critical thinking skills. Able to break down complex problems into manageable solutions and implement effective fixes.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-6 flex items-center">
                    <i class="fas fa-users mr-3"></i>Team Collaboration
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    Excellent interpersonal skills with proven ability to work effectively with cross-functional teams and departments.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-6 flex items-center">
                    <i class="fas fa-comments mr-3"></i>Communication
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    Clear communicator able to explain technical concepts to non-technical stakeholders. Fluent in English and Khmer.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-6 flex items-center">
                    <i class="fas fa-graduation-cap mr-3"></i>Continuous Learning
                </h3>
                <p class="text-gray-700 leading-relaxed">
                    Passionate about learning new technologies and staying updated with industry trends and best practices.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Tools & Development Environment -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Development Tools & Environment</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 border-l-4 border-purple-600">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">IDE & Editors</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Visual Studio Code
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        PhpStorm
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Figma
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 border-l-4 border-purple-600">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Version Control</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Git
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        GitHub
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        GitLab
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 border-l-4 border-purple-600">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Testing & API Tools</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Postman
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Insomnia
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Chrome DevTools
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 border-l-4 border-purple-600">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Development Environment</h3>
                <ul class="space-y-3">
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        XAMPP / WAMP
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Composer
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                        Node.js / NPM
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Use These Skills?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Let's discuss how my skills and expertise can help solve your next project challenge.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-lg font-bold inline-flex items-center">
            Get In Touch
            <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>
@endsection
