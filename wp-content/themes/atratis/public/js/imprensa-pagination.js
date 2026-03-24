document.addEventListener('DOMContentLoaded', function() {
    const gridContainer = document.getElementById('imprensa-grid-container');
    const paginationContainer = document.querySelector('.secao-imprensa__pagination');

    if (!gridContainer || !paginationContainer) return;

    // Delegate click event to the pagination container
    paginationContainer.addEventListener('click', function(e) {
        // Find the closest anchor tag with class 'page-numbers'
        const link = e.target.closest('a.page-numbers');
        
        if (!link) return; // If it's not a link, do nothing
        
        e.preventDefault();
        
        const href = link.getAttribute('href');
        let page = 1;
        
        try {
            // Try to extract page number from URL
            const url = new URL(href, window.location.origin);
            
            // Check for ?paged=X
            if (url.searchParams.has('paged')) {
                page = url.searchParams.get('paged');
            } else {
                // Check for /page/X/
                const match = url.pathname.match(/\/page\/(\d+)/);
                if (match) {
                    page = match[1];
                }
            }
        } catch (error) {
            console.error('Error parsing pagination URL:', error);
            return;
        }

        // Add loading state
        gridContainer.style.opacity = '0.5';
        gridContainer.style.pointerEvents = 'none';

        // Prepare AJAX request
        const formData = new URLSearchParams();
        formData.append('action', 'load_imprensa_page');
        formData.append('paged', page);

        fetch(atratis_ajax.ajax_url, {
            method: 'POST',
            body: formData,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update grid content
                gridContainer.innerHTML = data.data.html;
                
                // Update pagination HTML
                paginationContainer.innerHTML = data.data.pagination_html;
                
                // Scroll smoothly to the top of the section
                const section = gridContainer.closest('.secao-imprensa');
                if (section) {
                    const offset = 100; // Ajuste para o header fixo, se existir
                    const bodyRect = document.body.getBoundingClientRect().top;
                    const elementRect = section.getBoundingClientRect().top;
                    const elementPosition = elementRect - bodyRect;
                    const offsetPosition = elementPosition - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            } else {
                console.error('AJAX Error:', data.data.message);
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
        })
        .finally(() => {
            // Remove loading state
            gridContainer.style.opacity = '1';
            gridContainer.style.pointerEvents = 'auto';
        });
    });
});
