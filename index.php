<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('home'); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
        .hero-bg {
            background: linear-gradient(rgba(30, 64, 175, 0.85), rgba(30, 64, 175, 0.75)), url('images/carousel1.jpg');
            background-size: cover;
            height:550px;
            background-position: center;
        }
        .feature-bg {
            background: linear-gradient(rgba(202, 205, 218, 0.75), rgba(35, 56, 143, 0.9)), url('');
            background-size: cover;
            background-position: center;
        }
        .portals-bg {
            background: linear-gradient(rgba(140, 173, 216, 0.9), rgba(9, 57, 119, 0.9)), url('images/classroo');
            background-size: cover;
            background-position: center;
        }
        .testimonials-bg {
            background: linear-gradient(rgba(161, 163, 255, 0.9), rgba(217, 227, 247, 0.9)), url('');
            background-size: cover;
            background-position: center;
        }
        .cta-bg {
            background: linear-gradient(rgba(30, 64, 175, 0.85), rgba(30, 64, 175, 0.85)), url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
        }
        .contact-bg {
            background: linear-gradient(rgba(248, 250, 252, 0.9), rgba(248, 250, 252, 0.9)), url('https://images.unsplash.com/photo-1565688534245-05d6b5be184a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .portal-card {
            transition: all 0.3s ease;
        }
        .portal-card:hover {
            transform: scale(1.03);
        }
        .btn-primary {
            background-color: #2563eb;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: white;
            color: #2563eb;
            border: 2px solid #2563eb;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #f0f7ff;
        }
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background-color: #2563eb;
            border-radius: 2px;
        }
        .contact-info {
            background-color: #f0f7ff;
            border-radius: 12px;
            padding: 24px;
        }
        .testimonial-card {
            background-color: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .image-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .image-card:hover {
            transform: scale(1.02);
        }
    </style>
    <link rel="icon" type="image/x-icon" href="images/bright-future-logo.png">
</head>
<body>
    <!-- Header -->
    <header class="sticky top-0 bg-white shadow-sm z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-10 w-auto">
                <div>
                    <h1 class="text-xl font-bold text-blue-700">BRIGHT FUTURE</h1>
                    <p class="text-xs text-gray-500">by BLAZONE</p>
                </div>
                
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-6">
                <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Home</a>
                <a href="features.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Features</a>
                <a href="pricing.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Pricing</a>
                <a href="contact.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Contact</a>
            </nav>
            
            <div class="flex items-center space-x-4">
                <a href="login.php" class="btn-primary">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <button id="mobile-menu-btn" class="md:hidden text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white py-4 border-t">
            <nav class="flex flex-col space-y-3 px-4">
                <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium py-2">Home</a>
                <a href="features.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium py-2">Features</a>
                <a href="pricing.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium py-2">Pricing</a>
                <a href="contact.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium py-2">Contact</a>
                <a href="login.php" class="btn-primary text-center">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-bg text-white py-16 md:py-24">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Bright Future School Management System</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Simplify school administration with our powerful, easy-to-use platform designed for African educational institutions.</p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="#contactForm" class="btn-primary bg-white text-blue-700 hover:bg-gray-100">Start Free Trial</a>
                <a href="#features" class="btn-primary bg-white text-blue-700 hover:bg-gray-100">Explore Features</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 feature-bg">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 section-title">Key Features</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Student Management</h3>
                    <p class="text-gray-600">Easily manage student records, enrollment, and academic progress in one centralized system.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chalkboard-teacher text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Teacher Portal</h3>
                    <p class="text-gray-600">Empower teachers with tools for attendance, grading, and communication with students and parents.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-graduation-cap text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Academic Tracking</h3>
                    <p class="text-gray-600">Monitor student performance, generate reports, and identify areas for improvement.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-comments text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Communication Tools</h3>
                    <p class="text-gray-600">Connect teachers, students, and parents with integrated messaging and announcement systems.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-red-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Analytics & Reports</h3>
                    <p class="text-gray-600">Gain insights into school performance with comprehensive analytics and reporting tools.</p>
                </div>
                
                <div class="feature-card bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <div class="w-14 h-14 bg-indigo-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-mobile-alt text-indigo-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Mobile Access</h3>
                    <p class="text-gray-600">Access the system from any device with our responsive design and mobile-friendly interface.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Image Gallery Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 section-title">Transforming Education Across Africa</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="image-card">
                    <img src="images/carousel1.jpg" alt="African students in classroom" class="w-full h-64 object-cover">
                    <div class="p-4 bg-white">
                        <h3 class="font-bold text-lg mb-2">Modern Classrooms</h3>
                        <p class="text-gray-600">Creating engaging learning environments for students</p>
                    </div>
                </div>
                
                <div class="image-card">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Teacher helping students" class="w-full h-64 object-cover">
                    <div class="p-4 bg-white">
                        <h3 class="font-bold text-lg mb-2">Dedicated Teachers</h3>
                        <p class="text-gray-600">Empowering educators with the right tools</p>
                    </div>
                </div>
                
                <div class="image-card">
                    <img src="https://images.unsplash.com/photo-1565688534245-05d6b5be184a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Students using technology" class="w-full h-64 object-cover">
                    <div class="p-4 bg-white">
                        <h3 class="font-bold text-lg mb-2">Technology Integration</h3>
                        <p class="text-gray-600">Bringing digital solutions to African schools</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portals Section -->
    <section class="py-16 portals-bg">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 section-title">Four Powerful Portals</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="portal-card bg-white p-6 rounded-xl shadow-md text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Teacher Portal</h3>
                    <p class="text-gray-600 mb-4">Manage classes, grades, and student progress</p>
                    <ul class="text-sm text-gray-600 text-left space-y-2">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Grade Management</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Attendance Tracking</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Student Assessment</li>
                    </ul>
                </div>
                
                <div class="portal-card bg-white p-6 rounded-xl shadow-md text-center">
                    <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-shield text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Admin Portal</h3>
                    <p class="text-gray-600 mb-4">Oversee school operations and users</p>
                    <ul class="text-sm text-gray-600 text-left space-y-2">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> System Management</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> User Management</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Analytics & Reports</li>
                    </ul>
                </div>
                
                <div class="portal-card bg-white p-6 rounded-xl shadow-md text-center">
                    <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Student Portal</h3>
                    <p class="text-gray-600 mb-4">Track academic progress and assignments</p>
                    <ul class="text-sm text-gray-600 text-left space-y-2">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> View Grades</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Assignment Tracking</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Attendance History</li>
                    </ul>
                </div>
                
                <div class="portal-card bg-white p-6 rounded-xl shadow-md text-center">
                    <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-crown text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Owner Portal</h3>
                    <p class="text-gray-600 mb-4">Strategic oversight and management</p>
                    <ul class="text-sm text-gray-600 text-left space-y-2">
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Financial Overview</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Performance Analytics</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Strategic Planning</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 testimonials-bg">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 section-title">What Schools Are Saying</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="testimonial-card">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Mr. Kwame Addo</h4>
                            <p class="text-gray-600 text-sm">Principal, Accra Academy</p>
                        </div>
                    </div>
                    <p class="text-gray-700">"Bright Future has transformed how we manage our school. The system is intuitive and has saved us countless hours of administrative work."</p>
                </div>
                
                <div class="testimonial-card">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Ms. Ama Mensah</h4>
                            <p class="text-gray-600 text-sm">Teacher, Kumasi High School</p>
                        </div>
                    </div>
                    <p class="text-gray-700">"I love how easy it is to track student progress and communicate with parents. The gradebook feature has made my job so much easier."</p>
                </div>
                
                <div class="testimonial-card">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user text-purple-600"></i>
                        </div>
                        <div>
                            <h4 class="font-bold">Mr. John Osei</h4>
                            <p class="text-gray-600 text-sm">School Owner, Takoradi</p>
                        </div>
                    </div>
                    <p class="text-gray-700">"The analytics in the owner portal give me valuable insights into our school's performance. It's helped us make data-driven decisions."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 cta-bg text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Transform Your School?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Join hundreds of schools across Africa using Bright Future to streamline their operations.</p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="#contactForm" class="btn-primary bg-white text-blue-700 hover:bg-gray-100">Start Free Trial</a>
                <a href="#contact" class="btn-primary bg-white text-blue-700 hover:bg-gray-100">Contact Us</a>
            </div>
        </div>
    </section>
    <section id="contact" class="py-12 sm:py-16 lg:py-20 bg-gray-50">
            <div class="container mx-auto px-4 sm:px-6">
                <div class="text-center mb-12 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 sm:mb-6">Get in Touch</h2>
                    <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-2">Have questions about Bright Future? We're here to help you get started or answer any questions you might have.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 max-w-6xl mx-auto">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">Send us a Message</h3>
                        <form id="contactForm" class="space-y-4 sm:space-y-6" novalidate>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Request Type</label>
                                <select name="request_type" id="request_type" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" required>
                                    <option value="">Select an option</option>
                                    <option value="enquiry">General Enquiry</option>
                                    <option value="register">Register School</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                                    <input type="text" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="Your first name"  name="first_name" id="first_name">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                                    <input type="text" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="Your last name" name="last_name" id="last_name" >
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                <input type="email" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="your.email@school.com"  type="email" name="email" id="email" >
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">School Name</label>
                                <input type="text" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="Your school name"  name="school_name" id="school_name" >
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                                <textarea rows="4" class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base" placeholder="Tell us about your school's needs..."  rows="4" name="message" id="message" ></textarea>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 sm:py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-sm sm:text-base">Send Message</button>
                        </form>
                    </div>

                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 sm:mb-6">Contact Information</h3>
                        <div class="space-y-4 sm:space-y-6">
                            <div class="flex items-start space-x-3 sm:space-x-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-envelope text-white text-sm sm:text-base"></i></div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Email</h4>
                                    <p class="text-gray-600 text-sm sm:text-base">support@brightfuture.edu</p>
                                    <p class="text-gray-600 text-sm sm:text-base">sales@brightfuture.edu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 sm:space-x-4">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-phone text-white text-sm sm:text-base"></i></div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 text-sm sm:text-base">Phone</h4>
                                    <p class="text-gray-600 text-sm sm:text-base">+233 500 089 864</p>
                                    <p class="text-gray-600 text-sm sm:text-base">Mon-Fri 9AM-6PM EST</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 sm:mt-8 p-4 sm:p-6 bg-blue-50 rounded-xl">
                            <h4 class="font-semibold text-blue-900 mb-2 text-sm sm:text-base">Schedule a Demo</h4>
                            <p class="text-blue-700 mb-3 sm:mb-4 text-sm sm:text-base">See Bright Future in action with a personalized demo tailored to your school's needs.</p>
                            <button class="bg-blue-600 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors text-sm sm:text-base">Book Demo</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- Contact Section -->
 
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-8 w-auto">
                        <h3 class="text-lg font-bold">BRIGHT FUTURE</h3>
                    </div>
                    <p class="text-gray-400 mb-4">Where technology meets education. Bright Future School Management System by BLAZONE.</p>
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="images/blazone-logo.jpg" alt="Bright Future Logo" class="h-20 w-auto">

                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="features.php" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="pricing.php" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="login.php" class="hover:text-white transition-colors">Login</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="support.php" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="contact.php" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="about.php" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="privacy.php" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="terms.php" class="hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 BLAZONE. Bright Future School Management System. All rights reserved.</p>
                <p class="mt-2">Built with ❤️ for African educators</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu functionality
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    const icon = mobileMenuBtn.querySelector('i');
                    if (mobileMenu.classList.contains('hidden')) {
                        icon.className = 'fas fa-bars text-xl';
                    } else {
                        icon.className = 'fas fa-times text-xl';
                    }
                });
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    if (this.getAttribute('href') !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });

            // Form submission
            const contactForm = document.querySelector('form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alert('Thank you for your message! We\'ll get back to you soon.');
                    contactForm.reset();
                });
            }
        });
    </script>
</body>
</html>