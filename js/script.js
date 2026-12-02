// ===== BUILD THE MENU CARDS =====
// The dishes come from js/menu.js (the menuItems array).
// menu.js must be loaded BEFORE this file in index.html.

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