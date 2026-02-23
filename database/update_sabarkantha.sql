-- Run this in phpMyAdmin to update existing site to Sabarkantha content
-- (Only run if you already have travel_india database with old packages/gallery)

USE travel_india;

-- Update packages to Sabarkantha (delete old and insert new)
DELETE FROM packages;
INSERT INTO packages (title, location, description, price, discount_price, duration, image, rating) VALUES
('Polo Forest Trek & Camping', 'Polo Forest', 'Explore the lush Polo Forest with guided trek and overnight camping. Perfect for nature lovers and weekend getaways from Ahmedabad.', 2500.00, 1999.00, '2 Days 1 Night', 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800', 5.00),
('Khedbrahma Temple Tour', 'Khedbrahma', 'Visit the ancient Sun Temple and other heritage sites in Khedbrahma, Sabarkantha. Includes transport and guide.', 1200.00, 999.00, '1 Day', 'https://images.unsplash.com/photo-1548013146-72439968b0b7?w=800', 4.50),
('Idar Fort & Heritage', 'Idar', 'Heritage tour of Idar Fort and surrounding historical sites. Half-day and full-day options available.', 1500.00, 1299.00, '1 Day', 'https://images.unsplash.com/photo-1566507592333-c8c3280e2ecd?w=800', 4.00),
('Himmatnagar City & Around', 'Himmatnagar', 'Sightseeing in and around Himmatnagar, district headquarters of Sabarkantha. Local markets and landmarks.', 800.00, 699.00, '1 Day', 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800', 4.00),
('Polo Forest Weekend Package', 'Polo Forest', '2N/3D package with accommodation, meals, trek and campfire. Ideal for groups and families.', 4500.00, 3999.00, '3 Days 2 Nights', 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800', 5.00),
('Modasa & Malpur Tour', 'Modasa', 'Day trip to Modasa and Malpur area. Scenic drive and local sightseeing in Sabarkantha.', 1100.00, 899.00, '1 Day', 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800', 4.00),
('Gujarat Hills Explorer', 'Sabarkantha', 'Multi-day tour covering Polo Forest, Khedbrahma, Idar and scenic spots across Sabarkantha district.', 6500.00, 5499.00, '4 Days 3 Nights', 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800', 4.50);

-- Update gallery to Sabarkantha
DELETE FROM gallery;
INSERT INTO gallery (title, description, image, location) VALUES
('Polo Forest', 'Lush green Polo Forest — popular trekking and camping destination in Sabarkantha.', 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800', 'Polo Forest'),
('Khedbrahma Temple', 'Ancient Sun Temple and heritage at Khedbrahma.', 'https://images.unsplash.com/photo-1548013146-72439968b0b7?w=800', 'Khedbrahma'),
('Idar Fort', 'Historical Idar Fort and surrounding heritage sites.', 'https://images.unsplash.com/photo-1566507592333-c8c3280e2ecd?w=800', 'Idar'),
('Himmatnagar', 'Himmatnagar — headquarters of Sabarkantha district.', 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800', 'Himmatnagar'),
('Forest Trail', 'Scenic trails and nature in Sabarkantha.', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800', 'Sabarkantha'),
('Camping', 'Camping under the stars at Polo Forest.', 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800', 'Polo Forest'),
('Gujarat Hills', 'Hills and landscapes of Gujarat.', 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800', 'Gujarat'),
('Travel with us', 'Comfortable travel across Sabarkantha.', 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800', 'Sabarkantha');
