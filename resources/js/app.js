import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import './echo';

window.Echo.channel('users')
    .listen('NewUserRegistered', (e) => {
        console.log('New User Registered:', e.name);

        alert('New User Registered: ' + e.name);
        
    });
