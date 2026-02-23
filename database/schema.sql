-- Travel India Database Schema

CREATE DATABASE IF NOT EXISTS travel_india;
USE travel_india;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Packages table
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    discount_price DECIMAL(10, 2),
    duration VARCHAR(50),
    image VARCHAR(255),
    rating DECIMAL(3, 2) DEFAULT 0.00,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    destination VARCHAR(200) NOT NULL,
    no_of_persons INT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    arrival_date DATE NOT NULL,
    departure_date DATE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    package_id INT,
    name VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    image VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
);

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery table
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    image VARCHAR(255) NOT NULL,
    location VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user. Run create-admin.php to set password to admin123 if needed.
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@travelindia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample packages - Sabarkantha & Gujarat
INSERT INTO packages (title, location, description, price, discount_price, duration, image, rating) VALUES
('Polo Forest Trek & Camping', 'Polo Forest', 'Explore the lush Polo Forest with guided trek and overnight camping. Perfect for nature lovers and weekend getaways from Ahmedabad.', 2500.00, 1999.00, '2 Days 1 Night', 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800', 5.00),
('Khedbrahma Temple Tour', 'Khedbrahma', 'Visit the ancient Sun Temple and other heritage sites in Khedbrahma, Sabarkantha. Includes transport and guide.', 1200.00, 999.00, '1 Day', 'https://images.unsplash.com/photo-1548013146-72439968b0b7?w=800', 4.50),
('Idar Fort & Heritage', 'Idar', 'Heritage tour of Idar Fort and surrounding historical sites. Half-day and full-day options available.', 1500.00, 1299.00, '1 Day', 'https://images.unsplash.com/photo-1566507592333-c8c3280e2ecd?w=800', 4.00),
('Himmatnagar City & Around', 'Himmatnagar', 'Sightseeing in and around Himmatnagar, district headquarters of Sabarkantha. Local markets and landmarks.', 800.00, 699.00, '1 Day', 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800', 4.00),
('Polo Forest Weekend Package', 'Polo Forest', '2N/3D package with accommodation, meals, trek and campfire. Ideal for groups and families.', 4500.00, 3999.00, '3 Days 2 Nights', 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800', 5.00),
('Modasa & Malpur Tour', 'Modasa', 'Day trip to Modasa and Malpur area. Scenic drive and local sightseeing in Sabarkantha.', 1100.00, 899.00, '1 Day', 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800', 4.00),
('Gujarat Hills Explorer', 'Sabarkantha', 'Multi-day tour covering Polo Forest, Khedbrahma, Idar and scenic spots across Sabarkantha district.', 6500.00, 5499.00, '4 Days 3 Nights', 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800', 4.50);

-- Insert sample gallery items - Sabarkantha & Gujarat
INSERT INTO gallery (title, description, image, location) VALUES
('Polo Forest', 'Lush green Polo Forest — popular trekking and camping destination in Sabarkantha.', 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800', 'Polo Forest'),
('Khedbrahma Temple', 'Ancient Sun Temple and heritage at Khedbrahma.', 'https://images.unsplash.com/photo-1548013146-72439968b0b7?w=800', 'Khedbrahma'),
('Idar Fort', 'Historical Idar Fort and surrounding heritage sites.', 'https://images.unsplash.com/photo-1566507592333-c8c3280e2ecd?w=800', 'Idar'),
('Himmatnagar', 'Himmatnagar — headquarters of Sabarkantha district.', 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800', 'Himmatnagar'),
('Forest Trail', 'Scenic trails and nature in Sabarkantha.', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800', 'Sabarkantha'),
('Camping', 'Camping under the stars at Polo Forest.', 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=800', 'Polo Forest'),
('Gujarat Hills', 'Hills and landscapes of Gujarat.', 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=800', 'Gujarat'),
('Travel with us', 'Comfortable travel across Sabarkantha.', 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800', 'Sabarkantha');
