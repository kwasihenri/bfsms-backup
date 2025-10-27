<?php
error_reporting(0);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only redirect if not on registration page and user is logged in
if (isset($_SESSION['uid']) && !isset($_GET['stay'])) {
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
        }
    }
}
?>
<?php
require_once "assets/config.php";

$message = "";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register School - Bright Future School Management System</title>

    <!-- Modern CSS Framework -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="images/bright-future-logo.png">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }

        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .step-indicator {
            transition: all 0.3s ease;
        }

        .step-active {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .floating-label {
            transition: all 0.3s ease;
        }

        .floating-label.active {
            transform: translateY(-20px) scale(0.85);
            color: #667eea;
        }

        .error-msg {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
        }

        .success-msg {
            color: #10b981;
            font-size: 12px;
            margin-top: 4px;
        }

        .section-divider {
            position: relative;
        }

        .section-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
        }

        .section-divider span {
            background: white;
            padding: 0 20px;
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Multi-step collapsible */
        .collapsible {
            overflow: hidden;
            transition: max-height 0.4s ease, opacity 0.3s ease;
        }

        .form-step.inactive {
            max-height: 0;
            opacity: 0;
            pointer-events: none;
        }

        .form-step.active {
            max-height: 5000px;
            opacity: 1;
        }

        /* Feedback boxes for backend responses */
        .success-box {
            background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
            border: 1px solid #a7f3d0; /* emerald-200 */
            color: #065f46; /* emerald-800 */
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.08);
            display: block;
            margin: 12px 0;
        }
        .success-box .title { font-weight: 800; font-size: 1.05rem; margin-bottom: 6px; }
        .success-box .content { font-size: 0.95rem; line-height: 1.55; }
        .success-box a { color: #047857; font-weight: 700; text-decoration: underline; }

        #error-box {
            background: linear-gradient(180deg, #fef2f2 0%, #ffffff 100%);
            border: 1px solid #fecaca; /* red-200 */
            color: #7f1d1d; /* red-900 */
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.08);
            display: none; /* toggle to block when showing errors */
            margin: 12px 0;
        }
        #error-box .title { font-weight: 800; font-size: 1.05rem; margin-bottom: 6px; }
        #error-box .content { font-size: 0.95rem; line-height: 1.55; }
        #error-box a { color: #b91c1c; font-weight: 700; text-decoration: underline; }

        /* Normalize backend alerts inside boxes */
        .success-box .alert.alert-success,
        #error-box .alert.alert-danger {
            background: transparent;
            border: 0;
            padding: 0;
            margin: 0;
            color: inherit;
        }
        #error-box .alert.alert-danger ul,
        #error-box ul.alert.alert-danger,
        #error-box ul {
            list-style: disc;
            padding-left: 1.25rem;
            margin: 8px 0 0 0;
        }
        #error-box li { margin: 4px 0; }

        /* Optional utility wrapper */
        .feedback-row { display: flex; flex-direction: column; gap: 10px; }
        @media (min-width: 640px) { .feedback-row { gap: 12px; } }
    </style>
</head>

