<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('privacy'); ?>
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
                        Privacy 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Policy</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        Your privacy is important to us. This policy explains how we collect, use, and protect your information when you use Bright Future. Where technology meets education, privacy meets trust.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                            <span>Secure & Protected</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-lock text-green-500 mr-2"></i>
                            <span>Encrypted Data</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-user-shield text-purple-500 mr-2"></i>
                            <span>Your Rights Protected</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Privacy Policy Content -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="max-w-4xl mx-auto">
                    <div class="prose prose-lg max-w-none">
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8">
                            <p class="text-blue-800 font-semibold mb-2">Last Updated: January 1, 2025</p>
                            <p class="text-blue-700">This Privacy Policy describes how BLAZONE ("we," "our," or "us") collects, uses, and protects your information when you use the Bright Future School Management System.</p>
                        </div>

                        <div class="space-y-12">
                            <!-- Information We Collect -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">1. Information We Collect</h2>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">1.1 Personal Information</h3>
                                <p class="text-gray-600 mb-4">We collect information you provide directly to us, such as when you create an account, use our services, or contact us for support:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Name, email address, and contact information</li>
                                    <li>School information and academic records</li>
                                    <li>Student grades, attendance, and assessment data</li>
                                    <li>Teacher and administrator account information</li>
                                    <li>Payment information (processed securely through third-party providers)</li>
                                </ul>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">1.2 Usage Information</h3>
                                <p class="text-gray-600 mb-4">We automatically collect certain information about your use of our services:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Log data (IP address, browser type, pages visited)</li>
                                    <li>Device information (device type, operating system)</li>
                                    <li>Usage patterns and feature interactions</li>
                                    <li>Cookies and similar tracking technologies</li>
                                </ul>
                            </div>

                            <!-- How We Use Information -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">2. How We Use Your Information</h2>
                                <p class="text-gray-600 mb-4">We use the information we collect to:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Provide, maintain, and improve our services</li>
                                    <li>Process transactions and send related information</li>
                                    <li>Send technical notices, updates, and support messages</li>
                                    <li>Respond to your comments and questions</li>
                                    <li>Monitor and analyze usage and trends</li>
                                    <li>Detect, investigate, and prevent security incidents</li>
                                    <li>Comply with legal obligations</li>
                                </ul>
                            </div>

                            <!-- Information Sharing -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">3. Information Sharing and Disclosure</h2>
                                <p class="text-gray-600 mb-4">We do not sell, trade, or otherwise transfer your personal information to third parties except in the following circumstances:</p>
                                
                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.1 Service Providers</h3>
                                <p class="text-gray-600 mb-4">We may share information with trusted third-party service providers who assist us in operating our platform, conducting business, or serving our users.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.2 Legal Requirements</h3>
                                <p class="text-gray-600 mb-4">We may disclose information if required by law or in response to valid legal processes.</p>

                                <h3 class="text-2xl font-semibold text-gray-800 mb-4">3.3 School Administration</h3>
                                <p class="text-gray-600 mb-4">Student information may be shared with authorized school personnel as necessary for educational purposes and school operations.</p>
                            </div>

                            <!-- Data Security -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">4. Data Security</h2>
                                <p class="text-gray-600 mb-4">We implement appropriate technical and organizational measures to protect your information:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Encryption of data in transit and at rest</li>
                                    <li>Regular security assessments and updates</li>
                                    <li>Access controls and authentication measures</li>
                                    <li>Secure data centers with physical security</li>
                                    <li>Employee training on data protection</li>
                                </ul>
                            </div>

                            <!-- Your Rights -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">5. Your Rights and Choices</h2>
                                <p class="text-gray-600 mb-4">You have certain rights regarding your personal information:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li><strong>Access:</strong> Request access to your personal information</li>
                                    <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                                    <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                                    <li><strong>Portability:</strong> Request a copy of your data in a portable format</li>
                                    <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                                </ul>
                                <p class="text-gray-600">To exercise these rights, please contact us at privacy@brightfuture.edu</p>
                            </div>

                            <!-- Cookies -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">6. Cookies and Tracking Technologies</h2>
                                <p class="text-gray-600 mb-4">We use cookies and similar technologies to enhance your experience:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li><strong>Essential Cookies:</strong> Required for basic platform functionality</li>
                                    <li><strong>Analytics Cookies:</strong> Help us understand how you use our platform</li>
                                    <li><strong>Preference Cookies:</strong> Remember your settings and preferences</li>
                                </ul>
                                <p class="text-gray-600">You can control cookie settings through your browser preferences.</p>
                            </div>

                            <!-- Data Retention -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">7. Data Retention</h2>
                                <p class="text-gray-600 mb-4">We retain your information for as long as necessary to provide our services and comply with legal obligations:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Account information: Until account deletion or 3 years of inactivity</li>
                                    <li>Student records: As required by educational regulations</li>
                                    <li>Usage data: Up to 2 years for analytics purposes</li>
                                    <li>Legal compliance: As required by applicable laws</li>
                                </ul>
                            </div>

                            <!-- International Transfers -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">8. International Data Transfers</h2>
                                <p class="text-gray-600 mb-4">Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place for such transfers, including:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Standard contractual clauses</li>
                                    <li>Adequacy decisions by relevant authorities</li>
                                    <li>Certification schemes and codes of conduct</li>
                                </ul>
                            </div>

                            <!-- Children's Privacy -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">9. Children's Privacy</h2>
                                <p class="text-gray-600 mb-4">Our services are designed for educational institutions and are not directed to children under 13. We collect student information only through authorized school accounts and in compliance with applicable laws, including:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Family Educational Rights and Privacy Act (FERPA)</li>
                                    <li>Children's Online Privacy Protection Act (COPPA)</li>
                                    <li>General Data Protection Regulation (GDPR)</li>
                                </ul>
                            </div>

                            <!-- Changes to Policy -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">10. Changes to This Privacy Policy</h2>
                                <p class="text-gray-600 mb-4">We may update this Privacy Policy from time to time. We will notify you of any material changes by:</p>
                                <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
                                    <li>Posting the updated policy on our website</li>
                                    <li>Sending email notifications to registered users</li>
                                    <li>Providing notice through our platform</li>
                                </ul>
                                <p class="text-gray-600">Your continued use of our services after changes become effective constitutes acceptance of the updated policy.</p>
                            </div>

                            <!-- Contact Information -->
                            <div>
                                <h2 class="text-3xl font-bold text-gray-900 mb-6">11. Contact Us</h2>
                                <p class="text-gray-600 mb-4">If you have questions about this Privacy Policy or our data practices, please contact us:</p>
                                <div class="bg-gray-50 rounded-2xl p-6">
                                    <div class="space-y-3">
                                        <p class="text-gray-700"><strong>Email:</strong> privacy@brightfuture.edu</p>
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
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Questions About Privacy?</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">We're committed to transparency and protecting your privacy. If you have any questions or concerns about how we handle your data, we're here to help.</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="contact.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-envelope mr-3"></i>Contact Privacy Team
                    </a>
                    <a href="support.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-question-circle mr-3"></i>Visit Help Center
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
