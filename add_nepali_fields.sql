-- Add Nepali language fields to articles table
ALTER TABLE articles 
ADD COLUMN title_np TEXT AFTER title,
ADD COLUMN content_np LONGTEXT AFTER content;

-- Add Nepali language fields to categories table  
ALTER TABLE categories
ADD COLUMN name_np VARCHAR(255) AFTER name;