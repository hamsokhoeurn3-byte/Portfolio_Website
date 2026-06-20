@extends('layouts.app')

@section('title', 'About - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold mb-4">About Me</h1>
        <p class="text-xl text-purple-100">Getting to know who I am and what drives my passion for technology</p>
    </div>
</section>

<!-- About Content -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Professional Summary -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold mb-8 text-center">Professional Summary</h2>
            <div class="bg-white rounded-lg shadow-lg p-12">
                <p class="text-lg text-gray-700 leading-relaxed mb-6">
                    {{ $summary }}
                </p>
                <p class="text-lg text-gray-700 leading-relaxed">
                    My professional background includes over three years of experience in hospitality operations and system support, as well as one year of customer service experience. These roles have strengthened my communication, problem-solving, and analytical thinking abilities while providing valuable insights into business operations, guest services, and organizational workflows.
                </p>
            </div>
        </div>

        <!-- About Text -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold mb-8 text-center">My Journey</h2>
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-12 border-l-4 border-purple-600">
                @foreach(explode("\n\n", $aboutText) as $paragraph)
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ trim($paragraph) }}
                    </p>
                @endforeach
            </div>
        </div>

        <!-- Interest Areas -->
        <div class="mb-16">
            <h2 class="text-4xl font-bold mb-8 text-center">Areas of Interest</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($interest_areas as $area)
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover border-l-4 border-purple-600">
                        <div class="flex items-start">
                            <div class="text-purple-600 text-2xl mr-4 mt-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $area }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Motto Section -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg p-12 text-center">
            <h3 class="text-2xl font-bold mb-4">My Personal Motto</h3>
            <p class="text-3xl font-bold italic">
                "{{ $motto }}"
            </p>
        </div>
    </div>
</section>

<!-- Skills Highlight -->
<section class="bg-gray-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold mb-12 text-center">Key Strengths</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-4">
                    <i class="fas fa-code mr-3"></i>Technical Excellence
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Full Stack Web Development
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Modern Backend Frameworks
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Responsive Web Design
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Database Architecture
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-4">
                    <i class="fas fa-briefcase mr-3"></i>Business Acumen
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Industry Operations Knowledge
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        System Analysis & Design
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Process Improvement
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Customer Experience Focus
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-4">
                    <i class="fas fa-users mr-3"></i>Soft Skills
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Problem Solving
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Team Collaboration
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Clear Communication
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Adaptability
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-2xl font-bold text-purple-600 mb-4">
                    <i class="fas fa-lightbulb mr-3"></i>Innovation
                </h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Creative Problem Solving
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Continuous Learning
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Technology Exploration
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-arrow-right text-purple-600 mr-3"></i>
                        Digital Transformation Focus
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Want to Learn More?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Check out my experience, skills, and education to get a complete picture of my professional journey.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('experience') }}" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-lg font-bold inline-flex items-center justify-center">
                View Experience
                <i class="fas fa-briefcase ml-2"></i>
            </a>
            <a href="{{ route('skills') }}" class="border-2 border-purple-600 text-purple-600 px-8 py-3 rounded-lg font-bold inline-flex items-center justify-center hover:bg-purple-600 hover:text-white transition">
                Explore Skills
                <i class="fas fa-code ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endsection
