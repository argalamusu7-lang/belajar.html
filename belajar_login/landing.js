document.addEventListener("DOMContentLoaded", function() {
    // 1. Inisialisasi Peta
    const mapLanding = L.map('peta-landing', {
        zoomControl: false,
        attributionControl: false
    }).setView([0.5435, 123.0568], 12);

    // 2. Gunakan OpenStreetMap (Gratis)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(mapLanding);

    // 3. Ikon Bus
    const busIconLanding = L.divIcon({
        html: '<div class="bus-icon-landing">🚌</div>',
        className: '',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });

    let activeMarker = null;
    let currentBusId = null; // Untuk melacak bus mana yang sedang ditampilkan

    // 4. Fungsi Ambil Data
    async function fetchBusLanding() {
        try {
            const response = await fetch('get_bus.php');
            const buses = await response.json();

            // Cari bus yang statusnya ONLINE
            const onlineBus = buses.find(bus => bus.status === 'online' || (bus.lat && bus.lon));

            if (onlineBus) {
                const pos = [parseFloat(onlineBus.lat), parseFloat(onlineBus.lon)];

                // Jika bus yang online berganti (misal bus 1 mati, bus 2 nyala)
                if (currentBusId !== onlineBus.id) {
                    // Hapus marker lama jika ada
                    if (activeMarker) {
                        mapLanding.removeLayer(activeMarker);
                    }
                    
                    // Buat marker baru untuk bus yang baru online
                    activeMarker = L.marker(pos, { icon: busIconLanding }).addTo(mapLanding);
                    currentBusId = onlineBus.id;
                    
                    // Fokuskan kamera ke bus baru tersebut
                    mapLanding.setView(pos, 14);
                } else {
                    // Jika bus masih sama, cukup geser posisinya
                    activeMarker.setLatLng(pos);
                    mapLanding.panTo(pos); 
                }
                
                // Update Popup
                activeMarker.bindPopup(`🚌 <b>${onlineBus.nama_bus}</b><br>Sedang melintas...`);
                
            } else {
                // Jika TIDAK ADA bus yang online
                if (activeMarker) {
                    mapLanding.removeLayer(activeMarker);
                    activeMarker = null;
                    currentBusId = null;
                }
                // Peta kembali ke titik tengah Gorontalo
                mapLanding.setView([0.5435, 123.0568], 12);
            }
        } catch (error) {
            console.error("Gagal memuat peta landing:", error);
        }
    }

    // Jalankan dan ulangi setiap 3 detik
    fetchBusLanding();
    setInterval(fetchBusLanding, 3000);
});