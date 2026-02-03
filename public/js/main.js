  
        document.addEventListener('DOMContentLoaded', function() {
            // Service tabs functionality
            const serviceTabs = document.querySelectorAll('.service-tab');
            const serviceContents = document.querySelectorAll('.service-content');
            
            serviceTabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const serviceId = tab.getAttribute('data-service');
                    
                    // Update active tab
                    serviceTabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    
                    // Show corresponding content
                    serviceContents.forEach(content => {
                        content.classList.remove('active');
                    });
                    document.getElementById(`${serviceId}-service`).classList.add('active');
                });
            });
            
          
            
            // Back to top button
            const backToTopButton = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
                }
            });
            
            // Smooth scroll for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                        
                        // Update active nav link
                        document.querySelectorAll('.nav-link').forEach(link => {
                            link.classList.remove('active');
                        });
                        this.classList.add('active');
                    }
                });
            });
            
            // Initialize modal
            const portfolioModal = new bootstrap.Modal(document.getElementById('portfolioModal'));
            
            // Open portfolio modal function
            window.openPortfolioModal = function() {
                portfolioModal.show();
            };
            
            // Add loading animation to cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, observerOptions);
            
            // Observe elements for animation
            document.querySelectorAll('.work-card, .reason-box, .client-logo-container').forEach(el => {
                observer.observe(el);
            });
        });
 
     
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.service-tab');
    const contents = document.querySelectorAll('.service-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const service = tab.getAttribute('data-service');

            // remove active classes
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));

            // activate selected tab
            tab.classList.add('active');
            document.getElementById(service + '-service')?.classList.add('active');
        });
    });
});
