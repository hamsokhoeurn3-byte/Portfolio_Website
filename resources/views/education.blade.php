@extends('layouts.app')

@section('title', 'Education - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold mb-4">Education & Certifications</h1>
        <p class="text-xl text-purple-100">Continuous learning and professional development</p>
    </div>
</section>

<!-- Education Section -->
<section class="py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Academic Education</h2>
        
        @foreach($education as $edu)
            <div class="bg-white rounded-lg shadow-lg p-12 card-hover border-l-4 border-purple-600 mb-8">
                <!-- Header Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <p class="text-gray-600 uppercase text-sm font-semibold mb-2">Institution</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $edu['school'] }}</h3>
                        @if(isset($edu['location']))
                            <p class="text-gray-600 flex items-center mt-2">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                {{ $edu['location'] }}
                            </p>
                        @endif
                    </div>
                    <div>
                        <p class="text-gray-600 uppercase text-sm font-semibold mb-2">Degree/Certification</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $edu['degree'] }}</h3>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-8 pb-8 border-b">
                    <div class="flex items-center gap-4">
                        <span class="inline-block {{ $edu['status'] === 'Current' ? 'bg-blue-500' : 'bg-green-500' }} text-white px-4 py-2 rounded-lg font-semibold">
                            {{ $edu['status'] }}
                        </span>
                        <span class="text-gray-700">
                            {{ $edu['status'] === 'Current' ? 'Expected Graduation' : 'Graduated' }}: <span class="font-bold">{{ $edu['expectedGraduation'] }}</span>
                        </span>
                    </div>
                </div>

                <!-- Description -->
                @if(isset($edu['description']))
                    <div class="mb-8 pb-8 border-b">
                        <p class="text-gray-700 leading-relaxed">
                            {{ $edu['description'] }}
                        </p>
                    </div>
                @endif

                <!-- Coursework -->
                @if(isset($edu['courses']))
                    <div class="mb-8 pb-8 border-b">
                        <h4 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-book text-purple-600 mr-3"></i>
                            Relevant Coursework
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($edu['courses'] as $course)
                                <div class="flex items-center text-gray-700 bg-purple-50 p-3 rounded-lg">
                                    <i class="fas fa-check-circle text-purple-600 mr-3"></i>
                                    {{ $course }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Academic Interests -->
                @if(isset($edu['interests']))
                    <div class="mb-8 pb-8 border-b">
                        <h4 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-lightbulb text-purple-600 mr-3"></i>
                            Academic Interests
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($edu['interests'] as $interest)
                                <div class="flex items-center text-gray-700 bg-pink-50 p-3 rounded-lg">
                                    <i class="fas fa-arrow-right text-pink-600 mr-3"></i>
                                    {{ $interest }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Achievements -->
                @if(isset($edu['achievements']))
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-trophy text-purple-600 mr-3"></i>
                            Achievements
                        </h4>
                        <ul class="space-y-3">
                            @foreach($edu['achievements'] as $achievement)
                                <li class="flex items-start text-gray-700">
                                    <i class="fas fa-star text-yellow-500 mr-3 mt-1 flex-shrink-0"></i>
                                    <span>{{ $achievement }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>

<!-- Certifications Section -->
<section class="bg-gradient-to-br from-purple-50 to-pink-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Professional Certifications & Training</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($certifications as $cert)
                <div class="bg-white rounded-lg shadow-lg p-8 card-hover border-t-4 border-purple-600">
                    <div class="flex items-start mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-pink-600 rounded-lg flex items-center justify-center text-white text-2xl flex-shrink-0 mr-4">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">{{ $cert['title'] }}</h3>
                            <p class="text-purple-600 font-semibold text-sm mt-1">Professional Certification</p>
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        {{ $cert['description'] }}
                    </p>
                    
                    {{-- Show areas of development for JWOC --}}
                    @if(isset($cert['areas']))
                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                                <i class="fas fa-check-double text-purple-600 mr-2"></i>
                                Areas of Development
                            </h4>
                            <ul class="space-y-2">
                                @foreach($cert['areas'] as $area)
                                    <li class="text-gray-700 flex items-center text-sm">
                                        <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                        {{ $area }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Languages Section -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Language Proficiency</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($languages as $lang)
                <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-globe text-purple-600 text-3xl mr-4"></i>
                        {{ $lang['language'] }}
                    </h3>
                    <p class="text-lg text-purple-600 font-semibold mb-4">{{ $lang['proficiency'] }}</p>
                    
                    @if($lang['language'] === 'Khmer')
                        <div class="space-y-2">
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Fluent in reading and writing
                            </p>
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Native speaker - daily communication
                            </p>
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Cultural understanding and context
                            </p>
                        </div>
                    @else
                        <div class="space-y-2">
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Professional business communication
                            </p>
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Technical documentation and writing
                            </p>
                            <p class="text-gray-700 flex items-center">
                                <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                                Clear presentation and public speaking
                            </p>
                        </div>
                    @endif
                    
                    <!-- Proficiency Meter -->
                    <div class="mt-6">
                        <p class="text-gray-600 text-sm font-semibold mb-2">Proficiency Level</p>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-gradient-to-r from-purple-600 to-pink-600 h-3 rounded-full" style="width: {{ $lang['language'] === 'Khmer' ? '100' : '75' }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Learning & Development -->
<section class="bg-gray-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Continuous Learning</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Active Learning</h3>
                <p class="text-gray-700">
                    Continuously pursuing new courses and certifications to stay updated with industry standards and emerging technologies.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-code"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Hands-On Projects</h3>
                <p class="text-gray-700">
                    Building practical projects and applications to apply theoretical knowledge and develop real-world problem-solving skills.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Technical Reading</h3>
                <p class="text-gray-700">
                    Regularly reading technical documentation, articles, and best practices to deepen understanding and expertise.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Areas of Interest for Further Study -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Future Learning Goals</h2>
        
        <div class="bg-white rounded-lg shadow-lg p-12 border-l-4 border-purple-600">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-cloud text-purple-600 mr-3"></i>
                        Cloud Technologies
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            AWS & Azure Cloud Services
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Docker & Containerization
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Kubernetes Orchestration
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-robot text-purple-600 mr-3"></i>
                        Advanced Technologies
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            AI & Machine Learning
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Advanced System Architecture
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Microservices Design
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-mobile-alt text-purple-600 mr-3"></i>
                        Frontend Frameworks
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            React Advanced Patterns
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Vue.js Ecosystem
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Mobile Development
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-cogs text-purple-600 mr-3"></i>
                        DevOps & Tools
                    </h3>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            CI/CD Pipeline Management
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Infrastructure as Code
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            DevOps Practices
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Impressed by My Learning Journey?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Let's connect and explore how my education and certifications can add value to your projects.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-lg font-bold inline-flex items-center">
            Get In Touch
            <i class="fas fa-envelope ml-2"></i>
        </a>
    </div>
</section>
@endsection
