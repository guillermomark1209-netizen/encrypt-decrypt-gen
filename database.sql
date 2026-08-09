-- =========================================================
-- CryptoGen - Database Schema
-- BSIT Student Project - Cryptography Generator
-- =========================================================
-- Instructions:
-- 1. Open psql or pgAdmin as a PostgreSQL superuser (e.g. postgres).
-- 2. Run:  CREATE DATABASE cryptography_db;
-- 3. Connect to it:  \c cryptography_db
-- 4. Run the rest of this file to create the tables.
-- =========================================================

-- Create the database (run this line separately if using psql,
-- since you cannot CREATE DATABASE and then \c in the same batch
-- through some clients).
-- CREATE DATABASE cryptography_db;

-- Connect to the database before running the statements below:
-- \c cryptography_db

-- Drop table if it already exists (useful when re-running during development)
DROP TABLE IF EXISTS users;

-- =========================================================
-- USERS TABLE
-- Stores registered accounts for CryptoGen.
-- Passwords are NEVER stored as plain text - only as
-- hashes produced by PHP's password_hash() function.
-- =========================================================
CREATE TABLE users (
    id          SERIAL PRIMARY KEY,
    username    VARCHAR(50)  UNIQUE NOT NULL,
    fullname    VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: index to speed up login lookups by username
-- (UNIQUE already creates an index automatically, but this
--  is here for clarity in case the UNIQUE constraint changes later)
CREATE INDEX IF NOT EXISTS idx_users_username ON users (username);

-- =========================================================
-- End of schema.
-- No seed/demo accounts are inserted here since passwords
-- must be created through register.php using password_hash().
-- =========================================================