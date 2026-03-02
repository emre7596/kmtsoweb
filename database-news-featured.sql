-- Add is_featured column to news table
ALTER TABLE news ADD COLUMN is_featured BOOLEAN DEFAULT FALSE AFTER status;

-- Add index for better performance
CREATE INDEX idx_news_featured ON news(is_featured, status);





