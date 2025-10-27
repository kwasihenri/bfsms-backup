<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('support'); ?>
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
        .support-card {
            transition: all 0.3s ease;
        }
        .support-card:hover {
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
                <a href="features.php" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Features</a>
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
                        Help 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Center</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        Find answers, get support, and learn how to make the most of Bright Future. We're here to help you succeed. Where technology meets education, support meets excellence.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-book text-blue-500 mr-2"></i>
                            <span>Comprehensive Guides</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-video text-green-500 mr-2"></i>
                            <span>Video Tutorials</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-headset text-purple-500 mr-2"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Search Section -->
        <section class="py-12 bg-white">
            <div class="container mx-auto px-6">
                <div class="max-w-2xl mx-auto">
                    <div class="relative">
                        <input type="text" placeholder="Search for help articles, tutorials, or FAQs..." class="w-full px-6 py-4 pl-14 text-lg border border-gray-300 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm">
                        <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                        <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition-colors">
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Support Options -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">How Can We Help?</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Choose the support option that works best for you.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
                    <!-- Documentation -->
                    <div class="support-card bg-white border border-gray-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-book text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Documentation</h3>
                        <p class="text-gray-600 mb-6">Comprehensive guides and API documentation to help you get the most out of Bright Future.</p>
                        <a href="#documentation" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition-colors inline-block">
                            Browse Docs
                        </a>
                    </div>

                    <!-- Video Tutorials -->
                    <div class="support-card bg-white border border-gray-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-play-circle text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Video Tutorials</h3>
                        <p class="text-gray-600 mb-6">Step-by-step video guides covering all major features and common tasks.</p>
                        <a href="#tutorials" class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors inline-block">
                            Watch Videos
                        </a>
                    </div>


                    <!-- Contact Support -->
                    <div class="support-card bg-white border border-gray-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-envelope text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Email Support</h3>
                        <p class="text-gray-600 mb-6">Send us a detailed message and we'll get back to you within 24 hours.</p>
                        <a href="contact.php" class="bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-orange-700 transition-colors inline-block">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Start Guide -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Quick Start Guide</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Get up and running with Bright Future in minutes with our step-by-step guide.</p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <div class="space-y-8">
                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">1</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">Create Your Account</h3>
                                <p class="text-gray-600 text-lg">
                                    Sign up for a free account and verify your email address. You'll receive a welcome email with next steps.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">2</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">Set Up Your School</h3>
                                <p class="text-gray-600 text-lg">
                                    Use our setup wizard to add your school information, academic calendar, and basic configuration settings.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">3</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">Add Users</h3>
                                <p class="text-gray-600 text-lg">
                                    Create accounts for teachers, students, and administrators. You can import users in bulk or add them individually.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">4</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">Start Using Features</h3>
                                <p class="text-gray-600 text-lg">
                                    Begin with basic features like attendance tracking and grade management. Explore advanced features as you become more comfortable.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Quick answers to the most common questions about Bright Future.</p>
                </div>

                <div class="max-w-4xl mx-auto space-y-6">
                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">How do I reset my password?</h3>
                        <p class="text-gray-600">Click the "Forgot Password" link on the login page, enter your email address, and follow the instructions in the email we send you. You'll be able to create a new password securely.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Can I import student data from Excel?</h3>
                        <p class="text-gray-600">Yes! You can import student data using our CSV import feature. Download our template, fill in your data, and upload it through the Admin portal. We support importing student information, grades, and attendance records.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">How do I add a new teacher to the system?</h3>
                        <p class="text-gray-600">As an admin, go to the Admin portal and click "Add User." Select "Teacher" as the role, fill in their information, and they'll receive an email with login credentials. You can also bulk import teachers using our CSV template.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Is my data backed up automatically?</h3>
                        <p class="text-gray-600">Yes! All data is automatically backed up daily with multiple redundant systems. We maintain backups for 30 days and can restore data quickly if needed. Your data is stored securely in enterprise-grade data centers.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">How do I generate report cards?</h3>
                        <p class="text-gray-600">Report cards are available in the Pro and Enterprise plans. Go to the Reports section, select "Report Cards," choose your students and grading period, then generate and download the reports. You can customize the template to match your school's format.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Can parents access the system?</h3>
                        <p class="text-gray-600">Yes! The Parent Portal is available in Pro and Enterprise plans. Parents can view their child's grades, attendance, assignments, and communicate with teachers. You can invite parents by adding their email addresses to student profiles.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">How do I contact support?</h3>
                        <p class="text-gray-600">You can contact support through multiple channels: email (support@brightfuture.edu) or our contact form. We provide email support with responses within 24 hours.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Can I customize the system for my school?</h3>
                        <p class="text-gray-600">Yes! You can customize many aspects including school information, grading scales, attendance codes, and user roles. Enterprise customers can request custom features and integrations to meet specific needs.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Support Section -->
        <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Still Need Help?</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">Our support team is here to help you succeed. Get in touch and we'll provide personalized assistance to resolve any issues or questions you have.</p>
                
                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto mb-12">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-white text-2xl"></i>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-2">Email Support</h3>
                        <p class="text-blue-100">support@brightfuture.edu</p>
                        <p class="text-blue-200 text-sm mt-1">Response within 24 hours</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-phone text-white text-2xl"></i>
                        </div>
                        <h3 class="text-white font-bold text-xl mb-2">Phone Support</h3>
                        <p class="text-blue-100">+1 (555) 123-4567</p>
                        <p class="text-blue-200 text-sm mt-1">Mon-Fri 9AM-6PM EST</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="contact.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-envelope mr-3"></i>Contact Support
                    </a>
                    <a href="login.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-sign-in-alt mr-3"></i>Access Your Account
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
            // Search functionality
            const searchInput = document.querySelector('input[type="text"]');
            const searchButton = document.querySelector('button');
            
            if (searchInput && searchButton) {
                searchButton.addEventListener('click', function() {
                    const query = searchInput.value.trim();
                    if (query) {
                        // Simulate search functionality
                        alert(`Searching for: "${query}"\n\nThis would normally show search results for help articles, tutorials, and FAQs.`);
                    }
                });
                
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        searchButton.click();
                    }
                });
            }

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