<body class="gradient-bg min-h-screen">
    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
    </div>

    <!-- Main Container -->
    <div class="relative z-10 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl w-full">

            <!-- Header Section -->
            <div class="text-center mb-8 animate-fade-in">
                <div class="flex justify-center mb-6">
                    <div class="p-4 bg-white/20 backdrop-blur-sm rounded-2xl">
                        <img src="images/bright-future-logo.png" alt="Bright Future Logo" class="h-16 w-auto">
                    </div>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4">
                    Register Your School
                </h1>
                <p class="text-xl text-white/90 max-w-2xl mx-auto">
                    Join thousands of schools using Bright Future to streamline their operations
                </p>
            </div>

            <!-- Progress Steps -->
            <div class="flex justify-center mb-8 animate-slide-up">
                <div class="flex items-center space-x-4 bg-white/20 backdrop-blur-sm rounded-full px-6 py-3">
                    <div class="step-indicator step-active w-8 h-8 rounded-full flex items-center justify-center text-white font-semibold">1</div>
                    <div class="w-8 h-0.5 bg-white/30"></div>
                    <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-white/70 font-semibold bg-white/20">2</div>
                    <div class="w-8 h-0.5 bg-white/30"></div>
                    <div class="step-indicator w-8 h-8 rounded-full flex items-center justify-center text-white/70 font-semibold bg-white/20">3</div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card rounded-3xl shadow-2xl p-8 lg:p-12 animate-slide-up">
                <!-- <?php //if ($message) echo $message; 
                        ?> -->
                <div class="text-danger" style="display: none;" id="error-box"></div>
                <form id="registerForm" method="POST" action="register-backend.php" enctype="multipart/form-data" novalidate class="space-y-8">

                    <!-- School Details Section -->
                    <div class="space-y-6 form-step collapsible active" data-step="1">
                        <div class="section-divider text-center">
                            <span class="text-2xl font-bold text-gray-800 bg-white px-6 py-2 rounded-full shadow-lg">
                                <i class="fas fa-school mr-2 text-blue-600"></i>School Information
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-school text-gray-400"></i>
                                    </div>
                                    <input type="text" name="school_name" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter school name">
                                </div>
                                <div class="error-msg" id="schoolNameError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Email *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="school_email" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="school@example.com">
                                </div>
                                <div class="error-msg" id="schoolEmailError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Address</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    </div>
                                    <input type="text" name="school_address"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter school address">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Phone</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="text" name="school_phone"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter school phone">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Logo (optional)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-image text-gray-400"></i>
                                    </div>
                                    <input type="file" name="school_logo" id="school_logo" accept="image/*"
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent input-focus transition-all duration-300" />
                                </div>
                                <div class="mt-2 flex items-center gap-3">
                                    <img id="school_logo_preview" src="" alt="Logo preview" class="hidden h-12 w-12 rounded object-cover ring-1 ring-gray-200" />
                                    <span id="school_logo_name" class="text-sm text-gray-500"></span>
                                </div>
                            </div>
                        </div>
                        <!-- Step 1 Controls -->
                        <div class="flex justify-end pt-2 step1-cbox">
                            <button type="button" id="nextStep1" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg">
                                Next
                            </button>
                        </div>
                    </div>
                    <!-- Admin Details Section -->
                    <div class="space-y-6 form-step collapsible inactive" data-step="2">
                        <div class="section-divider text-center">
                            <span class="text-2xl font-bold text-gray-800 bg-white px-6 py-2 rounded-full shadow-lg">
                                <i class="fas fa-user-shield mr-2 text-green-600"></i>Administrator Details
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">First Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="fname" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter first name">
                                </div>
                                <div class="error-msg" id="fnameError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Last Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="lname" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter last name">
                                </div>
                                <div class="error-msg" id="lnameError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Date of Birth *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="date" name="dob" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300">
                                </div>
                                <div class="error-msg" id="dobError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Gender *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-venus-mars text-gray-400"></i>
                                    </div>
                                    <select name="gender" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="error-msg" id="genderError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Phone Number *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="text" name="phone" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter phone number">
                                </div>
                                <div class="error-msg" id="phoneError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Email Address *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="email" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="admin@example.com">
                                </div>
                                <div class="error-msg" id="emailError"></div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="floating-label text-sm font-medium text-gray-700">Address *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-home text-gray-400"></i>
                                </div>
                                <input type="text" name="address" required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent input-focus transition-all duration-300"
                                    placeholder="Enter full address">
                            </div>
                            <div class="error-msg" id="addressError"></div>
                        </div>
                    </div>

                    <!-- Step 2 Controls -->
                    <div style="display:none" class="flex items-center justify-between pt-2 step2-cbox">
                        <button type="button" id="prevStep2" class="bg-white text-gray-800 font-semibold px-6 py-3 rounded-xl hover:bg-gray-50 transition-all shadow border border-gray-200">
                            Previous
                        </button>
                        <button type="button" id="nextStep2" class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-6 py-3 rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all shadow-lg">
                            Next
                        </button>
                    </div>

                    <!-- Owner Details Section -->
                    <div class="space-y-6 form-step collapsible inactive" data-step="3">
                        <div class="section-divider text-center">
                            <span class="text-2xl font-bold text-gray-800 bg-white px-6 py-2 rounded-full shadow-lg">
                                <i class="fas fa-crown mr-2 text-purple-600"></i>School Owner Details
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner First Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="owner_fname" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter owner first name">
                                </div>
                                <div class="error-msg" id="ownerFnameError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Last Name *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" name="owner_lname" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter owner last name">
                                </div>
                                <div class="error-msg" id="ownerLnameError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Date of Birth *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-alt text-gray-400"></i>
                                    </div>
                                    <input type="date" name="owner_dob" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300">
                                </div>
                                <div class="error-msg" id="ownerDobError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Gender *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-venus-mars text-gray-400"></i>
                                    </div>
                                    <select name="owner_gender" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                                <div class="error-msg" id="ownerGenderError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Phone Number *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <input type="text" name="owner_phone" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter owner phone number">
                                </div>
                                <div class="error-msg" id="ownerPhoneError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Email Address *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <input type="email" name="owner_email" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="owner@example.com">
                                </div>
                                <div class="error-msg" id="ownerEmailError"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">Owner Address *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-home text-gray-400"></i>
                                    </div>
                                    <input type="text" name="owner_address" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300"
                                        placeholder="Enter owner address">
                                </div>
                                <div class="error-msg" id="ownerAddressError"></div>
                            </div>

                            <div class="space-y-2">
                                <label class="floating-label text-sm font-medium text-gray-700">School Type *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-building text-gray-400"></i>
                                    </div>
                                    <select name="school_type" required
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent input-focus transition-all duration-300">
                                        <option value="">Select School Type</option>
                                        <option value="Private">Private School</option>
                                        <option value="Government">Government School</option>
                                    </select>
                                </div>
                                <div class="error-msg" id="schoolTypeError"></div>
                            </div>
                        </div>

                        <div class="flex items-center justify-start pt-2">
                            <button type="button" id="prevStep3" class="bg-white text-gray-800 font-semibold px-6 py-3 rounded-xl hover:bg-gray-50 transition-all shadow border border-gray-200">
                                Previous
                            </button>
                        </div>
                    </div>

                    <div id="submitSection" class="flex flex-col items-center space-y-4 pt-8 hidden">
                        <button type="submit"
                            class="w-full max-w-md bg-gradient-to-r from-blue-600 to-purple-600 text-white font-bold py-4 px-8 rounded-2xl hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-xl hover:shadow-2xl">
                            <i class="fas fa-rocket mr-2"></i>
                            Register School & Create Accounts
                        </button>

                        <div class="text-center text-sm text-gray-600">
                            <p>By registering, you agree to our <a href="terms.php" class="text-blue-600 hover:underline">Terms of Service</a> and <a href="privacy.php" class="text-blue-600 hover:underline">Privacy Policy</a></p>
                        </div>

                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                                <span>Secure Registration</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock text-blue-500 mr-2"></i>
                                <span>Quick Setup</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users text-purple-500 mr-2"></i>
                                <span>Dual Access</span>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="success-box" id="success-box" style="display: none;">
                    
                </div>


            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const steps = Array.from(document.querySelectorAll('.form-step'));
            const submitSection = document.getElementById('submitSection');
            const stepIndicators = Array.from(document.querySelectorAll('.step-indicator'));
            const next1 = document.getElementById('nextStep1');
            const next2 = document.getElementById('nextStep2');
            const prev2 = document.getElementById('prevStep2');
            const prev3 = document.getElementById('prevStep3');
            let currentStep = 1;

            function setStep(step) {
                currentStep = step;
                document.getElementById("error-box").style.display = "none";
                if (currentStep == 4) {
                    //hide the form and error-box
                    //show the success-box
                    document.getElementById("registerForm").style.display = "none";
                    document.getElementById("error-box").style.display = "none";
                    document.getElementById("success-box").style.display = "block";
                    // document.getElementById("success-box").innerHTML = data.;
                    return;


                }
                if (currentStep == 3) {
                    document.querySelector(".step2-cbox").style.display = "none";
                    document.querySelector(".step1-cbox").style.display = "none";
                }
                if (currentStep == 2) {
                    document.querySelector(".step2-cbox").style.display = "flex";
                    document.querySelector(".step1-cbox").style.display = "none";
                }
                if (currentStep == 1) {
                    document.querySelector(".step1-cbox").style.display = "flex";
                    document.querySelector(".step2-cbox").style.display = "none";
                }

                steps.forEach(s => {
                    const n = parseInt(s.getAttribute('data-step'));
                    if (n === step) {
                        s.classList.add('active');
                        s.classList.remove('inactive');
                    } else {
                        s.classList.remove('active');
                        s.classList.add('inactive');
                    }
                });

                stepIndicators.forEach((el, idx) => {
                    if (idx === step - 1) el.classList.add('step-active');
                    else el.classList.remove('step-active');
                });
                if (submitSection) submitSection.classList.toggle('hidden', step !== 3);
            }

            function validateStep(step) {
                const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
                const phonePattern = /^[0-9]{7,15}$/;
                let valid = true;
                const fields = {
                    school_name: document.querySelector("[name='school_name']"),
                    school_email: document.querySelector("[name='school_email']"),
                    fname: document.querySelector("[name='fname']"),
                    lname: document.querySelector("[name='lname']"),
                    dob: document.querySelector("[name='dob']"),
                    gender: document.querySelector("[name='gender']"),
                    phone: document.querySelector("[name='phone']"),
                    address: document.querySelector("[name='address']"),
                    email: document.querySelector("[name='email']"),
                    owner_fname: document.querySelector("[name='owner_fname']"),
                    owner_lname: document.querySelector("[name='owner_lname']"),
                    owner_dob: document.querySelector("[name='owner_dob']"),
                    owner_gender: document.querySelector("[name='owner_gender']"),
                    owner_phone: document.querySelector("[name='owner_phone']"),
                    owner_address: document.querySelector("[name='owner_address']"),
                    owner_email: document.querySelector("[name='owner_email']"),
                    school_type: document.querySelector("[name='school_type']")
                };
                // Clear step errors
                const stepDiv = document.querySelector(`.form-step[data-step='${step}']`);
                if (stepDiv) stepDiv.querySelectorAll('.error-msg').forEach(el => el.textContent = '');

                if (step === 1) {
                    if (!fields.school_name.value.trim()) {
                        document.getElementById('schoolNameError').textContent = 'School name is required.';
                        valid = false;
                    }
                    if (!emailPattern.test(fields.school_email.value.trim())) {
                        document.getElementById('schoolEmailError').textContent = 'Enter a valid school email.';
                        valid = false;
                    }
                } else if (step === 2) {
                    if (!fields.fname.value.trim()) {
                        document.getElementById('fnameError').textContent = 'First name is required.';
                        valid = false;
                    }
                    if (!fields.lname.value.trim()) {
                        document.getElementById('lnameError').textContent = 'Last name is required.';
                        valid = false;
                    }
                    if (!fields.dob.value) {
                        document.getElementById('dobError').textContent = 'Date of birth is required.';
                        valid = false;
                    }
                    if (!fields.gender.value) {
                        document.getElementById('genderError').textContent = 'Select gender.';
                        valid = false;
                    }
                    if (!phonePattern.test(fields.phone.value.trim())) {
                        document.getElementById('phoneError').textContent = 'Enter a valid phone (7-15 digits).';
                        valid = false;
                    }
                    if (!fields.address.value.trim()) {
                        document.getElementById('addressError').textContent = 'Address is required.';
                        valid = false;
                    }
                    if (!emailPattern.test(fields.email.value.trim())) {
                        document.getElementById('emailError').textContent = 'Enter a valid admin email.';
                        valid = false;
                    }
                } else if (step === 3) {
                    if (!fields.owner_fname.value.trim()) {
                        document.getElementById('ownerFnameError').textContent = 'Owner first name is required.';
                        valid = false;
                    }
                    if (!fields.owner_lname.value.trim()) {
                        document.getElementById('ownerLnameError').textContent = 'Owner last name is required.';
                        valid = false;
                    }
                    if (!fields.owner_dob.value) {
                        document.getElementById('ownerDobError').textContent = 'Owner date of birth is required.';
                        valid = false;
                    }
                    if (!fields.owner_gender.value) {
                        document.getElementById('ownerGenderError').textContent = 'Select owner gender.';
                        valid = false;
                    }
                    if (!phonePattern.test(fields.owner_phone.value.trim())) {
                        document.getElementById('ownerPhoneError').textContent = 'Enter a valid owner phone (7-15 digits).';
                        valid = false;
                    }
                    if (!fields.owner_address.value.trim()) {
                        document.getElementById('ownerAddressError').textContent = 'Owner address is required.';
                        valid = false;
                    }
                    if (!emailPattern.test(fields.owner_email.value.trim())) {
                        document.getElementById('ownerEmailError').textContent = 'Enter a valid owner email.';
                        valid = false;
                    }
                    if (!fields.school_type.value) {
                        document.getElementById('schoolTypeError').textContent = 'Select school type.';
                        valid = false;
                    }
                }
                return valid;
            }

            if (next1) next1.addEventListener('click', () => {
                if (validateStep(1)) setStep(2);
            });
            if (next2) next2.addEventListener('click', () => {
                if (validateStep(2)) setStep(3);
            });
            if (prev2) prev2.addEventListener('click', () => setStep(1));
            if (prev3) prev3.addEventListener('click', () => setStep(2));

            setStep(1);

            // School logo preview handler
            var logoInput = document.getElementById('school_logo');
            var logoPreview = document.getElementById('school_logo_preview');
            var logoName = document.getElementById('school_logo_name');
            if (logoInput) {
                logoInput.addEventListener('change', function (e) {
                    var file = e.target.files && e.target.files[0] ? e.target.files[0] : null;
                    if (file) {
                        if (logoName) logoName.textContent = file.name;
                        var reader = new FileReader();
                        reader.onload = function (ev) {
                            if (logoPreview) {
                                logoPreview.src = ev.target.result;
                                logoPreview.classList.remove('hidden');
                            }
                        };
                        reader.readAsDataURL(file);
                    } else {
                        if (logoName) logoName.textContent = '';
                        if (logoPreview) {
                            logoPreview.src = '';
                            logoPreview.classList.add('hidden');
                        }
                    }
                });
            }


        document.getElementById("registerForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const formData = new FormData(document.getElementById("registerForm"));
            
            // Show loading state
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Registering...';
            submitBtn.disabled = true;
            
            fetch("register-backend.php", {
                method: "POST",
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                
                return response.text().then(text => {
                    console.log('Raw response:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('JSON parse error:', e);
                        throw new Error('Invalid JSON response: ' + text.substring(0, 100));
                    }
                });
            })
            .then((data) => {
                console.log('Parsed data:', data);
                
                if (data.success == true) {
                    //fill last section
                    document.getElementById("success-box").innerHTML = data.message;
                    setStep(4);
                } else {
                    setStep(1);
                    document.getElementById("error-box").innerHTML = data.message;
                    if(data.message.toLowerCase().includes("school")) {
                        setStep(1);
                        document.getElementById("error-box").style.display = "block";
                    }else if(data.message.toLowerCase().includes("admin")) {
                        setStep(2);
                        document.getElementById("error-box").style.display = "block";
                    }else if(data.message.toLowerCase().includes("owner")) {
                        setStep(3);
                        document.getElementById("error-box").style.display = "block";
                    }
                    else{
                        setStep(1);
                        document.getElementById("error-box").style.display = "block";
                    }
                }
            })
            .catch((error) => {
                console.error('Error:', error);
                console.error('Error details:', error.message);
                document.getElementById("error-box").innerHTML = '<div class="alert alert-danger">An error occurred. Please try again. Error: ' + error.message + '</div>';
                document.getElementById("error-box").style.display = "block";
                setStep(1);
            })
            .finally(() => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    });
    </script>
</body>

</html>