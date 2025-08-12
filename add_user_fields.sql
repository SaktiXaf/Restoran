USE maemyuk;

-- Add name, alamat, and profile_pic columns to users table
ALTER TABLE users 
    ADD COLUMN name VARCHAR(100) NULL,
    ADD COLUMN alamat TEXT NULL,
    ADD COLUMN profile_pic VARCHAR(255) NULL DEFAULT 'daftar/assets/provile.png';
