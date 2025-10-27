-- Database Migration Script: Fix students table request_date fields
-- Run this SQL script on your deployed database

-- Step 1: Add default values to request_date field
ALTER TABLE `students` 
MODIFY COLUMN `request_date` varchar(30) NOT NULL DEFAULT '2024-01-01';

-- Step 2: Add default values to request_time field  
ALTER TABLE `students` 
MODIFY COLUMN `request_time` varchar(30) NOT NULL DEFAULT '00:00:00';

-- Step 3: Add default values to request field
ALTER TABLE `students` 
MODIFY COLUMN `request` varchar(20) NOT NULL DEFAULT 'approved';

-- Step 4: Update existing records that might have empty values
UPDATE `students` SET 
    `request_date` = COALESCE(NULLIF(`request_date`, ''), '2024-01-01'),
    `request_time` = COALESCE(NULLIF(`request_time`, ''), '00:00:00'),
    `request` = COALESCE(NULLIF(`request`, ''), 'approved')
WHERE `request_date` = '' OR `request_time` = '' OR `request` = '';

-- Verify the changes
DESCRIBE `students`;

