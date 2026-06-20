@extends('layouts.app')

@section('title', 'Contact - Ham Sokhoeurn')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-5xl font-bold mb-4">Get In Touch</h1>
        <p class="text-xl text-purple-100">Let's discuss your next project or opportunity</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Email Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover border-t-4 border-purple-600">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Email</h3>
                <a href="mailto:{{ $email }}" class="text-purple-600 text-lg hover:text-purple-800 font-semibold break-all">
                    {{ $email }}
                </a>
                <p class="text-gray-600 mt-2">I'll respond within 24-48 hours</p>
            </div>

            <!-- Phone Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover border-t-4 border-purple-600">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Phone</h3>
                <a href="tel:+855877629021" class="text-purple-600 text-lg hover:text-purple-800 font-semibold">
                    +855 87762902
                </a>
                <p class="text-gray-600 mt-2">Available for calls and messages</p>
            </div>

            <!-- Location Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center card-hover border-t-4 border-purple-600">
                <div class="text-5xl text-purple-600 mb-4">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">Location</h3>
                <p class="text-purple-600 text-lg font-semibold">
                    Siem Reap, Cambodia
                </p>
                <p class="text-gray-600 mt-2">Based in Cambodia, available for remote work</p>
            </div>
        </div>

        <!-- Contact Form & Social Media -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Me a Message</h2>
                
                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-600 p-4 mb-6">
                        <h4 class="text-red-800 font-bold mb-2">Please fix the following errors:</h4>
                        <ul class="text-red-700 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-600 p-4 mb-6">
                        <p class="text-green-800 font-bold">{{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-gray-800 font-semibold mb-2">Your Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" 
                            placeholder="Enter your name"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-gray-800 font-semibold mb-2">Your Email *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" 
                            placeholder="your.email@example.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-gray-800 font-semibold mb-2">Subject *</label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" 
                            placeholder="What is this about?"
                            value="{{ old('subject') }}"
                            required
                        >
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-gray-800 font-semibold mb-2">Message *</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="6" 
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" 
                            placeholder="Tell me more about your project or inquiry..."
                            required
                        >{{ old('message') }}</textarea>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-lg font-bold flex items-center justify-center hover:shadow-lg transition"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message
                    </button>

                    <p class="text-gray-600 text-sm">
                        * Required fields. I'll get back to you as soon as possible.
                    </p>
                </form>
            </div>

            <!-- Social Media & Quick Links -->
            <div>
                <!-- Social Media -->
                <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Connect With Me</h2>
                    <p class="text-gray-700 mb-6">
                        Follow me on social media to stay updated with my latest projects and insights into web development.
                    </p>
                    
                    <div class="space-y-4">
                        <a href="https://linkedin.com/in/sokhoeurn-ham-12b013346" target="_blank" class="flex items-center bg-gradient-to-r from-blue-600 to-blue-700 text-white p-4 rounded-lg hover:shadow-lg transition">
                            <i class="fab fa-linkedin text-2xl mr-4"></i>
                            <div>
                                <p class="font-bold">LinkedIn</p>
                                <p class="text-sm text-blue-100">Connect with me professionally</p>
                            </div>
                        </a>

                        <a href="https://github.com/hamsokhoeurn3-byte" target="_blank" class="flex items-center bg-gray-800 text-white p-4 rounded-lg hover:shadow-lg transition">
                            <i class="fab fa-github text-2xl mr-4"></i>
                            <div>
                                <p class="font-bold">GitHub</p>
                                <p class="text-sm text-gray-300">View my code projects</p>
                            </div>
                        </a>

                        <a href="mailto:{{ $email }}" class="flex items-center bg-gradient-to-r from-red-600 to-red-700 text-white p-4 rounded-lg hover:shadow-lg transition">
                            <i class="fas fa-envelope text-2xl mr-4"></i>
                            <div>
                                <p class="font-bold">Email</p>
                                <p class="text-sm text-red-100">Send me a direct message</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg shadow-lg p-8 border-l-4 border-purple-600">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-clock text-purple-600 mr-3"></i>
                        Response Time
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-center">
                            <span class="w-3 h-3 bg-green-500 rounded-full mr-3"></span>
                            <span>Email: 24-48 hours</span>
                        </li>
                        <li class="flex items-center">
                            <span class="w-3 h-3 bg-green-500 rounded-full mr-3"></span>
                            <span>Phone: Same day</span>
                        </li>
                        <li class="flex items-center">
                            <span class="w-3 h-3 bg-green-500 rounded-full mr-3"></span>
                            <span>LinkedIn: 24 hours</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="bg-gray-50 py-20 px-4">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Frequently Asked Questions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    What services do you offer?
                </h3>
                <p class="text-gray-700">
                    I offer full-stack web development services including backend development with Laravel, frontend development with modern frameworks, database design, and system architecture for business applications.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    Do you take freelance projects?
                </h3>
                <p class="text-gray-700">
                    Yes! I'm available for freelance projects, contract work, and full-time opportunities. Feel free to discuss your project requirements with me.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    What's your development process?
                </h3>
                <p class="text-gray-700">
                    I follow agile methodology with clear communication, iterative development, regular updates, and quality testing to ensure optimal results.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    How much do your services cost?
                </h3>
                <p class="text-gray-700">
                    Project pricing varies based on scope, complexity, and timeline. I'm happy to provide a custom quote after discussing your specific needs.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    What's your timezone?
                </h3>
                <p class="text-gray-700">
                    I'm based in Cambodia (Indochina Time - ICT). I'm flexible with meeting times and can accommodate various timezones for your convenience.
                </p>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-8 card-hover">
                <h3 class="text-xl font-bold text-purple-600 mb-4 flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>
                    Can I see examples of your work?
                </h3>
                <p class="text-gray-700">
                    Absolutely! Check out my GitHub profile to see my projects and code. I'm also happy to discuss specific case studies relevant to your needs.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="bg-white py-16 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Ready to Start Your Project?</h2>
        <p class="text-xl text-gray-600 mb-8">
            Scroll back up and fill out the contact form, or reach me directly through any of my contact channels. I look forward to hearing from you!
        </p>
        <a href="#" onclick="document.querySelector('form').scrollIntoView({behavior: 'smooth'}); return false;" class="btn-primary bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-lg font-bold inline-flex items-center">
            Send Message Now
            <i class="fas fa-arrow-up ml-2"></i>
        </a>
    </div>
</section>
@endsection
