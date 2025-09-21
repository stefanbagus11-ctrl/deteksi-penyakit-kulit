// Navigation functionality
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all nav items
                document.querySelectorAll('.nav-item').forEach(nav => {
                    nav.classList.remove('text-blue-600');
                    nav.classList.add('text-gray-600', 'hover:text-gray-900');
                    const indicator = nav.querySelector('div');
                    if (indicator) indicator.remove();
                });
                
                // Add active class to clicked item
                this.classList.remove('text-gray-600', 'hover:text-gray-900');
                this.classList.add('text-blue-600');
                
                // Add indicator
                const indicator = document.createElement('div');
                indicator.className = 'absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full';
                this.appendChild(indicator);
            });
        });

        // Dropdown functionality
        const userDropdown = document.getElementById('userDropdown');
        const dropdownMenu = document.getElementById('dropdownMenu');

        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            dropdownMenu.classList.remove('show');
        });

        // Prevent dropdown from closing when clicking inside
        dropdownMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Add stagger animation to feature cards
        const featureCards = document.querySelectorAll('.feature-card');
        featureCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 200}ms`;
        });
