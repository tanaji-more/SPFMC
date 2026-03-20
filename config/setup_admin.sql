-- ============================================================
-- STEP 1: First run generate_hash.php to get your password hash
-- URL: http://localhost/spfmc/generate_hash.php
-- Then replace the hash below with the one generated
-- ============================================================

-- Remove any old admin
DELETE FROM users WHERE role = 'admin';

-- Insert admin (password will be set by PHP below - see instructions)
-- After running generate_hash.php, copy the hash and replace PASTE_HASH_HERE below

INSERT INTO users (
    client_id, first_name, last_name,
    mobile, email, pan,
    password_hash, role, kyc_status, status,
    city, state, created_at
) VALUES (
    'ADMIN001',
    'Siddharth', 'Pawar',
    '9999999999',
    'admin@spfmc.in',
    'AAAAA0000A',
    'PASTE_HASH_HERE',
    'admin',
    'verified',
    'active',
    'Pune', 'Maharashtra',
    NOW()
);

SELECT 'Admin created. Now update password_hash with value from generate_hash.php' as message;
