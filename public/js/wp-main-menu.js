class GLMenu {
    
    menuStatic() {
        
        const menu = document.querySelector('header[data-elementor-type="header"]');
        const contentMenu = document.querySelector('#main-menu');
        const heightMenu = menu.clientHeight;
        
        window.addEventListener('scroll', function(e) {
            menu.classList.add('scroll-menu');
            contentMenu.classList.add('scroll-menu');
        });
        
    }
    
}

const glMenu = new GLMenu();
glMenu.menuStatic();