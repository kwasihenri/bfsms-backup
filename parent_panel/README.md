# Parent Portal - Setup and User Guide

## Overview
The Parent Portal allows parents to track their children's academic progress, including exam results, attendance, timetables, fee status, and school notices.

## Database Setup

### Step 1: Run the Database Migration
Execute the SQL migration file to create the necessary tables:

```sql
-- Location: database/parent_portal_migration.sql
-- Run this in phpMyAdmin or MySQL command line
```

This will create:
- `parents` table: Stores parent information
- `parent_student` table: Links parents to their children (students)

### Step 2: Adding a Parent Account

#### Method 1: Manual SQL Insert (For Testing)

```sql
-- 1. Create a parent record
INSERT INTO `parents` (`id`, `school_id`, `fname`, `lname`, `phone`, `email`, `address`, `image`) 
VALUES ('P1730000001', 1, 'John', 'Doe', '1234567890', 'parent@example.com', '123 Main St', '1701517055user.png');

-- 2. Create user account for login (password will be hashed)
-- Default password: 'parent123' (you should change this)
INSERT INTO `users` (`id`, `email`, `password_hash`, `role`, `school_id`) 
VALUES ('P1730000001', 'parent@example.com', '$2y$10$YourHashedPasswordHere', 'parent', 1);

-- 3. Link parent to student(s)
INSERT INTO `parent_student` (`parent_id`, `student_id`, `school_id`, `relation`, `primary_contact`) 
VALUES ('P1730000001', 'STUDENT_ID_HERE', 1, 'Father', 1);
```

#### Method 2: Create Admin Interface (Recommended)

Create an admin page to add parents:

**File: `admin_panel/add_parent.php`**

```php
<?php
// When adding a parent through admin panel
$parent_id = "P" . time();
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$school_id = $_SESSION['school_id'];

// Create default password (can be DOB or phone-based)
$default_password = "parent123"; // Or generate based on your logic
$password_hash = password_hash($default_password, PASSWORD_BCRYPT);

// Insert into parents table
$sql1 = "INSERT INTO parents (id, school_id, fname, lname, phone, email) 
         VALUES ('$parent_id', '$school_id', '$fname', '$lname', '$phone', '$email')";
mysqli_query($conn, $sql1);

// Insert into users table for login
$sql2 = "INSERT INTO users (id, email, password_hash, role, school_id) 
         VALUES ('$parent_id', '$email', '$password_hash', 'parent', '$school_id')";
mysqli_query($conn, $sql2);

// Link to student(s)
foreach ($student_ids as $student_id) {
    $sql3 = "INSERT INTO parent_student (parent_id, student_id, school_id, relation) 
             VALUES ('$parent_id', '$student_id', '$school_id', 'Parent')";
    mysqli_query($conn, $sql3);
}
```

## Features

### 1. Dashboard
- Overview of all children
- Quick stats (subjects, exams, notices)
- Recent notices and announcements
- Individual child cards with performance metrics

### 2. My Children
- Detailed information about each child
- Contact information
- Guardian details
- Quick action buttons

### 3. Exam Results
- View all exam results for selected child
- Subject-wise marks breakdown
- Performance summary (percentage, grade)
- Pass/fail status for each subject
- Print functionality

### 4. Attendance
- Monthly attendance records
- Attendance statistics (present/absent/percentage)
- Visual chart representation
- Filter by child and month
- Searchable attendance history

### 5. Timetable
- Weekly class schedule
- Day-wise subject allocation
- Time slots clearly displayed

### 6. Notices
- All school notices and announcements
- Priority-based highlighting
- Downloadable attachments
- Date and time stamps

### 7. Fee Status
- Complete fee payment history
- Total amount, paid, and balance
- Month-wise breakdown
- Payment status indicators

### 8. Change Password
- Secure password change functionality
- Current password verification
- Password requirements enforcement

## Parent Portal Access

### Login Credentials
- **URL**: `http://yourdomain.com/login.php`
- **Email**: Parent's registered email
- **Password**: Default password (should be changed on first login)

### First Login Steps
1. Go to the login page
2. Enter your email and password
3. Click "Sign In"
4. You'll be redirected to the Parent Portal dashboard
5. Go to "Change Password" to update your password

## Linking Children to Parent Accounts

### Option 1: Through Admin Panel
Admins can link students to parent accounts through the student management interface.

### Option 2: SQL Insert
```sql
INSERT INTO `parent_student` (`parent_id`, `student_id`, `school_id`, `relation`, `primary_contact`) 
VALUES 
('PARENT_ID', 'STUDENT_ID_1', 1, 'Father', 1),
('PARENT_ID', 'STUDENT_ID_2', 1, 'Father', 0);
```

- `relation`: Father, Mother, Guardian, etc.
- `primary_contact`: 1 for primary contact, 0 for secondary

## Security Features

- Role-based access control
- Session management
- Password hashing (bcrypt)
- SQL injection prevention (prepared statements)
- XSS protection (htmlspecialchars)
- Parent can only view their own children's data

## File Structure

```
parent_panel/
├── index.php           # Dashboard
├── children.php        # Children details
├── results.php         # Exam results
├── attendance.php      # Attendance tracking
├── timetable.php       # Class timetable
├── notices.php         # School notices
├── fees.php            # Fee status
├── password.php        # Change password
├── logout.php          # Logout
├── verifyRoleRedirect.php  # Role verification
├── style.css           # Styles
├── script.js           # JavaScript
└── README.md           # This file
```

## Troubleshooting

### Issue: Parent can't see any children
**Solution**: Check if the parent-student link exists in `parent_student` table.

```sql
SELECT * FROM parent_student WHERE parent_id = 'YOUR_PARENT_ID';
```

### Issue: Can't login with parent credentials
**Solution**: 
1. Verify the parent exists in `users` table with role = 'parent'
2. Check if email and password are correct
3. Ensure `school_id` matches

### Issue: No data showing on results/attendance pages
**Solution**: 
1. Verify student has data in `marks` or `attendence` tables
2. Check if `school_id` matches across all tables

## Customization

### Adding More Features
The parent portal can be extended with:
- Direct messaging with teachers
- Assignment viewing
- Progress reports
- Parent-teacher meeting scheduling
- Fee online payment integration

### Styling
- Main styles are in `style.css`
- Uses CSS custom properties (variables) for easy theming
- Responsive design for mobile devices

## Support

For issues or questions:
1. Check the database structure matches the migration
2. Verify parent-student relationships are correctly linked
3. Ensure all required PHP extensions are enabled (mysqli)
4. Check PHP error logs for detailed error messages

## Version
Current Version: 1.0.0
Last Updated: October 2025

---

**Note**: Always backup your database before running migrations or making changes to the system.

