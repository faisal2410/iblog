@extends('layouts.master')
@section('frontend_content')
 <!-- Page Header -->
    <section class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Contact Us</h2>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Have questions or feedback? We'd love to hear from you!</p>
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
                        <span class="ml-1 md:ml-2 text-sm font-medium text-blue-600">Contact</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
        <!-- Contact Form -->
        <main class="lg:w-2/3">
            <div class="bg-white rounded-lg shadow-md p-6 md:p-8">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Send us a message</h2>
                
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                            <input type="text" id="name" name="name" 
                                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="John Doe" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="you@example.com" required>
                        </div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <input type="text" id="subject" name="subject" 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               placeholder="What's this about?" required>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Your Message</label>
                        <textarea id="message" name="message" rows="6" 
                                  class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                  placeholder="Type your message here..." required></textarea>
                    </div>
                    
                    <div>
                        <button type="submit" 
                                class="bg-blue-600 text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 transition w-full md:w-auto">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
        </main>
        
        <!-- Sidebar -->
        <aside class="lg:w-1/3 space-y-8">
            <!-- Contact Info -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-4 text-gray-800">Contact Information</h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-map-marker-alt text-blue-600"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-medium text-gray-800">Address</h4>
                            <p class="text-gray-600">123 Tech Street, San Francisco, CA 94107</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-envelope text-blue-600"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-medium text-gray-800">Email</h4>
                            <p class="text-gray-600">contact@iblog.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-phone-alt text-blue-600"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-medium text-gray-800">Phone</h4>
                            <p class="text-gray-600">+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mt-1">
                            <i class="fas fa-clock text-blue-600"></i>
                        </div>
                        <div class="ml-3">
                            <h4 class="font-medium text-gray-800">Hours</h4>
                            <p class="text-gray-600">Monday - Friday: 9am - 5pm PST</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Social Media -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-4 text-gray-800">Connect With Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center hover:bg-blue-200 transition">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
            </div>
            
            <!-- FAQ -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-4 text-gray-800">Frequently Asked Questions</h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-800">How can I contribute to IBlog?</h4>
                        <p class="text-gray-600 text-sm mt-1">We welcome guest posts! Please email us your article pitch at submissions@iblog.com.</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">How long does it take to get a response?</h4>
                        <p class="text-gray-600 text-sm mt-1">We typically respond within 1-2 business days.</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Do you offer advertising opportunities?</h4>
                        <p class="text-gray-600 text-sm mt-1">Yes! Contact our sales team at ads@iblog.com for more information.</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection