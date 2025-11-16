// Typed text effect for brand name
var typed = new Typed("#brand_name", {
    strings: ["<b>THERAPIX CLINIC</b>"],
    typeSpeed: 200,
    backSpeed: 50,
    backDelay: 2000,
    fadeOut: true,
    loop: true,
    showCursor: false
});

// Scroll to top button visibility toggle
function scrollFunction() {
    var e = document.getElementById("back-to-top");
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        e.style.display = "block";
        setTimeout(() => e.classList.add("show"), 10);
    } else {
        e.classList.remove("show");
        setTimeout(() => e.style.display = "none", 500);
    }
}

// Handle mobile menu toggle
document.addEventListener("DOMContentLoaded", function () {
    let toggle = document.querySelector(".menu-toggle");
    let navLinks = document.querySelector(".nav-linkss");

    toggle.addEventListener("click", function () {
        navLinks.style.display = (navLinks.style.display === "block") ? "none" : "block";
    });
});

// Preloader logic
window.onload = function () {
    setTimeout(function () {
        document.getElementById("preloader").style.display = "none";
        document.getElementById("content").style.display = "block";
    }, 1000);
};

// Animate on scroll init
AOS.init({
    duration: 1000,
    easing: "ease-in-out",
    once: true
});

// Show back-to-top button on scroll
window.onscroll = scrollFunction;

// Scroll to top on click
// document.getElementById("back-to-top").onclick = function () {
//     document.body.scrollTop = 0;
//     document.documentElement.scrollTop = 0;
// };

