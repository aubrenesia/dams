-- demo password:  password123
USE disaster_db;
UPDATE user SET password_hash = '$2y$10$o/T4sGFT4EQgWMU3TYBwoeR.1BmOL8VQxbVHGJt1iyXL2IAf4srmW' WHERE user_id > 0;
