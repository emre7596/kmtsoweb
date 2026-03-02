-- Add file_url column to news, announcements, and events tables
ALTER TABLE news ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;
ALTER TABLE announcements ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;
ALTER TABLE events ADD COLUMN IF NOT EXISTS file_url VARCHAR(255) DEFAULT NULL AFTER image_url;





