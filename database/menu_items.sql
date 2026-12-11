-- =====================================================
-- database/menu_items.sql — Spice Garden menu table
-- Safe to run again: it won't create duplicates.
-- =====================================================
CREATE TABLE IF NOT EXISTS menu_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL UNIQUE,
    description  VARCHAR(255) NOT NULL,
    price        INT UNSIGNED NOT NULL,
    image        VARCHAR(500) NOT NULL,
    category     ENUM('food', 'dessert', 'drink') NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO menu_items (name, description, price, image, category) VALUES
-- ----- Food -----
('Classic Burger', 'Fresh and juicy burger with cheese.', 199, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600', 'food'),
('Italian Pizza', 'Delicious pizza with cheese and toppings.', 299, 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600', 'food'),
('Fresh Salad', 'Healthy salad with fresh vegetables.', 149, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600', 'food'),
('Chicken Biryani', 'Fragrant basmati rice cooked with spiced chicken.', 279, 'https://images.unsplash.com/photo-1563379091339-03246963d51a?w=600', 'food'),
('Paneer Butter Masala', 'Soft paneer in a rich, creamy tomato gravy.', 249, 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600', 'food'),
('Crispy Samosa', 'Golden pastry filled with spiced potatoes (2 pcs).', 79, 'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600', 'food'),
('Tandoori Kebabs', 'Smoky grilled kebabs with mint chutney.', 299, 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600', 'food'),
('Veggie Supreme Pizza', 'Loaded with capsicum, onion, olives and corn.', 329, 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600', 'food'),
('Masala Dosa', 'Crispy rice crepe filled with spiced potato, served with chutney and sambar.', 149, 'https://images.unsplash.com/photo-1630383249896-424e482df921?w=600', 'food'),
-- ----- Desserts -----
('Chocolate Delight', 'Rich chocolate dessert, perfect to end your meal.', 159, 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=600', 'dessert'),
('Ice Cream Sundae', 'Three scoops with chocolate sauce and nuts.', 139, 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?w=600', 'dessert'),
('Blueberry Cheesecake', 'Creamy cheesecake topped with blueberry sauce.', 189, 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=600', 'dessert'),
('Fruit Parfait', 'Layers of yoghurt, fresh fruit and crunchy granola.', 149, 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600', 'dessert'),
-- ----- Drinks -----
('Fresh Lime Mocktail', 'Cool and refreshing lime and mint drink.', 99, 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=600', 'drink'),
('Cappuccino', 'Freshly brewed coffee with frothy milk.', 119, 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600', 'drink'),
('Mango Smoothie', 'Thick and creamy smoothie made with ripe mangoes.', 129, 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=600', 'drink'),
('Peach Iced Tea', 'Chilled tea with a sweet peach flavour.', 109, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600', 'drink');