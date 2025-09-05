document.addEventListener('DOMContentLoaded', function() {
    const cuisineButtons = document.querySelectorAll('.cuisine-category .btn');
    const recipeList = document.getElementById('recipe-list');


    // Simulated recipe data (replace with actual data)
    const recipes = {
        indian: [
            { name: 'Butter Chicken', description: 'Creamy and flavorful Indian curry' },
            { name: 'Palak Paneer', description: 'Spinach and cottage cheese curry' },
            { name: 'Biryani', description: 'Fragrant rice dish with spices and meat/vegetables' }
            // Add more Indian recipes as needed
        ],

        italian: [
            { name: 'Spaghetti Carbonara', description: 'Pasta with creamy sauce and bacon' },
            { name: 'Margherita Pizza', description: 'Classic pizza with tomato, mozzarella, and basil' },
            { name: 'Tiramisu', description: 'Coffee-flavored Italian dessert' }
            // Add more Italian recipes as needed
        ],
         };

    // Function to display recipes based on selected cuisine
    function displayRecipes(cuisine) {
        recipeList.innerHTML = ''; // Clear previous recipes

        if (recipes[cuisine]) {
            recipes[cuisine].forEach(recipe => {
                const recipeCard = document.createElement('div');
                recipeCard.classList.add('recipe-card');
                recipeCard.innerHTML = `
                    <h3>${recipe.name}</h3>
                    <p>${recipe.description}</p>
                `;
                recipeList.appendChild(recipeCard);
            });
        } else {
            const noRecipesMessage = document.createElement('p');
            noRecipesMessage.textContent = 'No recipes found for this cuisine.';
            recipeList.appendChild(noRecipesMessage);
        }
    }

    // Event listener for cuisine buttons
    cuisineButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            const cuisine = this.getAttribute('data-cuisine');
            displayRecipes(cuisine);
        });
    });
});