document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('comment-form');
    const commentSection = document.getElementById('comment-section');

    // Load comments when page loads
    loadComments();

    // Handle form submission
    commentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = document.getElementById('name').value;
        const comment = document.getElementById('comment').value;
        const rating = document.getElementById('rating').value;
        
        submitComment(name, comment, rating);
    });

    // Function to submit a new comment
    function submitComment(name, comment, rating) {
        fetch('../../assets/comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                name: name,
                comment: comment,
                rating: rating
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear form
                commentForm.reset();
                // Reload comments
                loadComments();
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Function to load all comments
    function loadComments() {
        fetch('../../assets/comment.php')
            .then(response => response.json())
            .then(comments => {
                commentSection.innerHTML = '';
                
                if (comments.length === 0) {
                    commentSection.innerHTML = '<p>No comments yet. Be the first to comment!</p>';
                    return;
                }
                
                comments.forEach(comment => {
                    const commentDiv = document.createElement('div');
                    commentDiv.className = 'comment';
                    commentDiv.innerHTML = `
                        <h4>${comment.name}</h4>
                        <div class="rating">${getStars(comment.rating)}</div>
                        <p>${comment.comment}</p>
                        <small>${new Date(comment.created_at).toLocaleString()}</small>
                        <hr>
                    `;
                    commentSection.appendChild(commentDiv);
                });
            })
            .catch(error => console.error('Error:', error));
    }

    // Helper function to convert rating to stars
    function getStars(rating) {
        return '⭐'.repeat(rating);
    }
});
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.querySelector('.search-btn');
    const dropdown = document.getElementById('suggestionsDropdown');
    let debounceTimer;
    let activeSuggestionIndex = -1;
    let currentSuggestions = [];

    // Sample API endpoint - replace with your actual endpoint
    const API_URL = 'https://your-api-endpoint.com/search?query=';

    // Mock data for demonstration - replace with actual API calls
    const mockData = {
        "Services": [
            { name: "Cognitive Behavioral Therapy (CBT)", id: "cbt", type: "service" },
            { name: "Couple Therapy", id: "couple", type: "service" },
            { name: "Child Therapy", id: "child", type: "service" },
            { name: "Solo Therapy", id: "solo", type: "service" },
            { name: "Anxiety Treatment", id: "anxiety", type: "service" },
            { name: "Stress Management", id: "stress", type: "service" }
        ],
        "Products": [
            { name: "Therapy Journal", id: "journal-1", type: "product" },
            { name: "Relaxation Tools Kit", id: "relax-kit", type: "product" },
            { name: "Mindfulness Workbook", id: "workbook-mind", type: "product" }
        ],
        "Professionals": [
            { name: "Dr. Sarah Johnson", id: "dr-johnson", type: "professional", specialty: "Anxiety Disorders" },
            { name: "Dr. Michael Chen", id: "dr-chen", type: "professional", specialty: "Child Psychology" },
            { name: "Dr. Emily Wilson", id: "dr-wilson", type: "professional", specialty: "Couple Counseling" }
        ]
    };

    // Event listeners
    searchInput.addEventListener('input', handleInput);
    searchInput.addEventListener('keydown', handleKeyDown);
    searchBtn.addEventListener('click', handleSearchSubmit);
    dropdown.addEventListener('click', handleSuggestionClick);

    function handleInput(e) {
        clearTimeout(debounceTimer);
        const query = e.target.value.trim();
        
        if (query.length < 2) {
            dropdown.style.display = 'none';
            return;
        }
        
        debounceTimer = setTimeout(() => {
            fetchSuggestions(query);
        }, 300);
    }

    async function fetchSuggestions(query) {
        // In a real implementation, you would fetch from your API:
        // const response = await fetch(API_URL + encodeURIComponent(query));
        // const data = await response.json();
        
        // For this example, we'll filter the mock data
        const filteredData = {
            "Services": mockData.Services.filter(item => 
                item.name.toLowerCase().includes(query.toLowerCase())
            ),
            "Products": mockData.Products.filter(item => 
                item.name.toLowerCase().includes(query.toLowerCase())
            ),
            "Professionals": mockData.Professionals.filter(item => 
                item.name.toLowerCase().includes(query.toLowerCase()) || 
                item.specialty.toLowerCase().includes(query.toLowerCase())
            )
        };
        
        displaySuggestions(filteredData);
    }

    function displaySuggestions(data) {
        dropdown.innerHTML = '';
        currentSuggestions = [];
        
        let hasResults = false;
        
        // Add Services category if there are results
        if (data.Services.length > 0) {
            hasResults = true;
            const categoryDiv = document.createElement('div');
            categoryDiv.className = 'suggestion-category';
            categoryDiv.textContent = 'Services';
            dropdown.appendChild(categoryDiv);
            
            data.Services.forEach(service => {
                currentSuggestions.push(service);
                const item = createSuggestionItem(service, 'fa-heart-circle-plus');
                dropdown.appendChild(item);
            });
        }
        
        // Add Products category if there are results
        if (data.Products.length > 0) {
            hasResults = true;
            const categoryDiv = document.createElement('div');
            categoryDiv.className = 'suggestion-category';
            categoryDiv.textContent = 'Products';
            dropdown.appendChild(categoryDiv);
            
            data.Products.forEach(product => {
                currentSuggestions.push(product);
                const item = createSuggestionItem(product, 'fa-basket-shopping');
                dropdown.appendChild(item);
            });
        }
        
        // Add Professionals category if there are results
        if (data.Professionals.length > 0) {
            hasResults = true;
            const categoryDiv = document.createElement('div');
            categoryDiv.className = 'suggestion-category';
            categoryDiv.textContent = 'Professionals';
            dropdown.appendChild(categoryDiv);
            
            data.Professionals.forEach(professional => {
                currentSuggestions.push(professional);
                const item = createSuggestionItem(professional, 'fa-user-doctor');
                dropdown.appendChild(item);
            });
        }
        
        if (!hasResults) {
            const noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.textContent = 'No results found';
            dropdown.appendChild(noResults);
        }
        
        dropdown.style.display = 'block';
        searchInput.setAttribute('aria-expanded', 'true');
    }

    function createSuggestionItem(item, iconClass) {
        const div = document.createElement('div');
        div.className = 'suggestion-item';
        div.setAttribute('role', 'option');
        div.setAttribute('data-id', item.id);
        div.setAttribute('data-type', item.type);
        
        div.innerHTML = `
            <i class="fa-solid ${iconClass} suggestion-icon"></i>
            <div>
                <div>${item.name}</div>
                ${item.specialty ? `<div class="suggestion-specialty">${item.specialty}</div>` : ''}
            </div>
        `;
        
        return div;
    }

    function handleKeyDown(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            navigateSuggestions(1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            navigateSuggestions(-1);
        } else if (e.key === 'Enter') {
            if (activeSuggestionIndex >= 0 && activeSuggestionIndex < currentSuggestions.length) {
                selectSuggestion(currentSuggestions[activeSuggestionIndex]);
            } else {
                handleSearchSubmit();
            }
        } else if (e.key === 'Escape') {
            dropdown.style.display = 'none';
            searchInput.setAttribute('aria-expanded', 'false');
            activeSuggestionIndex = -1;
        }
    }

    function navigateSuggestions(direction) {
        const items = dropdown.querySelectorAll('.suggestion-item');
        
        if (items.length === 0) return;
        
        // Remove active class from current item
        if (activeSuggestionIndex >= 0) {
            items[activeSuggestionIndex].classList.remove('active');
        }
        
        // Calculate new index
        activeSuggestionIndex += direction;
        
        // Handle bounds
        if (activeSuggestionIndex < 0) {
            activeSuggestionIndex = items.length - 1;
        } else if (activeSuggestionIndex >= items.length) {
            activeSuggestionIndex = 0;
        }
        
        // Add active class to new item
        items[activeSuggestionIndex].classList.add('active');
        items[activeSuggestionIndex].focus();
        
        // Scroll into view if needed
        items[activeSuggestionIndex].scrollIntoView({
            block: 'nearest'
        });
    }

    function handleSuggestionClick(e) {
        const item = e.target.closest('.suggestion-item');
        if (item) {
            const id = item.getAttribute('data-id');
            const type = item.getAttribute('data-type');
            const selectedItem = currentSuggestions.find(s => s.id === id && s.type === type);
            if (selectedItem) {
                selectSuggestion(selectedItem);
            }
        }
    }

    function selectSuggestion(item) {
        console.log('Selected:', item);
        // In a real implementation, you would redirect to the appropriate page
        // For services: /services/{id}
        // For products: /products/{id}
        // For professionals: /professionals/{id}
        // Or for general search: /search?q={query}
        
        dropdown.style.display = 'none';
        searchInput.setAttribute('aria-expanded', 'false');
        activeSuggestionIndex = -1;
        
        // Example redirect:
        // window.location.href = `/${item.type}/${item.id}`;
    }

    function handleSearchSubmit() {
        const query = searchInput.value.trim();
        if (query) {
            console.log('Searching for:', query);
            // In a real implementation, redirect to search results
            // window.location.href = `/search?q=${encodeURIComponent(query)}`;
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            dropdown.style.display = 'none';
            searchInput.setAttribute('aria-expanded', 'false');
            activeSuggestionIndex = -1;
        }
    });
});
