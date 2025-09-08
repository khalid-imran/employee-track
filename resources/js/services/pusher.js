import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Configure Pusher
window.Pusher = Pusher;

const echo = new Echo({
    broadcaster: 'pusher',
    key: '92e36874f658d2a5dfce',
    cluster: 'ap1',
    forceTLS: true,
    encrypted: true,
});

export default echo;
