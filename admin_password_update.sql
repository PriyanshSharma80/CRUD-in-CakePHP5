-- Update admin password hash
UPDATE users 
SET password = '$2y$10$ntk/oD9I5PWaS.C0u0Nny.6nYqQAD2IrN5YOJhotICyoS7OzPSkpi' 
WHERE email = 'admin@example.com' AND role = 'Admin';