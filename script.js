// ===== MENU DATA =====
// Each dish is one object: { name, description, price, image, category }
// To add a dish: copy one line, paste it, and change the details.

const menuItems = [
    // ----- Food -----
    { name: "Classic Burger", description: "Fresh and juicy burger with cheese.", price: 199, image: "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600", category: "food" },
    { name: "Italian Pizza", description: "Delicious pizza with cheese and toppings.", price: 299, image: "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600", category: "food" },
    { name: "Fresh Salad", description: "Healthy salad with fresh vegetables.", price: 149, image: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600", category: "food" },
    { name: "Chicken Biryani", description: "Fragrant basmati rice cooked with spiced chicken.", price: 279, image: "https://images.unsplash.com/photo-1563379091339-03246963d51a?w=600", category: "food" },
    { name: "Paneer Butter Masala", description: "Soft paneer in a rich, creamy tomato gravy.", price: 249, image: "https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600", category: "food" },
    { name: "Crispy Samosa", description: "Golden pastry filled with spiced potatoes (2 pcs).", price: 79, image: "https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600", category: "food" },
    { name: "Tandoori Kebabs", description: "Smoky grilled kebabs with mint chutney.", price: 299, image: "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600", category: "food" },
    { name: "Veggie Supreme Pizza", description: "Loaded with capsicum, onion, olives and corn.", price: 329, image: "https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600", category: "food" },
    { name: "Masala Dosa", description: "Crispy rice crepe filled with spiced potato, served with chutney and sambar.", price: 149, image: "https://images.unsplash.com/photo-1630383249896-424e482df921?w=600", category: "food" },

    // ----- Desserts -----
    { name: "Chocolate Delight", description: "Rich chocolate dessert, perfect to end your meal.", price: 159, image: "https://images.unsplash.com/photo-1551024601-bec78aea704b?w=600", category: "dessert" },
    { name: "Ice Cream Sundae", description: "Three scoops with chocolate sauce and nuts.", price: 139, image: "https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?w=600", category: "dessert" },
    { name: "Blueberry Cheesecake", description: "Creamy cheesecake topped with blueberry sauce.", price: 189, image: "https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=600", category: "dessert" },
    { name: "Fruit Parfait", description: "Layers of yoghurt, fresh fruit and crunchy granola.", price: 149, image: "https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600", category: "dessert" },

    // ----- Drinks -----
    { name: "Fresh Lime Mocktail", description: "Cool and refreshing lime and mint drink.", price: 99, image: "https://images.unsplash.com/photo-1544145945-f90425340c7e?w=600", category: "drink" },
    { name: "Cappuccino", description: "Freshly brewed coffee with frothy milk.", price: 119, image: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600", category: "drink" },
    { name: "Mango Smoothie", description: "Thick and creamy smoothie made with ripe mangoes.", price: 129, image: "https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=600", category: "drink" },
    { name: "Peach Iced Tea", description: "Chilled tea with a sweet peach flavour.", price: 109, image: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600", category: "drink" }
];


// ===== BUILD THE MENU CARDS =====

// 1. Find the empty box in index.html where the cards will go
const menuContainer = document.getElementById("menu-container");

// 2. Make one card's HTML for one dish
function createCard(item) {
    return `
        <div class="food-card">
            <img src="${item.image}" alt="${item.name}">
            <h3>${item.name}</h3>
            <p>${item.description}</p>
            <h4>₹${item.price}</h4>
        </div>
    `;
}

// 3. Loop through every dish, make its card, and put all cards in the box
function showMenu(items) {
    menuContainer.innerHTML = items.map(createCard).join("");
}

// 4. Run it when the page loads
showMenu(menuItems);