<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('about'); ?>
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
        .hero-gradient {
            background: linear-gradient(180deg, #FDFBF8 0%, rgba(253,251,248,0) 100%);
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
                <a href="about.php" class="text-blue-600 font-medium">About</a>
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
                        About 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Bright Future</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        Where technology meets education. We're revolutionizing school management with innovative solutions that empower educators, students, and administrators.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-graduation-cap text-blue-500 mr-2"></i>
                            <span>Founded 2020</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users text-green-500 mr-2"></i>
                            <span>500+ Schools</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-globe text-purple-500 mr-2"></i>
                            <span>Global Reach</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Our Mission</h2>
                        <p class="text-xl text-gray-600 mb-8">
                            To transform education through technology, making school management effortless and empowering educators to focus on what matters most: teaching and inspiring students.
                        </p>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-lightbulb text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Innovation</h3>
                                    <p class="text-gray-600">We continuously innovate to provide cutting-edge solutions that adapt to the evolving needs of modern education.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-heart text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Passion</h3>
                                    <p class="text-gray-600">We're passionate about education and believe that every school deserves access to world-class management tools.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-handshake text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Partnership</h3>
                                    <p class="text-gray-600">We work closely with schools as partners, understanding their unique challenges and providing tailored solutions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8">
                        <div class="text-center">
                            <div class="w-32 h-32 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-graduation-cap text-white text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Empowering Education</h3>
                            <p class="text-gray-600 text-lg">
                                Since 2020, we've been dedicated to creating technology solutions that make education more accessible, efficient, and effective for schools worldwide.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Story Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Our Story</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">From a small team with big dreams to a global platform transforming education worldwide.</p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <div class="space-y-12">
                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-xl">2020</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">The Beginning</h3>
                                <p class="text-gray-600 text-lg">
                                    Bright Future was founded by a team of educators and technologists who saw the need for better school management solutions. We started with a simple goal: make school administration easier so educators could focus on teaching.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-xl">2021</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">First Milestone</h3>
                                <p class="text-gray-600 text-lg">
                                    We launched our first version with 50 schools using our platform. The positive feedback and success stories motivated us to expand our features and reach more educational institutions.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-xl">2023</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">Global Expansion</h3>
                                <p class="text-gray-600 text-lg">
                                    We reached 500+ schools across multiple countries, proving that our platform could adapt to different educational systems and cultural needs. Our team grew to include experts from around the world.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-6">
                            <div class="flex-shrink-0">
                                <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-xl">2025</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-3">The Future</h3>
                                <p class="text-gray-600 text-lg">
                                    Today, we continue to innovate with AI-powered features, mobile applications, and advanced analytics. Our vision remains the same: to be the leading platform that empowers educators and transforms education worldwide.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Our Values</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">The principles that guide everything we do and every decision we make.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">User-Centric</h3>
                        <p class="text-gray-600">Every feature we build is designed with our users in mind. We listen to feedback and continuously improve based on real-world usage.</p>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Security First</h3>
                        <p class="text-gray-600">We prioritize the security and privacy of student and school data, implementing industry-leading security measures and compliance standards.</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-rocket text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Innovation</h3>
                        <p class="text-gray-600">We embrace new technologies and methodologies to stay ahead of the curve and provide cutting-edge solutions to our users.</p>
                    </div>

                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-handshake text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Collaboration</h3>
                        <p class="text-gray-600">We believe in the power of collaboration, both within our team and with our users, to create the best possible solutions.</p>
                    </div>

                    <div class="bg-gradient-to-br from-teal-50 to-teal-100 border border-teal-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-globe text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Accessibility</h3>
                        <p class="text-gray-600">We're committed to making quality education technology accessible to schools of all sizes and budgets worldwide.</p>
                    </div>

                    <div class="bg-gradient-to-br from-pink-50 to-pink-100 border border-pink-200 rounded-2xl p-8 text-center">
                        <div class="w-16 h-16 bg-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-heart text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Passion</h3>
                        <p class="text-gray-600">We're passionate about education and believe that technology should enhance, not replace, the human connection in learning.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Meet Our Team</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">The passionate individuals behind Bright Future, working together to transform education worldwide.</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">JD</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">John Doe</h3>
                        <p class="text-blue-600 font-semibold mb-4">CEO & Founder</p>
                        <p class="text-gray-600">Former educator with 15 years of experience in school administration. Passionate about using technology to solve real-world educational challenges.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">SM</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Sarah Miller</h3>
                        <p class="text-green-600 font-semibold mb-4">CTO</p>
                        <p class="text-gray-600">Technology leader with expertise in scalable systems and user experience design. Committed to building secure, intuitive platforms.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">MJ</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Michael Johnson</h3>
                        <p class="text-purple-600 font-semibold mb-4">Head of Product</p>
                        <p class="text-gray-600">Product strategist focused on understanding user needs and translating them into powerful, easy-to-use features.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">EW</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Emily Wilson</h3>
                        <p class="text-orange-600 font-semibold mb-4">Head of Customer Success</p>
                        <p class="text-gray-600">Dedicated to ensuring every school gets the most value from our platform through personalized support and training.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-teal-500 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">DB</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">David Brown</h3>
                        <p class="text-teal-600 font-semibold mb-4">Lead Developer</p>
                        <p class="text-gray-600">Full-stack developer with a passion for clean code and innovative solutions. Leads our development team in creating robust, scalable features.</p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                        <div class="w-24 h-24 bg-gradient-to-br from-pink-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <span class="text-white font-bold text-2xl">LT</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Lisa Thompson</h3>
                        <p class="text-pink-600 font-semibold mb-4">Head of Design</p>
                        <p class="text-gray-600">Creative director focused on creating beautiful, intuitive interfaces that make complex school management tasks simple and enjoyable.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Join Our Mission</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">Be part of the educational revolution. Together, we can transform how schools operate and create brighter futures for students worldwide.</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="contact.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-handshake mr-3"></i>Partner With Us
                    </a>
                    <a href="pricing.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-rocket mr-3"></i>Get Started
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
