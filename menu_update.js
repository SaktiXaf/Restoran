// Function to refresh menu items
function refreshMenu() {
    fetch('refresh_menu.php')
        .then(response => response.json())
        .then(data => {
            // Update each category section
            Object.keys(data).forEach(category => {
                const categorySection = document.getElementById(category.toLowerCase().replace(' ', '-') + '-section');
                if (categorySection) {
                    let menuHtml = '';
                    data[category].forEach(item => {
                        menuHtml += `
                            <div class="menu-item">
                                <img src="${item.image_path}" alt="${item.name}" class="menu-image">
                                <div class="menu-info">
                                    <h3>${item.name}</h3>
                                    <p>${item.description}</p>
                                    <p class="price">Rp ${parseFloat(item.price).toLocaleString()}</p>
                                    <button onclick="addToCart(${item.id}, '${item.name}', ${item.price})" class="add-to-cart-btn">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    const menuContainer = categorySection.querySelector('.menu-items');
                    if (menuContainer) {
                        menuContainer.innerHTML = menuHtml;
                    }
                }
            });
        })
        .catch(error => console.error('Error refreshing menu:', error));
}

// Check for menu updates every 5 seconds
setInterval(refreshMenu, 5000);
