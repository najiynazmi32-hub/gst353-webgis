const campus = [4.35717, 100.95564];
const map = L.map('map').setView(campus, 15);

const osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const info = document.getElementById('mapInfo');

const spatialLayer = L.geoJSON(null, {
    style: { color: 'red', weight: 3, fillColor: 'yellow', fillOpacity: 0.5 },
    onEachFeature(feature, layer) {
        const popup = document.createElement('div');
        popup.textContent = 'Name: ' + feature.properties.name + ' | ID: ' + feature.properties.id;
        layer.bindPopup(popup);
        layer.on('click', () => {
            info.textContent = popup.textContent;
        });
    }
}).addTo(map);

const reports = L.geoJSON(null, {
    onEachFeature(feature, layer) {
        const p = feature.properties;
        const box = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = p.title;

        const desc = document.createElement('p');
        desc.textContent = p.description;

        const img = document.createElement('img');
        img.src = p.photo;
        img.alt = 'Report photo';
        img.width = 180;

        box.append(title, desc, img);
        layer.bindPopup(box);
    }
}).addTo(map);

L.control.layers(
    { 'OpenStreetMap': osm },
    { 'Study area': spatialLayer, 'My reports': reports }
).addTo(map);

const marker = L.marker(campus).addTo(map);
marker.bindPopup('<b>UiTM Perak Branch</b><br>Seri Iskandar Campus');

map.on('click', (e) => {
    info.textContent = 'Latitude: ' + e.latlng.lat.toFixed(5) +
        ' | Longitude: ' + e.latlng.lng.toFixed(5);
});

async function loadLayer(url, layer) {
    const response = await fetch(url, { cache: 'no-store' });
    if (!response.ok) throw new Error(url + ': HTTP ' + response.status);
    const data = await response.json();
    if (data.type !== 'FeatureCollection') throw new Error('Invalid GeoJSON');
    layer.clearLayers().addData(data);
}

function zoomLayer(layer) {
    if (layer.getBounds().isValid()) {
        map.fitBounds(layer.getBounds(), { padding: [25, 25], maxZoom: 18 });
    } else {
        info.textContent = 'No features found.';
    }
}

function refreshReports() {
    loadLayer('get_reports.php', reports).catch(showError);
}

function showError(error) {
    info.textContent = error.message;
    console.error(error);
}

loadLayer('get_data.php', spatialLayer).then(() => zoomLayer(spatialLayer)).catch(showError);
refreshReports();

document.getElementById('resetMap').onclick = () => map.setView(campus, 15);
document.getElementById('zoomData').onclick = () => zoomLayer(spatialLayer);
document.getElementById('showReports').onclick = () => {
    loadLayer('get_reports.php', reports).then(() => zoomLayer(reports)).catch(showError);
};

window.addEventListener('gisResize', () => map.invalidateSize());