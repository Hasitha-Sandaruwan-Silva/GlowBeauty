CREATE DATABASE IF NOT EXISTS glowbeauty_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE glowbeauty_db;

CREATE TABLE IF NOT EXISTS products (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    p_name        VARCHAR(255)   NOT NULL,
    p_price       DECIMAL(10,2)  NOT NULL,
    p_category    VARCHAR(100)   NOT NULL,
    p_image       VARCHAR(255)   NOT NULL,
    p_description TEXT           DEFAULT NULL,
    p_colors      VARCHAR(500)   DEFAULT NULL,
    created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (p_name, p_price, p_category, p_image, p_description, p_colors) VALUES
('Rose Glow Face Serum',        2850.00, 'Skincare',  'skincare1.jpg',  'Lightweight vitamin-enriched serum that brightens and hydrates your skin for a natural glow.', ''),
('Matte Velvet Lipstick',       1200.00, 'Makeup',    'images (2).jpg', 'Long-lasting matte formula with rich pigment. Feels comfortable all day long.', 'Ruby Red,Nude Beige,Berry Pink,Coral Bloom'),
('Hydra Boost Moisturizer',     3500.00, 'Skincare',  'images (3).jpg', 'Deep hydration moisturizer with hyaluronic acid and aloe vera for 24-hour moisture lock.', ''),
('Smokey Eye Palette',          4200.00, 'Makeup',    'images (4).jpg', '12 stunning shades from matte to shimmer — perfect for every occasion.', 'Smoke & Gold,Mauve Dreams,Champagne Glow'),
('Argan Oil Hair Mask',         1800.00, 'Haircare',  'haircare1.png',  'Restores damaged hair with pure Moroccan argan oil. Leaves hair silky soft and shiny.', ''),
('Bloom Eau de Parfum',         5500.00, 'Fragrance', 'fragrance1.jpg', 'A delicate floral fragrance with notes of rose, jasmine, and warm sandalwood.', ''),
('Vitamin C Brightening Cream', 3200.00, 'Skincare',  'images (7).jpg', 'Powerful vitamin C formula that fades dark spots and evens skin tone in 4 weeks.', ''),
('Curl Defining Hair Serum',    2100.00, 'Haircare',  'haircare2.jpg',  'Tames frizz and defines curls with lightweight formula. No crunch, no residue.', '');
