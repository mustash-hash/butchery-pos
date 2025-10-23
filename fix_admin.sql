-- Quick Fix: Reset Admin User
-- Run this SQL to fix admin login issues

-- Delete existing admin user if exists
DELETE FROM users WHERE username = 'admin';

-- Create new admin user with correct password hash for 'admin123'
INSERT INTO users (username, password, full_name, email, role, status) 
VALUES (
    'admin', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'System Administrator',
    'admin@butchery.com',
    'admin',
    'active'
);

-- Verify the user was created
SELECT 
    id,
    username,
    full_name,
    email,
    role,
    status,
    created_at
FROM users 
WHERE username = 'admin';

-- Expected result:
-- Username: admin
-- Password: admin123
-- Role: admin
-- Status: active
