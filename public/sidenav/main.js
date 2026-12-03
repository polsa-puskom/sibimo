
        // Toggle sidebar for mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const mainSidebar = document.getElementById('mainSidebar');
        const mainContent = document.getElementById('mainContent');
        
        sidebarToggle.addEventListener('click', () => {
            mainSidebar.classList.toggle('active');
        });
        
        closeSidebar.addEventListener('click', () => {
            mainSidebar.classList.remove('active');
        });
        
        // Close sidebar when clicking outside
        document.addEventListener('click', (event) => {
            const isClickInsideSidebar = mainSidebar.contains(event.target);
            const isClickInsideToggle = sidebarToggle.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickInsideToggle && window.innerWidth < 992) {
                mainSidebar.classList.remove('active');
            }
        });