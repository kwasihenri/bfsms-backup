<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('terms'); ?>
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
                        Terms of 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Service</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        These terms govern your use of Bright Future School Management System. Please read them carefully. Where technology meets education, clarity meets trust.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-file-contract text-blue-500 mr-2"></i>
                            <span>Legal Agreement</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-balance-scale text-green-500 mr-2"></i>
                            <span>Fair & Transparent</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-handshake text-purple-500 mr-2"></i>
                            <span>Mutual Understanding</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Terms of Service Content -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="max-w-4xl mx-auto">
                    <div class="prose prose-lg max-w-none">
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8">
                            <p class="text-blue-800 font-semibold mb-2">Last Updated: January 1, 2025</p>
                            <p class="text-blue-700">These Terms of Service ("Terms") constitute a legal agreement between you and BLAZONE regarding your use of the Bright Future School Management System.</p>
                        </div>

                        <div class="space-y-12">
                            <!-- Acceptance of Terms -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">1. Acceptance of Terms</h2>
                                <p class="text-gray-600 mb-4">By accessing or using the Bright Future School Management System ("Service"), you agree to be bound by these Terms of Service and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited from using or accessing this Service.</p>
                                <p class="text-gray-600">These Terms apply to all users of the Service, including but not limited to school administrators, teachers, students, and parents.</p>
                            </div>

                            <!-- Description of Service -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">2. Description of Service</h2>
                                <p class="text-gray-600 mb-4">Bright Future is a comprehensive school management system that provides:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Student information management and academic records</li>
                                    <li>Grade and assessment tracking</li>
                                    <li>Attendance monitoring and reporting</li>
                                    <li>Communication tools for school community</li>
                                    <li>Administrative and financial management features</li>
                                    <li>Multi-portal access for different user types</li>
                                </ul>
                            </div>

                            <!-- User Accounts -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">3. User Accounts and Registration</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.1 Account Creation</h3>
                                <p class="text-gray-600 mb-4">To use our Service, you must create an account by providing accurate, current, and complete information. You are responsible for maintaining the confidentiality of your account credentials.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.2 Account Security</h3>
                                <p class="text-gray-600 mb-4">You are responsible for all activities that occur under your account. You must notify us immediately of any unauthorized use of your account or any other breach of security.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.3 Account Termination</h3>
                                <p class="text-gray-600 mb-4">We reserve the right to suspend or terminate your account at any time for violation of these Terms or for any other reason at our sole discretion.</p>
                            </div>

                            <!-- Acceptable Use -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">4. Acceptable Use Policy</h2>
                                <p class="text-gray-600 mb-4">You agree to use the Service only for lawful purposes and in accordance with these Terms. You agree not to:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Use the Service for any illegal or unauthorized purpose</li>
                                    <li>Attempt to gain unauthorized access to any part of the Service</li>
                                    <li>Interfere with or disrupt the Service or servers connected to the Service</li>
                                    <li>Upload, post, or transmit any harmful, offensive, or inappropriate content</li>
                                    <li>Violate any applicable laws or regulations</li>
                                    <li>Infringe upon the rights of others</li>
                                    <li>Use automated systems to access the Service without permission</li>
                                </ul>
                            </div>

                            <!-- Privacy and Data Protection -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">5. Privacy and Data Protection</h2>
                                <p class="text-gray-600 mb-4">Your privacy is important to us. Our collection and use of personal information is governed by our Privacy Policy, which is incorporated into these Terms by reference.</p>
                                <p class="text-gray-600 mb-4">We implement appropriate security measures to protect your data, including encryption, access controls, and regular security assessments.</p>
                                <p class="text-gray-600">You acknowledge that you are responsible for ensuring compliance with applicable privacy laws, including FERPA, COPPA, and GDPR, when using our Service.</p>
                            </div>

                            <!-- Intellectual Property -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">6. Intellectual Property Rights</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">6.1 Our Rights</h3>
                                <p class="text-gray-600 mb-4">The Service and its original content, features, and functionality are owned by BLAZONE and are protected by international copyright, trademark, patent, trade secret, and other intellectual property laws.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">6.2 Your Content</h3>
                                <p class="text-gray-600 mb-4">You retain ownership of any content you upload, post, or transmit through the Service. By using the Service, you grant us a limited license to use, store, and process your content as necessary to provide the Service.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">6.3 Feedback</h3>
                                <p class="text-gray-600 mb-4">Any feedback, comments, or suggestions you provide regarding the Service may be used by us without any obligation to compensate you.</p>
                            </div>

                            <!-- Payment Terms -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">7. Payment Terms</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">7.1 Subscription Fees</h3>
                                <p class="text-gray-600 mb-4">Certain features of the Service require payment of subscription fees. All fees are non-refundable unless otherwise specified in our refund policy.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">7.2 Billing</h3>
                                <p class="text-gray-600 mb-4">Subscription fees are billed in advance on a monthly or annual basis. You authorize us to charge your payment method for all applicable fees.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">7.3 Price Changes</h3>
                                <p class="text-gray-600 mb-4">We reserve the right to change our pricing at any time. Price changes will be communicated to you in advance and will take effect at the next billing cycle.</p>
                            </div>

                            <!-- Service Availability -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">8. Service Availability</h2>
                                <p class="text-gray-600 mb-4">We strive to maintain high service availability but cannot guarantee uninterrupted access. The Service may be temporarily unavailable due to:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Scheduled maintenance and updates</li>
                                    <li>Technical difficulties or system failures</li>
                                    <li>Force majeure events beyond our control</li>
                                    <li>Security incidents or threats</li>
                                </ul>
                                <p class="text-gray-600">We will make reasonable efforts to minimize downtime and provide advance notice of scheduled maintenance when possible.</p>
                            </div>

                            <!-- Limitation of Liability -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">9. Limitation of Liability</h2>
                                <p class="text-gray-600 mb-4">To the maximum extent permitted by law, BLAZONE shall not be liable for any indirect, incidental, special, consequential, or punitive damages, including but not limited to:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Loss of profits, data, or business opportunities</li>
                                    <li>Service interruptions or downtime</li>
                                    <li>Third-party actions or content</li>
                                    <li>Security breaches or data loss</li>
                                </ul>
                                <p class="text-gray-600">Our total liability to you for any claims arising from these Terms or the Service shall not exceed the amount you paid us in the 12 months preceding the claim.</p>
                            </div>

                            <!-- Indemnification -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">10. Indemnification</h2>
                                <p class="text-gray-600 mb-4">You agree to indemnify and hold harmless BLAZONE, its officers, directors, employees, and agents from any claims, damages, losses, or expenses (including reasonable attorneys' fees) arising from:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Your use of the Service</li>
                                    <li>Your violation of these Terms</li>
                                    <li>Your violation of any third-party rights</li>
                                    <li>Any content you submit or transmit through the Service</li>
                                </ul>
                            </div>

                            <!-- Termination -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">11. Termination</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">11.1 Termination by You</h3>
                                <p class="text-gray-600 mb-4">You may terminate your account at any time by contacting us or using the account deletion feature in your account settings.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">11.2 Termination by Us</h3>
                                <p class="text-gray-600 mb-4">We may terminate or suspend your account immediately, without prior notice, for any reason, including violation of these Terms.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">11.3 Effect of Termination</h3>
                                <p class="text-gray-600 mb-4">Upon termination, your right to use the Service will cease immediately. We may delete your account and data in accordance with our data retention policies.</p>
                            </div>

                            <!-- Governing Law -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">12. Governing Law and Dispute Resolution</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">12.1 Governing Law</h3>
                                <p class="text-gray-600 mb-4">These Terms shall be governed by and construed in accordance with the laws of the State of Delaware, United States, without regard to conflict of law principles.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">12.2 Dispute Resolution</h3>
                                <p class="text-gray-600 mb-4">Any disputes arising from these Terms or the Service shall be resolved through binding arbitration in accordance with the rules of the American Arbitration Association.</p>
                            </div>

                            <!-- Changes to Terms -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">13. Changes to Terms</h2>
                                <p class="text-gray-600 mb-4">We reserve the right to modify these Terms at any time. We will notify you of any material changes by:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Posting the updated Terms on our website</li>
                                    <li>Sending email notifications to registered users</li>
                                    <li>Providing notice through the Service</li>
                                </ul>
                                <p class="text-gray-600">Your continued use of the Service after changes become effective constitutes acceptance of the updated Terms.</p>
                            </div>

                            <!-- Contact Information -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">14. Contact Information</h2>
                                <p class="text-gray-600 mb-4">If you have questions about these Terms of Service, please contact us:</p>
                                <div class="bg-gray-50 rounded-2xl p-6">
                                    <div class="space-y-3">
                                        <p class="text-gray-700"><strong>Email:</strong> legal@brightfuture.edu</p>
                                        <p class="text-gray-700"><strong>Phone:</strong> +1 (555) 123-4567</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Questions About Our Terms?</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">We believe in clear, fair terms that protect both you and us. If you have any questions about these terms or need clarification on any points, we're here to help.</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="contact.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-envelope mr-3"></i>Contact Legal Team
                    </a>
                    <a href="privacy.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-shield-alt mr-3"></i>Read Privacy Policy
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
