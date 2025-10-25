import Echo from 'laravel-echo';

window.Echo = new Echo({
    broadcaster: 'reverb',
    host: window.location.hostname + ':8080',
});

window.Echo.channel('sensor-data')
    .listen('.data.updated', (event) => {
        console.log('Data sensor baru:', event.data);
        document.getElementById('temp').innerText = event.data.temperature + '°C';
        document.getElementById('hum').innerText = event.data.humidity + '%';
    });
