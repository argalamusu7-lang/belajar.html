// ==========================================
// KONFIGURASI PETA GORONTALO
// ==========================================
const CONFIG = {
  API_URL: 'get_bus.php', 
  POLL_INTERVAL: 3000, // Update tiap 3 detik
  // Koordinat tengah Provinsi Gorontalo
  CENTER: [0.5435, 123.0568], 
  ZOOM: 10 
};

// Batas kotak wilayah Gorontalo (Barat Daya & Timur Laut)
// Peta tidak akan bisa digeser keluar dari kotak ini
const GORONTALO_BOUNDS = [
  [0.2000, 121.5000], // Sudut Barat Daya (Kiri Bawah)
  [1.1000, 123.5000]  // Sudut Timur Laut (Kanan Atas)
];

// Inisialisasi Peta dengan penguncian area
const map = L.map('map', {
  center: CONFIG.CENTER,
  zoom: CONFIG.ZOOM,
  minZoom: 9,          // Mencegah zoom out terlalu jauh (biar fokus Gorontalo)
  maxZoom: 18,         // Zoom in maksimal
  maxBounds: GORONTALO_BOUNDS, // Kunci batas geser peta
  maxBoundsViscosity: 1.0      // Efek pantul jika dipaksa geser keluar
});

// Layer Peta OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors',
  maxZoom: 19
}).addTo(map);

// Ikon Kustom Bus
const busIcon = L.divIcon({
  html: '<div class="bus-icon">🚌</div>',
  className: '',
  iconSize: [30, 30],
  iconAnchor: [15, 15]
});

// Wadah untuk menyimpan marker & garis rute bus
const markers = {}; 
const trails = {};

// ==========================================
// FUNGSI AMBIL DATA & RENDER KE PETA
// ==========================================
async function fetchLocations() {
  try {
    const res = await fetch(CONFIG.API_URL, { cache: 'no-store' });
    const buses = await res.json();

    let totalAktif = 0;
    const list = document.getElementById('busList');
    list.innerHTML = ''; // Bersihkan sidebar sebelum render ulang

    buses.forEach(bus => {
      // Cek apakah bus punya koordinat
      const aktif = bus.lat && bus.lon;
      if (aktif) totalAktif++;

      const pos = [parseFloat(bus.lat), parseFloat(bus.lon)];
      const speedKmh = bus.kecepatan ? (bus.kecepatan * 3.6).toFixed(1) : '0.0';

      // --- 1. GAMBAR / UPDATE MARKER & RUTE DI PETA ---
      if (aktif) {
        if (!markers[bus.id]) {
          // Jika marker belum ada, buat baru
          markers[bus.id] = L.marker(pos, { icon: busIcon }).addTo(map);
          // Buat garis rute (trail) awalnya
          trails[bus.id] = L.polyline([pos], { color: '#3b82f6', weight: 4, opacity: 0.7 }).addTo(map);
        } else {
          // Jika sudah ada, geser posisinya
          const oldPos = markers[bus.id].getLatLng();
          markers[bus.id].setLatLng(pos);
          
          // Tambahkan titik ke garis rute jika bus bergerak (jarak > 0)
          if (oldPos.lat !== pos[0] || oldPos.lng !== pos[1]) {
            trails[bus.id].addLatLng(pos);
          }
        }
        // Update Popup Info
        markers[bus.id].bindPopup(`<b>🚌 ${bus.nama_bus}</b><br>Kecepatan: ${speedKmh} km/jam`);
      }

      // --- 2. RENDER KARTU DI SIDEBAR ---
      const card = document.createElement('div');
      card.className = 'bus-card';
      card.innerHTML = `
        <div class="head">
          <span class="name">🚌 ${bus.nama_bus}</span>
          <span class="badge ${aktif ? '' : 'off'}">${aktif ? 'AKTIF' : 'OFFLINE'}</span>
        </div>
        <div class="info">
          <span>⚡ <span class="speed">${speedKmh} km/jam</span></span>
          <span>📍 ${aktif ? 'Dalam Perjalanan' : 'Menunggu Sinyal'}</span>
        </div>
      `;

      // Fitur Klik Kartu: Zoom ke lokasi bus
      card.addEventListener('click', () => {
        if (markers[bus.id]) {
          // Zoom ke bus (tetap dalam batas Gorontalo)
          map.setView(pos, 15, { animate: true, duration: 1 });
          markers[bus.id].openPopup();
        }
      });
      list.appendChild(card);
    });

    // --- 3. UPDATE PANEL STATISTIK ---
    document.getElementById('statTotal').textContent = buses.length;
    document.getElementById('statActive').textContent = totalAktif;
    document.getElementById('connText').textContent = 'Terhubung';
    document.getElementById('connDot').className = 'dot online';
    document.getElementById('lastUpdate').textContent = 'Update: ' + new Date().toLocaleTimeString('id-ID');

  } catch (err) {
    console.error("Gagal load data:", err);
    document.getElementById('connText').textContent = 'Terputus';
    document.getElementById('connDot').className = 'dot offline';
  }
}

// ==========================================
// TOMBOL AKSI (Pusatkan & Reload)
// ==========================================
document.getElementById('btnCenter').addEventListener('click', () => {
  // Kembalikan peta ke posisi tengah Gorontalo
  map.flyTo(CONFIG.CENTER, CONFIG.ZOOM, { duration: 1.5 });
});

document.getElementById('btnReload').addEventListener('click', fetchLocations);

// Jalankan pertama kali, lalu ulangi tiap 3 detik
fetchLocations();
setInterval(fetchLocations, CONFIG.POLL_INTERVAL);