<?php
require_once 'firebase-config.php';

class UserManager {
    private $firebase;
    private $config;
    
    public function __construct() {
        $this->firebase = new FirebaseDB();
        $this->config = new FirebaseConfig();
    }
    
    /**
     * Generate a secure random password
     * @param int $length Password length
     * @return string Generated password
     */
    public function generateSecurePassword($length = 12) {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?';
        
        $allChars = $uppercase . $lowercase . $numbers . $symbols;
        $password = '';
        
        // Ensure at least one character from each category
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $symbols[rand(0, strlen($symbols) - 1)];
        
        // Fill the rest randomly
        for ($i = 4; $i < $length; $i++) {
            $password .= $allChars[rand(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the password to make it more random
        return str_shuffle($password);
    }
    
    /**
     * Generate unique user ID
     * @param string $type User type (T for teacher, S for student, A for admin)
     * @param string $schoolId School identifier
     * @param int $sequence Sequence number
     * @return string Generated user ID
     */
    public function generateUserId($type, $schoolId, $sequence) {
        $year = date('Y');
        $paddedSequence = str_pad($sequence, 4, '0', STR_PAD_LEFT);
        return strtoupper($type) . $schoolId . $year . $paddedSequence;
    }
    
    /**
     * Create a new teacher account
     * @param array $teacherData Teacher information
     * @param string $schoolId School identifier
     * @return array Response with status and credentials
     */
    public function createTeacher($teacherData, $schoolId) {
        try {
            // Generate unique teacher ID
            $teacherCount = $this->getUserCount('teachers', $schoolId);
            $teacherId = $this->generateUserId('T', $schoolId, $teacherCount + 1);
            
            // Generate secure password
            $password = $this->generateSecurePassword();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare teacher data
            $teacher = [
                'teacher_id' => $teacherId,
                'school_id' => $schoolId,
                'fname' => $teacherData['fname'],
                'lname' => $teacherData['lname'],
                'father' => $teacherData['father'] ?? '',
                'subject' => $teacherData['subject'],
                'gender' => $teacherData['gender'],
                'dob' => $teacherData['dob'],
                'phone' => $teacherData['phone'],
                'email' => $teacherData['email'],
                'address' => $teacherData['address'],
                'city' => $teacherData['city'],
                'zip' => $teacherData['zip'],
                'state' => $teacherData['state'],
                'class' => $teacherData['class'],
                'section' => $teacherData['section'],
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 'active'
            ];
            
            // Create user authentication record
            $user = [
                'user_id' => $teacherId,
                'school_id' => $schoolId,
                'email' => $teacherData['email'],
                'password_hash' => $passwordHash,
                'role' => 'teacher',
                'created_at' => date('Y-m-d H:i:s'),
                'last_login' => null,
                'status' => 'active'
            ];
            
            // Store in Firebase
            $this->firebase->push('teachers', $teacher);
            $this->firebase->push('users', $user);
            
            return [
                'status' => 'success',
                'message' => 'Teacher account created successfully',
                'teacher_id' => $teacherId,
                'password' => $password,
                'credentials' => [
                    'user_id' => $teacherId,
                    'password' => $password,
                    'role' => 'teacher'
                ]
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Failed to create teacher account: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Create a new student account
     * @param array $studentData Student information
     * @param string $schoolId School identifier
     * @return array Response with status and credentials
     */
    public function createStudent($studentData, $schoolId) {
        try {
            // Generate unique student ID
            $studentCount = $this->getUserCount('students', $schoolId);
            $studentId = $this->generateUserId('S', $schoolId, $studentCount + 1);
            
            // Generate secure password
            $password = $this->generateSecurePassword();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare student data
            $student = [
                'student_id' => $studentId,
                'school_id' => $schoolId,
                'fname' => $studentData['fname'],
                'lname' => $studentData['lname'],
                'father' => $studentData['father'],
                'gender' => $studentData['gender'],
                'class' => $studentData['class'],
                'section' => $studentData['section'],
                'dob' => $studentData['dob'],
                'phone' => $studentData['phone'],
                'email' => $studentData['email'],
                'address' => $studentData['address'],
                'city' => $studentData['city'],
                'zip' => $studentData['zip'],
                'state' => $studentData['state'],
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 'active'
            ];
            
            // Create user authentication record
            $user = [
                'user_id' => $studentId,
                'school_id' => $schoolId,
                'email' => $studentData['email'],
                'password_hash' => $passwordHash,
                'role' => 'student',
                'created_at' => date('Y-m-d H:i:s'),
                'last_login' => null,
                'status' => 'active'
            ];
            
            // Store in Firebase
            $this->firebase->push('students', $student);
            $this->firebase->push('users', $user);
            
            return [
                'status' => 'success',
                'message' => 'Student account created successfully',
                'student_id' => $studentId,
                'password' => $password,
                'credentials' => [
                    'user_id' => $studentId,
                    'password' => $password,
                    'role' => 'student'
                ]
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Failed to create student account: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Authenticate user login
     * @param string $userId User ID
     * @param string $password Password
     * @return array Authentication response
     */
    public function authenticateUser($userId, $password) {
        try {
            // Get user from Firebase
            $users = $this->firebase->get('users');
            $user = null;
            
            foreach ($users as $key => $userData) {
                if ($userData['user_id'] === $userId) {
                    $user = $userData;
                    break;
                }
            }
            
            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'Invalid user ID or password'
                ];
            }
            
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Update last login
                $this->firebase->update('users/' . $key, [
                    'last_login' => date('Y-m-d H:i:s')
                ]);
                
                return [
                    'status' => 'success',
                    'message' => 'Login successful',
                    'user' => [
                        'user_id' => $user['user_id'],
                        'school_id' => $user['school_id'],
                        'role' => $user['role'],
                        'email' => $user['email']
                    ]
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Invalid user ID or password'
                ];
            }
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Authentication failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get user count for a specific type and school
     * @param string $userType Type of user (teachers, students)
     * @param string $schoolId School identifier
     * @return int User count
     */
    private function getUserCount($userType, $schoolId) {
        $users = $this->firebase->get($userType);
        $count = 0;
        
        if ($users) {
            foreach ($users as $user) {
                if ($user['school_id'] === $schoolId) {
                    $count++;
                }
            }
        }
        
        return $count;
    }
    
    /**
     * Reset user password
     * @param string $userId User ID
     * @return array Response with new password
     */
    public function resetUserPassword($userId) {
        try {
            $users = $this->firebase->get('users');
            $userKey = null;
            
            foreach ($users as $key => $userData) {
                if ($userData['user_id'] === $userId) {
                    $userKey = $key;
                    break;
                }
            }
            
            if (!$userKey) {
                return [
                    'status' => 'error',
                    'message' => 'User not found'
                ];
            }
            
            // Generate new password
            $newPassword = $this->generateSecurePassword();
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password in Firebase
            $this->firebase->update('users/' . $userKey, [
                'password_hash' => $newPasswordHash,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            return [
                'status' => 'success',
                'message' => 'Password reset successfully',
                'new_password' => $newPassword
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Password reset failed: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get all users for a specific school
     * @param string $schoolId School identifier
     * @return array Users list
     */
    public function getSchoolUsers($schoolId) {
        try {
            $users = $this->firebase->get('users');
            $schoolUsers = [];
            
            if ($users) {
                foreach ($users as $user) {
                    if ($user['school_id'] === $schoolId) {
                        $schoolUsers[] = $user;
                    }
                }
            }
            
            return [
                'status' => 'success',
                'users' => $schoolUsers
            ];
            
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Failed to fetch users: ' . $e->getMessage()
            ];
        }
    }
}
?>
