console.log("ملف الجافا سكريبت مربوط صح!");

const searchInput = document.getElementById("search-input");

if (searchInput) {
    searchInput.addEventListener('input', () => {
        const filter = searchInput.value.toLowerCase();
        const recipes = document.querySelectorAll(".recipe-card");

        recipes.forEach(recipe => {
            // يحاول يلقى h3 داخل الكارد
            const titleElement = recipe.querySelector('h3');
            if (titleElement) {
                const title = titleElement.innerText.toLowerCase();
                if (title.includes(filter)) {
                    recipe.style.display = ""; 
                } else {
                    recipe.style.display = "none"; 
                }
            }
        });
    });
}