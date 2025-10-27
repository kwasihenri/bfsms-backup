<?php
error_reporting(0);
if(session_status()===PHP_SESSION_NONE){
    session_start();
}

if (isset($_SESSION['uid'])) {
  $uid = $_SESSION['uid'];
  include('assets/config.php');

  $query = "SELECT `role` FROM `users` WHERE `users`.`id`=?";
  $stmt = mysqli_prepare($conn, $query);

  mysqli_stmt_bind_param($stmt, "s", $uid);
  mysqli_stmt_execute($stmt);

  $result = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_array($result);

  mysqli_stmt_close($stmt);

  if ($row && isset($row['role'])) {
    if ($row['role'] == "admin") {
      header('Location: admin_panel/dashboard.php');
      exit();
    } else if ($row['role'] == "owner") {
      header('Location: owner_panel/index.php');
      exit();
    } else if ($row['role'] == "superadmin") {
      header('Location: superadmin/index.php');
      exit();
    } else if ($row['role'] == "teacher") {
      header('Location: teacher_panel/dashboard.php');
      exit();
    } else if ($row['role'] == "student") {
      header('Location: student_panel/index.php');
      exit();
    } else if ($row['role'] == "parent") {
      header('Location: parent_panel/index.php');
      exit();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bright Future School Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <link rel="icon" type="image/x-icon" href="images/bright-future-logo.png">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen p-4">

    <div class="login-container rounded-2xl shadow-2xl w-full max-w-6xl overflow-hidden">
        <div class="grid lg:grid-cols-2 min-h-[600px]">
            <!-- Left Side - Login Form -->
            <div class="p-8 lg:p-12 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <!-- Logo and Header -->
                    <div class="text-center mb-8">
                        <div class="flex justify-center mb-4">
                            <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-16 w-auto">
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome Back</h1>
                        <p class="text-gray-600">Sign in to your Bright Future account</p>
                        <p class="text-sm text-blue-600 font-medium mt-2">Powered by <strong>Blazone</strong></p>
                    </div>

                    <!-- Error Message -->
                    <div class="alert-box mb-4">
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-center hidden" id="error-msg">
        </div>
      </div>

                    <!-- Login Form -->
                    <form class="space-y-6" id="login-form" method="post" action="login-backend.php">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" id="loginEmail" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="your.email@school.com">
    </div>
          </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="password" id="password" required class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Enter your password">
                                <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600" id="togglePassword">
                                    <i class="fas fa-eye" id="passwordToggle"></i>
                                </button>
            </div>
          </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
              </div>
                            <a href="#" id="forgotpassword" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Forgot password?</a>
              </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                        </button>
                    </form>

                    <!-- Demo Access -->
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <h3 class="text-sm font-semibold text-blue-900 mb-2">Demo Access</h3>
                        <p class="text-xs text-blue-700 mb-3">Try our system with demo credentials</p>
                        <div class="space-y-2">
                            <button class="w-full bg-blue-100 text-blue-800 py-2 rounded text-sm font-medium hover:bg-blue-200 transition-colors" onclick="demoLogin('teacher')">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Teacher Demo
                            </button>
                            <button class="w-full bg-purple-100 text-purple-800 py-2 rounded text-sm font-medium hover:bg-purple-200 transition-colors" onclick="demoLogin('admin')">
                                <i class="fas fa-user-shield mr-2"></i>Admin Demo
                            </button>
                            <button class="w-full bg-green-100 text-green-800 py-2 rounded text-sm font-medium hover:bg-green-200 transition-colors" onclick="demoLogin('parent')">
                                <i class="fas fa-user-friends mr-2"></i>Parent Demo
                            </button>
                        </div>
                    </div>

                    <!-- Forgot Password Form -->
                    <form class="space-y-6 hidden" id="forgotPassword-form" method="post" action="index.php">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" id="forgotEmail" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Enter your email">
              </div>
            </div>

                        <div class="flex items-center justify-between">
                            <a href="#" id="backToLogin" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Back to login</a>
                        </div>

                        <button type="submit" id="sendCodeBtn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="fas fa-paper-plane mr-2"></i>Send Code
                        </button>
          </form>

                    <!-- OTP Verification Form -->
                    <form class="space-y-6 hidden" id="otpVarification-form" method="post">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="email" id="otpDisabledEmail" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg bg-gray-100" readonly>
                            </div>
              </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Verification Code</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="otp" id="otpCode" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Enter verification code">
                            </div>
              </div>

                        <div class="flex items-center justify-between">
                            <a href="#" id="backToforgotPasswordForm" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Back</a>
                            <a href="#" id="resendOTP" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Resend OTP?</a>
              </div>

                        <button type="submit" id="verifyCodeBtn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="fas fa-check mr-2"></i>Verify Code
                        </button>
          </form>

                    <!-- Create New Password Form -->
                    <form class="space-y-6 hidden" id="createNewPassword-form" method="post">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="newpassword" id="newpassword" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Enter new password">
                            </div>
                            <div class="text-red-600 text-sm mt-1 hidden" id="weakPasswordFeedback"></div>
              </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                <input type="password" name="confirmpassword" id="confirmpassword" required class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Confirm new password">
                            </div>
                            <div class="text-red-600 text-sm mt-1 hidden" id="passwordNotSame">
                                New password and confirm password are not same!
                            </div>
              </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="showPasswords" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="showPasswords" id="showPasswordLabel" class="ml-2 block text-sm text-gray-700">Show passwords</label>
              </div>

                        <button type="submit" id="changePasswordBtn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all transform hover:scale-105 shadow-lg">
                            <i class="fas fa-key mr-2"></i>Change Password
                </button>
                    </form>

                    <!-- Sign Up Link -->
                    <div class="text-center mt-6">
                        <p class="text-gray-600">Don't have an account? <a href="index.php#contact" class="text-blue-600 hover:text-blue-800 font-medium">Contact us to get started</a></p>
                    </div>
              </div>
            </div>

            <!-- Right Side - Features Showcase -->
            <div class="relative p-8 lg:p-12 flex flex-col justify-center text-white" style="background-image: url('images/children.png'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600/80 to-indigo-700/80"></div>
                <div class="max-w-md mx-auto relative z-10">
                    <h2 class="text-3xl font-bold mb-6">Experience the Future of School Management</h2>
                    <p class="text-blue-100 mb-8 text-lg">Access powerful tools designed to streamline your educational operations and enhance learning outcomes.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-chart-line text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-1">Advanced Analytics</h3>
                                <p class="text-blue-100 text-sm">Track student progress and school performance with detailed insights</p>
                            </div>
              </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-1">Multi-Portal Access</h3>
                                <p class="text-blue-100 text-sm">Seamless experience across Teacher, Admin, Student, and Owner portals</p>
                            </div>
              </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-1">Secure & Reliable</h3>
                                <p class="text-blue-100 text-sm">Bank-level security with 99.9% uptime guarantee</p>
                            </div>
              </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-mobile-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-1">Mobile Ready</h3>
                                <p class="text-blue-100 text-sm">Access your school management tools from any device, anywhere</p>
                            </div>
                        </div>
              </div>

                    <div class="mt-8 p-4 bg-white/10 rounded-lg">
                        <h4 class="font-semibold mb-2">New to Bright Future?</h4>
                        <p class="text-blue-100 text-sm mb-3">Get started with our free plan and experience the power of modern school management.</p>
                        <a href="index.php#contact" class="inline-block bg-white text-blue-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Get Started Free
                        </a>
                    </div>
              </div>
            </div>
      </div>
    </div>

    <script>
        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordToggle.classList.remove('fa-eye');
                passwordToggle.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordToggle.classList.remove('fa-eye-slash');
                passwordToggle.classList.add('fa-eye');
            }
        });

        // Show passwords toggle for password reset
        document.getElementById('showPasswords').addEventListener('change', function() {
            const newPassword = document.getElementById('newpassword');
            const confirmPassword = document.getElementById('confirmpassword');
            
            if (this.checked) {
                newPassword.type = 'text';
                confirmPassword.type = 'text';
            } else {
                newPassword.type = 'password';
                confirmPassword.type = 'password';
            }
        });

        // Form switching functionality
        document.getElementById('forgotpassword').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('login-form').classList.add('hidden');
            document.getElementById('forgotPassword-form').classList.remove('hidden');
        });

        document.getElementById('backToLogin').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('forgotPassword-form').classList.add('hidden');
            document.getElementById('login-form').classList.remove('hidden');
        });

        document.getElementById('backToforgotPasswordForm').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('otpVarification-form').classList.add('hidden');
            document.getElementById('forgotPassword-form').classList.remove('hidden');
        });

        // Demo login functionality
        function demoLogin(role) {
            const emailInput = document.getElementById('loginEmail');
            const passwordInput = document.getElementById('password');
            
            if (role === 'admin') {
                emailInput.value = 'demo.admin@brightfuture.edu';
                passwordInput.value = 'demo123';
            } else if (role === 'teacher') {
                emailInput.value = 'demo.teacher@brightfuture.edu';
                passwordInput.value = 'demo123';
            } else if (role === 'parent') {
                emailInput.value = 'demostudent1@gmail.com';
                passwordInput.value = 'S1760827190';
            }
            
            // Show a brief success message
            const errorMsg = document.getElementById('error-msg');
            errorMsg.textContent = `Demo credentials loaded for ${role} account. Click Sign In to continue.`;
            errorMsg.classList.remove('hidden');
            errorMsg.classList.remove('bg-red-50', 'border-red-200', 'text-red-700');
            errorMsg.classList.add('bg-green-50', 'border-green-200', 'text-green-700');
            
            // Hide the message after 3 seconds
            setTimeout(() => {
                errorMsg.classList.add('hidden');
            }, 3000);
        }

        // Login form submission
        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...';
            submitButton.disabled = true;
            
            // Get form data
            const formData = new FormData(this);
            
            // Submit to backend
            fetch('login-backend.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Redirect based on role
                    if (data.role === 'admin') {
                        window.location.href = 'admin_panel/dashboard.php';
                    } else if (data.role === 'owner') {
                        window.location.href = 'owner_panel/index.php';
                    } else if (data.role === 'superadmin') {
                        window.location.href = 'superadmin/index.php';
                    } else if (data.role === 'teacher') {
                        window.location.href = 'teacher_panel/dashboard.php';
                    } else if (data.role === 'student') {
                        window.location.href = 'student_panel/index.php';
                    } else if (data.role === 'parent') {
                        window.location.href = 'parent_panel/index.php';
                    }
                } else {
                    // Show error message
                    const errorMsg = document.getElementById('error-msg');
                    errorMsg.textContent = data.message || 'Login failed. Please try again.';
                    errorMsg.classList.remove('hidden');
                    
                    // Reset button
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorMsg = document.getElementById('error-msg');
                errorMsg.textContent = 'An error occurred. Please try again.';
                errorMsg.classList.remove('hidden');
                
                // Reset button
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });
    </script>

</body>
</html>