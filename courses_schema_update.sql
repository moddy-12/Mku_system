-- Add course code column to existing courses table
ALTER TABLE courses 
ADD COLUMN IF NOT EXISTS code VARCHAR(20) UNIQUE;