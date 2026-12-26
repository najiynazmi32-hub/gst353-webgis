const reportMap = L.map('reportMap').setView([4.35717, 100.95564], 15);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(reportMap);

let pin;

reportMap.on('click', (e) => {
    const lat = e.latlng.lat;
    const lon = e.latlng.wrap().lng;
    document.getElementById('lat').value = lat.toFixed(6);
    document.getElementById('lon').value = lon.toFixed(6);
    if (pin) {
        pin.setLatLng([lat, lon]);
    } else {
        pin = L.marker([lat, lon]).addTo(reportMap);
    }
});

const photo = document.getElementById('photo');
const preview = document.getElementById('preview');
let previewUrl;

photo.addEventListener('change', () => {
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    preview.hidden = true;
    preview.removeAttribute('src');

    const file = photo.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152) {
        alert('Choose a JPEG or PNG up to 2 MB.');
        photo.value = '';
        return;
    }

    previewUrl = URL.createObjectURL(file);
    preview.src = previewUrl;
    preview.hidden = false;
});

window.addEventListener('gisResize', () => reportMap.invalidateSize());