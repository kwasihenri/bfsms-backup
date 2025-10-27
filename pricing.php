<!DOCTYPE html>
<html lang="en">
<head>
    <?php include('assets/seo-meta.php'); echo generateSEOMeta('pricing'); ?>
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
        .pricing-card {
            transition: all 0.3s ease;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .pricing-card.featured {
            transform: scale(1.05);
        }
        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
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
                <a href="pricing.php" class="text-blue-600 font-medium">Pricing</a>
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
                        Simple, 
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Transparent</span>
                        <br>Pricing
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-600 max-w-4xl mx-auto mb-8 leading-relaxed">
                        Start with our powerful free features, upgrade when you need more advanced capabilities. Where technology meets education, affordability meets excellence.
                    </p>
                    <div class="flex justify-center items-center space-x-8 text-sm text-gray-500">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Free Forever</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                            <span>No Hidden Fees</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-sync text-purple-500 mr-2"></i>
                            <span>Cancel Anytime</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Plans -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Choose Your Plan</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Select the perfect plan for your school's needs. All plans include our core features with no setup fees.</p>
                </div>

                <!-- Billing Toggle -->
                <div class="flex justify-center mb-12">
                    <div class="bg-gray-100 rounded-xl p-2 flex">
                        <button class="px-6 py-3 rounded-lg font-semibold transition-all bg-white text-gray-900 shadow-sm">
                            Monthly
                        </button>
                        <button class="px-6 py-3 rounded-lg font-semibold transition-all text-gray-600 hover:text-gray-900">
                            Annual <span class="text-green-600 text-sm">(Save 20%)</span>
                        </button>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <!-- Free Plan -->
                    <div class="pricing-card bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-2xl p-8 relative">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-green-500 text-white px-6 py-2 rounded-full text-sm font-semibold">Most Popular</span>
                        </div>
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Free(1st Year)</h3>
                            <div class="text-5xl font-bold text-green-600 mb-2">Gh₵5.00<span class="text-lg text-gray-600">/student</span></div>
                            <p class="text-gray-600">Perfect for getting started</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>All 4 Portals (Teacher, Admin, Student, Owner)</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Student Assessment Tools</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Grade Management</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Attendance Tracking</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Communication Tools</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Basic Analytics</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Up to 500 Students</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>Email Support</span>
                            </li>
                        </ul>
                        <a href="login.php" class="block text-center w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition-colors">
                            Get Started Free
                        </a>
                    </div>

                    <!-- Pro Plan -->
                    <div class="pricing-card featured bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-8 relative">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-blue-500 text-white px-6 py-2 rounded-full text-sm font-semibold">Best Value</span>
                        </div>
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Pro</h3>
                            <div class="text-5xl font-bold text-blue-600 mb-2">Gh₵25.00<span class="text-lg text-gray-600">/student</span></div>
                            <p class="text-gray-600">For growing schools</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Everything in Free</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Parent Portal</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Automated Report Cards</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Advanced Analytics</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Mobile App Access</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Priority Support</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Up to 2,000 Students</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-blue-500 mr-3"></i>
                                <span>Custom Integrations</span>
                            </li>
                        </ul>
                        <a href="contact.php" class="block text-center w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition-colors">
                            Start Pro Trial
                        </a>
                    </div>

                    <!-- Enterprise Plan -->
                    <div class="pricing-card bg-gradient-to-br from-purple-50 to-purple-100 border-2 border-purple-200 rounded-2xl p-8 relative">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Enterprise</h3>
                            <div class="text-5xl font-bold text-purple-600 mb-2">Gh₵50.00<span class="text-lg text-gray-600">/student</span></div>
                            <p class="text-gray-600">For large institutions</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>Everything in Pro</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>Online Fee Payment System</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>Multi-School Management</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>Custom Report Builder</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>API Access</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>24/7 Dedicated Support</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>Unlimited Students</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-purple-500 mr-3"></i>
                                <span>White-label Options</span>
                            </li>
                        </ul>
                        <a href="contact.php" class="block text-center w-full bg-purple-600 text-white py-3 rounded-xl font-semibold hover:bg-purple-700 transition-colors">
                            Contact Sales
                        </a>
                    </div>
                </div>

                <!-- All Plans Include -->
                <div class="text-center mt-16">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8">All Plans Include</h3>
                    <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fas fa-shield-alt text-green-500 text-2xl"></i>
                            <span class="text-gray-700 font-medium">Bank-level Security</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fas fa-cloud text-blue-500 text-2xl"></i>
                            <span class="text-gray-700 font-medium">Cloud Backup</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fas fa-sync text-purple-500 text-2xl"></i>
                            <span class="text-gray-700 font-medium">Real-time Sync</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Comparison -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Feature Comparison</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Compare features across all plans to find the perfect fit for your school.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full max-w-6xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Features</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-green-600">Free</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-blue-600">Pro</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-purple-600">Enterprise</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">Teacher Portal</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">Admin Portal</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">Student Portal</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">Owner Portal</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">Parent Portal</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">Assessment Tools</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-green-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">Report Card Generation</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-blue-500"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">Fee Payment System</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900">Multi-School Management</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900">API Access</td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-times text-gray-400"></i></td>
                                <td class="px-6 py-4 text-center"><i class="fas fa-check text-purple-500"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Frequently Asked Questions</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">Get answers to common questions about our pricing and plans.</p>
                </div>

                <div class="max-w-4xl mx-auto space-y-8">
                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Is the Free plan really free forever?</h3>
                        <p class="text-gray-600">Yes! Our Free plan includes all core features and will always remain free. We believe in making quality school management accessible to all schools, regardless of size or budget.</p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Can I upgrade or downgrade my plan anytime?</h3>
                        <p class="text-gray-600">Absolutely! You can change your plan at any time. Upgrades take effect immediately, and downgrades take effect at the next billing cycle. No long-term contracts required.</p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">What happens if I exceed my student limit?</h3>
                        <p class="text-gray-600">We'll notify you when you're approaching your limit. You can upgrade your plan or contact us to discuss custom solutions for larger schools.</p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Do you offer discounts for annual billing?</h3>
                        <p class="text-gray-600">Yes! Annual billing saves you 20% compared to monthly billing. This discount applies to both Pro and Enterprise plans.</p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">What support options are available?</h3>
                        <p class="text-gray-600">Free plan includes email support. Pro plan includes priority support with faster response times. Enterprise plan includes 24/7 dedicated support with phone and chat options.</p>
                    </div>

                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Is my data secure?</h3>
                        <p class="text-gray-600">Absolutely! We use bank-level encryption, regular security audits, and comply with all major data protection regulations. Your data is always backed up and protected.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-br from-blue-600 to-indigo-700">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Get Started?</h2>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-12">Join thousands of schools already using Bright Future. Start your free trial today and experience the difference. Where technology meets education, affordability meets excellence.</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-6">
                    <a href="login.php" class="bg-white text-blue-600 font-bold px-10 py-4 rounded-xl hover:bg-gray-100 transition-all transform hover:scale-105 shadow-xl text-lg">
                        <i class="fas fa-rocket mr-3"></i>Start Free Trial
                    </a>
                    <a href="contact.php" class="bg-transparent border-2 border-white text-white font-bold px-10 py-4 rounded-xl hover:bg-white hover:text-blue-600 transition-all transform hover:scale-105 text-lg">
                        <i class="fas fa-phone mr-3"></i>Contact Sales
                    </a>
                </div>

                <div class="mt-12 text-blue-100">
                    <p class="text-lg">Questions about pricing? <a href="contact.php" class="text-white font-semibold hover:underline">Contact our sales team</a> for a personalized quote.</p>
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
