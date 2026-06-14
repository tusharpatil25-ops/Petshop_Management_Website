-- Pet Shop Management System - Database Migrations v2.0
-- Run this AFTER importing petshop_management.sql

USE petshop_management;

-- Add stock quantity column for inventory tracking
ALTER TABLE pet_products
ADD COLUMN stock_quantity INT NOT NULL DEFAULT 50;

-- Set initial stock values for existing products
UPDATE pet_products SET stock_quantity = 50;
