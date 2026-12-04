-- Run ONCE in phpMyAdmin (SQL tab) on your bakery database, so customers can sign up:
ALTER TABLE users MODIFY role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer';
