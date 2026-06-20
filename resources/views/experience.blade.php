@extends('layouts.app')

@section('title', 'Experience - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold mb-4">Professional Experience</h1>
        <p class="text-xl text-purple-100">Building expertise through diverse roles and responsibilities</p>
    </div>
</section>

<!-- Experience Timeline -->
<section class="py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="experience-timeline relative">
            @foreach($experiences as $exp)
                <div class="experience-item">
                    <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                        <!-- Header -->
                        <div class="mb-6">
                            <h3 class="text-3xl font-bold text-gray-800 mb-2">
                                {{ $exp['title'] }}
                            </h3>
                            <p class="text-xl text-purple-600 font-semibold mb-2">
                                {{ $exp['company'] }}
                            </p>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span class="font-semibold">{{ $exp['duration'] }}</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="text-gray-700 text-lg mb-6 pb-6 border-b">
                            {{ $exp['description'] }}
                        </p>

                        <!-- Responsibilities -->
                        <div class="mb-8">
                            <h4 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-tasks text-purple-600 mr-3"></i>
                                Key Responsibilities
                            </h4>
                            <ul class="space-y-3">
                                @foreach($exp['responsibilities'] as $responsibility)
                                    <li class="flex items-start text-gray-700">
                                        <i class="fas fa-check-circle text-purple-600 mr-3 mt-1 flex-shrink-0"></i>
                                        <span>{{ $responsibility }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Skills -->
                        <div>
                            <h4 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-star text-purple-600 mr-3"></i>
                                Skills Developed
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($exp['skills'] as $skill)
                                    <span class="skill-badge">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Career Objective -->
<section class="bg-gradient-to-br from-purple-50 to-pink-50 py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-8">Career Objective</h2>
        <div class="bg-white rounded-lg shadow-lg p-12 border-l-4 border-purple-600">
            <p class="text-lg text-gray-700 leading-relaxed mb-6">
                My objective is to become a highly skilled Full Stack Developer and Software Engineer capable of designing, developing, and managing modern enterprise applications. I am particularly interested in hospitality technology, business management systems, and digital transformation solutions that help organizations improve efficiency and customer experiences.
            </p>
            <p class="text-lg text-gray-700 leading-relaxed">
                Over the next several years, I aim to strengthen my expertise in software architecture, cloud technologies, modern frontend frameworks, and scalable backend systems while contributing to innovative projects that create measurable business value.
            </p>
        </div>
    </div>
</section>

<!-- Impact & Achievements -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Impact & Achievements</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">3+ Years Industry Experience</h3>
                <p class="text-gray-600">
                    Deep understanding of hospitality operations, guest services, and business processes that inform development decisions.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Cross-Team Collaboration</h3>
                <p class="text-gray-600">
                    Proven ability to work effectively with multiple departments and stakeholders to achieve business objectives.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover">
                <div class="text-4xl text-purple-600 mb-4">
                    <i class="fas fa-cog"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Process Optimization</h3>
                <p class="text-gray-600">
                    Actively participated in process improvement initiatives that enhanced operational efficiency and customer satisfaction.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Next Steps CTA -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Interested in Working Together?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Let's explore how my experience and skills can contribute to your project's success.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-lg font-bold inline-flex items-center">
            Get In Touch
            <i class="fas fa-envelope ml-2"></i>
        </a>
    </div>
</section>
@endsection
