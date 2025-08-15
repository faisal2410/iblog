@extends('layouts.master')
@section('frontend_content')
 <section class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">About IBlog</h1>
            <p class="text-xl md:text-2xl max-w-3xl mx-auto">Our mission to educate and inspire the tech community</p>
        </div>
    </section>

    <!-- Breadcrumbs -->
    <div class="container mx-auto px-4 py-4">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="./index.html" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                        <span class="ml-1 md:ml-2 text-sm font-medium text-blue-600">About</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Our Story Section -->
        <div class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-12">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="md:w-1/2">
                    <img src="https://placehold.co/600x400/png" alt="Our Team" class="w-full rounded-lg shadow-md">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold mb-4 text-gray-800">Our Story</h2>
                    <p class="text-gray-700 mb-4 leading-relaxed">
                        Founded in 2025, IBlog began as a passion project by a group of tech enthusiasts who wanted to share their knowledge and insights with the world. What started as a small blog has grown into a thriving community of developers, designers, and technology professionals.
                    </p>
                    <p class="text-gray-700 mb-4 leading-relaxed">
                        Our mission is to make technology accessible to everyone by providing high-quality, practical content that helps people learn new skills, stay updated with industry trends, and solve real-world problems.
                    </p>
                    <div class="flex flex-wrap gap-4 mt-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-xl font-bold text-blue-600 mb-2">12K+</h3>
                            <p class="text-gray-600">Monthly Readers</p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-xl font-bold text-purple-600">450+</h3>
                            <p class="text-gray-600">Published Articles</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-xl font-bold text-green-600">50+</h3>
                            <p class="text-gray-600">Expert Contributors</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Values Section -->
        <div class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-12">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Our Values</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Innovation</h3>
                    <p class="text-gray-600">
                        We embrace new ideas and technologies, always looking for better ways to solve problems and share knowledge.
                    </p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hands-helping text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Community</h3>
                    <p class="text-gray-600">
                        We believe in the power of community to learn, grow, and support each other in our tech journeys.
                    </p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">Education</h3>
                    <p class="text-gray-600">
                        We're committed to making complex topics accessible and helping people at all skill levels.
                    </p>
                </div>
            </div>
        </div>

        <!-- Meet the Team -->
        <div class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-12">
            <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Meet the Team</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Team Member 1 -->
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Sarah Johnson" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold mb-1 text-gray-800">Sarah Johnson</h3>
                    <p class="text-blue-600 mb-3">Editor-in-Chief</p>
                    <p class="text-gray-600 mb-4">
                        Sarah oversees all editorial operations and ensures our content meets the highest standards.
                    </p>
                    <div class="flex justify-center space-x-3">
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold mb-1 text-gray-800">Michael Chen</h3>
                    <p class="text-blue-600 mb-3">Technical Director</p>
                    <p class="text-gray-600 mb-4">
                        Michael leads our technical content strategy and ensures accuracy in all our technical articles.
                    </p>
                    <div class="flex justify-center space-x-3">
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="text-center p-6 border border-gray-200 rounded-lg hover:shadow-md transition">
                    <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Emma Rodriguez" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold mb-1 text-gray-800">Emma Rodriguez</h3>
                    <p class="text-blue-600 mb-3">Community Manager</p>
                    <p class="text-gray-600 mb-4">
                        Emma builds and nurtures our community of readers and contributors across all platforms.
                    </p>
                    <div class="flex justify-center space-x-3">
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-gray-500 hover:text-blue-600"><i class="fab fa-github"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-8">
                <a href="#" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition">
                    View All Team Members
                </a>
            </div>
        </div>

        <!-- Join Our Community -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow-md p-8 md:p-12">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Join Our Community</h2>
                <p class="text-xl mb-8">
                    Whether you want to read, write, or both, we'd love to have you as part of our growing tech community.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="./register.html" class="bg-white text-blue-600 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">
                        Become a Contributor
                    </a>
                    <a href="#" class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-md font-medium hover:bg-white hover:text-blue-600 transition">
                        Subscribe to Newsletter
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection