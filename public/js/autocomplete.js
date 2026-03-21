/**
 * Global Autocomplete Search
 */
document.addEventListener('DOMContentLoaded', function() {
    const autocompleteInputs = document.querySelectorAll('[data-autocomplete]');
    
    autocompleteInputs.forEach(input => {
        const type = input.dataset.autocomplete;
        const suggestionContainer = document.createElement('div');
        suggestionContainer.className = 'autocomplete-suggestions';
        input.parentNode.style.position = 'relative';
        input.parentNode.appendChild(suggestionContainer);
        
        let debounceTimer;
        
        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            
            if (query.length < 2) {
                suggestionContainer.innerHTML = '';
                suggestionContainer.classList.remove('active');
                return;
            }
            
            debounceTimer = setTimeout(() => {
                fetchSuggestions(query, type, suggestionContainer, input);
            }, 300);
        });
        
        // Close suggestions on blur / outside click
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !suggestionContainer.contains(e.target)) {
                suggestionContainer.classList.remove('active');
            }
        });
    });
    
    async function fetchSuggestions(query, type, container, input) {
        try {
            const response = await fetch(`/search/suggestions?q=${encodeURIComponent(query)}&type=${type}`);
            const data = await response.json();
            
            if (data.length > 0) {
                renderSuggestions(data, container, input);
            } else {
                container.innerHTML = '';
                container.classList.remove('active');
            }
        } catch (error) {
            console.error('Error fetching suggestions:', error);
        }
    }
    
    function renderSuggestions(items, container, input) {
        container.innerHTML = '';
        container.classList.add('active');
        
        items.forEach(item => {
            const div = document.createElement('div');
            div.className = 'suggestion-item';
            
            const img = item.image_url ? `<img src="${item.image_url}" class="suggestion-img">` : '';
            const rating = item.rating ? `<span class="suggestion-meta"><i class="bi bi-star-fill text-warning me-1"></i>${item.rating}</span>` : '';
            const price = item.price ? `<span class="suggestion-meta">$${item.price}</span>` : '';
            
            div.innerHTML = `
                ${img}
                <div class="suggestion-content">
                    <div class="suggestion-text">${item.text}</div>
                    ${rating || price}
                </div>
            `;
            
            div.addEventListener('click', () => {
                input.value = item.text;
                container.classList.remove('active');
                if (item.url) {
                    window.location.href = item.url;
                }
            });
            
            container.appendChild(div);
        });
    }
});
