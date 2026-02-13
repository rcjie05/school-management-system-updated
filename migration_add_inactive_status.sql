-- Migration Script: Add 'inactive' status and suspension fields to users table
-- Run this if you already have an existing database

USE school_management;

-- Alter the users table to add 'inactive' to the status enum
ALTER TABLE users 
MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'active', 'inactive') DEFAULT 'pending';

-- Add suspension/deactivation fields
ALTER TABLE users 
ADD COLUMN deactivated_until DATETIME NULL AFTER status,
ADD COLUMN deactivation_reason TEXT NULL AFTER deactivated_until;

-- Optional: Update any existing records if needed
-- For example, to mark specific users as inactive:
-- UPDATE users SET status = 'inactive' WHERE id IN (1, 2, 3);

SELECT 'Migration completed successfully! Suspension fields added.' as message;
