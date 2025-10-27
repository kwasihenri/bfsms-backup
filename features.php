<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('features'); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FDFBF8;
            color: #404040;
        }
        .smooth-scroll {
            scroll-behavior: smooth;
        }
        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .feature-card {
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
    <link rel="icon" type="image/x-icon" href="images/bright-future-logo.png">
</head>
<body class="smooth-scroll">

    <header class="sticky top-0 bg-white/95 backdrop-blur-lg z-50 shadow-lg border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-10 w-auto">
                <h1 class="text-2xl font-bold text-gray-800">BLAZONE</h1>
            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="index.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Home</a>
                <a href="about.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">About</a>
                <a href="features.php" class="text-blue-600 font-medium">Features</a>
                <a href="pricing.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Pricing</a>
                <a href="contact.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Contact</a>
            </nav>
            <div class="flex items-center space-x-4">
                <a href="login.php" class="hidden md:block bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold px-6 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all transform hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <button class="md:hidden text-gray-600 hover:text-blue-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-20 md:py-32">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23e0e7ff\" fill-opacity=\"0.1\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"2\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-40"></div>
            <div class="container mx-auto px-6 relative z-10">
                <div class="text-center max-w-5xl mx-auto">
                    <div class="flex justify-center mb-8">
                        <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-20 w-auto">
                    </div>
                    <h1 class="text-5xl md:text-7xl font-bold text-gray-900 leading-tight mb-6">
                        Powerful 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Features</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        Discover how Bright Future's comprehensive features transform school management. Where technology meets education, efficiency meets excellence.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>50+ Features</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                            <span>Bank-Level Security</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-sync text-purple-500 mr-2"></i>
                            <span>Real-Time Updates</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Portal Features Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Four Powerful Portals</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Each portal is designed for specific user needs while maintaining seamless integration across the entire school ecosystem.</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-12 mb-20">
                    <!-- Teacher Portal Features -->
                    <div class="feature-card bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Teacher Portal</h3>
                                <p class="text-blue-600 font-semibold">Empowering Educators</p>
                            </div>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Grade Management</h4>
                                    <p class="text-gray-600 text-sm">Create, manage, and track student grades with customizable rubrics and automated calculations.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Attendance Tracking</h4>
                                    <p class="text-gray-600 text-sm">Quick and easy attendance marking with real-time updates and absence notifications.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Student Assessment</h4>
                                    <p class="text-gray-600 text-sm">Comprehensive assessment tools with progress tracking and detailed analytics.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Communication Hub</h4>
                                    <p class="text-gray-600 text-sm">Send announcements, messages, and updates to students and parents instantly.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Admin Portal Features -->
                    <div class="feature-card bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-2xl p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-user-shield text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Admin Portal</h3>
                                <p class="text-purple-600 font-semibold">System Management</p>
                            </div>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">User Management</h4>
                                    <p class="text-gray-600 text-sm">Add, edit, and manage all users with role-based permissions and access controls.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">System Configuration</h4>
                                    <p class="text-gray-600 text-sm">Customize school settings, academic calendar, and system preferences.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Analytics & Reports</h4>
                                    <p class="text-gray-600 text-sm">Generate comprehensive reports on attendance, grades, and school performance.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Data Management</h4>
                                    <p class="text-gray-600 text-sm">Import/export data, backup systems, and maintain data integrity.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Student Portal Features -->
                    <div class="feature-card bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-2xl p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-graduation-cap text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Student Portal</h3>
                                <p class="text-green-600 font-semibold">Student Success</p>
                            </div>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Grade Viewing</h4>
                                    <p class="text-gray-600 text-sm">View current grades, assignments, and academic progress in real-time.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Assignment Tracking</h4>
                                    <p class="text-gray-600 text-sm">Track upcoming assignments, due dates, and submission status.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Attendance History</h4>
                                    <p class="text-gray-600 text-sm">View personal attendance records and track attendance patterns.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">School Announcements</h4>
                                    <p class="text-gray-600 text-sm">Stay updated with school news, events, and important announcements.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Owner Portal Features -->
                    <div class="feature-card bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-2xl p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-crown text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">Owner Portal</h3>
                                <p class="text-orange-600 font-semibold">Strategic Oversight</p>
                            </div>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Financial Overview</h4>
                                    <p class="text-gray-600 text-sm">Monitor revenue, expenses, and financial performance across all schools.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Performance Analytics</h4>
                                    <p class="text-gray-600 text-sm">Track key performance indicators and school success metrics.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Strategic Planning</h4>
                                    <p class="text-gray-600 text-sm">Access comprehensive data for informed decision-making and planning.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-gray-900">Multi-School Management</h4>
                                    <p class="text-gray-600 text-sm">Oversee multiple schools from a single, unified dashboard.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Core Features Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Core Features</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Essential tools that make school management efficient, effective, and enjoyable.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                    <!-- Assessment Tools -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-clipboard-check text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Assessment Tools</h3>
                        <p class="text-gray-600 mb-4">Create and manage quizzes, tests, assignments, and projects with customizable rubrics and grading scales.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Multiple assessment types</li>
                            <li>• Automated grading</li>
                            <li>• Progress tracking</li>
                            <li>• Detailed analytics</li>
                        </ul>
                    </div>

                    <!-- Grade Management -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-chart-line text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Grade Management</h3>
                        <p class="text-gray-600 mb-4">Comprehensive gradebook with automated calculations, weighted categories, and progress tracking.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Weighted grading</li>
                            <li>• Grade curves</li>
                            <li>• Progress reports</li>
                            <li>• Export capabilities</li>
                        </ul>
                    </div>

                    <!-- Attendance Tracking -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-calendar-check text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Attendance Tracking</h3>
                        <p class="text-gray-600 mb-4">Easy attendance marking with real-time updates, absence notifications, and detailed reports.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Quick marking</li>
                            <li>• Real-time updates</li>
                            <li>• Absence alerts</li>
                            <li>• Pattern analysis</li>
                        </ul>
                    </div>

                    <!-- Communication -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-comments text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Communication</h3>
                        <p class="text-gray-600 mb-4">Integrated messaging system for announcements, notifications, and direct communication.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• School announcements</li>
                            <li>• Direct messaging</li>
                            <li>• Email integration</li>
                            <li>• Push notifications</li>
                        </ul>
                    </div>

                    <!-- Student Management -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-teal-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Student Management</h3>
                        <p class="text-gray-600 mb-4">Comprehensive student profiles with academic records, contact information, and progress tracking.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Student profiles</li>
                            <li>• Academic records</li>
                            <li>• Contact management</li>
                            <li>• Enrollment tracking</li>
                        </ul>
                    </div>

                    <!-- Staff Management -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-pink-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-user-tie text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Staff Management</h3>
                        <p class="text-gray-600 mb-4">Manage teacher and staff information, schedules, and performance with role-based access.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Staff profiles</li>
                            <li>• Schedule management</li>
                            <li>• Performance tracking</li>
                            <li>• Role assignments</li>
                        </ul>
                    </div>

                    <!-- Analytics & Reports -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-chart-bar text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Analytics & Reports</h3>
                        <p class="text-gray-600 mb-4">Comprehensive analytics dashboard with customizable reports and data visualization.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Performance metrics</li>
                            <li>• Custom reports</li>
                            <li>• Data visualization</li>
                            <li>• Export options</li>
                        </ul>
                    </div>

                    <!-- Security & Privacy -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Security & Privacy</h3>
                        <p class="text-gray-600 mb-4">Bank-level security with encrypted data storage, secure authentication, and privacy protection.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Data encryption</li>
                            <li>• Secure authentication</li>
                            <li>• Privacy compliance</li>
                            <li>• Regular backups</li>
                        </ul>
                    </div>

                    <!-- Mobile Access -->
                    <div class="feature-card bg-white border border-gray-200 rounded-2xl p-8">
                        <div class="w-16 h-16 bg-cyan-600 rounded-full flex items-center justify-center mb-6">
                            <i class="fas fa-mobile-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Mobile Access</h3>
                        <p class="text-gray-600 mb-4">Access all features from any device with our responsive design and mobile-optimized interface.</p>
                        <ul class="text-sm text-gray-500 space-y-1">
                            <li>• Responsive design</li>
                            <li>• Mobile app (coming soon)</li>
                            <li>• Offline capabilities</li>
                            <li>• Cross-platform sync</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Coming Soon Features -->
        <section class="py-20 bg-gradient-to-br from-yellow-50 to-orange-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Coming Soon</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Exciting new features in development to further enhance your school management experience.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
                    <div class="bg-white border border-yellow-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users-cog text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Parent Portal</h3>
                        <p class="text-gray-600">Direct access for parents to view their child's progress, communicate with teachers, and stay informed.</p>
                    </div>

                    <div class="bg-white border border-yellow-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-file-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Report Card Generation</h3>
                        <p class="text-gray-600">Automated report card creation with customizable templates and professional formatting.</p>
                    </div>

                    <div class="bg-white border border-yellow-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-mobile-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Mobile App</h3>
                        <p class="text-gray-600">Native mobile applications for iOS and Android with full feature access and offline capabilities.</p>
                    </div>

                    <div class="bg-white border border-yellow-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-chart-pie text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Advanced Analytics</h3>
                        <p class="text-gray-600">AI-powered insights and predictive analytics to help improve student outcomes and school performance.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Experience the Power</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">See how Bright Future's comprehensive features can transform your school management. Where technology meets education, efficiency meets excellence.</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="login.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-play mr-3"></i>Try Live Demo
                    </a>
                    <a href="pricing.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-rocket mr-3"></i>Start Free Trial
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-8 w-auto">
                        <h3 class="text-xl font-bold">BLAZONE</h3>
                    </div>
                    <p class="text-gray-400 mb-4">Where technology meets education. Transforming schools worldwide with innovative management solutions.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="features.php" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="pricing.php" class="hover:text-white transition-colors">Pricing</a></li>
                        <li><a href="login.php" class="hover:text-white transition-colors">Demo</a></li>
                        <li><a href="login.php" class="hover:text-white transition-colors">Login</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="support.php" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="contact.php" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="support.php" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="support.php" class="hover:text-white transition-colors">API Reference</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="about.php" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="privacy.php" class="hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="terms.php" class="hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 BLAZONE. Bright Future School Management System. All rights reserved.</p>
                <p class="mt-2">Built with ❤️ for educators worldwide</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add scroll effect to header
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 100) {
                    header.classList.add('shadow-lg');
                } else {
                    header.classList.remove('shadow-lg');
                }
            });

            // Add animation on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, observerOptions);

            // Observe elements for animation
            document.querySelectorAll('section').forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>
</html>
