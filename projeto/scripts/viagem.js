//API

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if(alert.id !== "horario"){
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();                   
            }
        });
    }, 5000);
    
    const reservaBtn = document.getElementById("reservarBtn");

    if(reservaBtn){
        reservaBtn.addEventListener("click", function(e){
            e.preventDefault();

            const numPassageiros = document.getElementById("numPassageiros").value;
            const precoPorPessoa = parseFloat(document.getElementById("precoPorPessoa").textContent);
            const lugaresMaximos = parseFloat(document.getElementById("vagasDisponiveis").textContent);
            const precoTotal = precoPorPessoa * numPassageiros;

            if(numPassageiros <= lugaresMaximos){
                document.getElementById("reservaPassageiros").textContent = numPassageiros;
                document.getElementById("reservaPreco").textContent = precoTotal.toFixed(2);
                
                const modal = new bootstrap.Modal(document.getElementById('confirmReserva'));
                document.getElementById('confirmReserva').addEventListener('hidden.bs.modal', function () {
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => {
                        backdrop.parentNode.removeChild(backdrop);
                    });
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = 'auto';
                });
                modal.show();    

            } 

            
        });

    }

    document.getElementById("confirmarReservaBtn")?.addEventListener("click", function() {
        document.querySelector('form[method="POST"]').submit();
    });
    
    let partidaLat, partidaLng, destinoLat, destinoLng;

    if(document.getElementById("originLat")){
        partidaLat = parseFloat(document.getElementById("originLat")?.value);
    }

    if(document.getElementById("originLng")){
        partidaLng = parseFloat(document.getElementById("originLng")?.value);
    }

    if(document.getElementById("destinationLat")){
        destinoLat = parseFloat(document.getElementById("destinationLat")?.value);
    }

    if(document.getElementById("destinationLng")){
        destinoLng = parseFloat(document.getElementById("destinationLng")?.value);
    }

    // Coordenadas para o mapa
    const coordenadasFallback = {
        centro: [39.3999, -8.2245],
        partida: [38.7223, -9.1393],
        destino: [41.1579, -8.6291]
    };

    const partida = {
        lat: isNaN(partidaLat) ? coordenadasFallback.partida.lat : partidaLat,
        lng: isNaN(partidaLng) ? coordenadasFallback.partida.lng : partidaLng
    };

    const destino = {
        lat: isNaN(destinoLat) ? coordenadasFallback.destino.lat : destinoLat,
        lng: isNaN(destinoLng) ? coordenadasFallback.destino.lng : destinoLng
    };

    // Função para obter rota real
    async function obterRotaReal(partida, destino, mapa) {
        try {
            const response = await fetch(
                `https://router.project-osrm.org/route/v1/driving/${partida.lng},${partida.lat};${destino.lng},${destino.lat}?overview=full&geometries=geojson`
            );
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const data = await response.json();
            
            if (data.code === "Ok" && data.routes && data.routes.length > 0) {
                const coordinates = data.routes[0].geometry.coordinates.map(coord => [coord[1], coord[0]]);
                
                mapa.eachLayer(layer => {
                    if (layer instanceof L.Polyline) {
                        mapa.removeLayer(layer);
                    }
                });
                
                L.polyline(coordinates, {
                    color: '#FF6B00',
                    weight: 4,
                    opacity: 0.7
                }).addTo(mapa);
                
                adicionarMarcadores(mapa, partida, destino);
                
                return {
                    distancia: (data.routes[0].distance / 1000).toFixed(1) + ' km',
                    duracao: Math.round(data.routes[0].duration / 60) + ' min'
                };
            }
        } catch (error) {
            console.log("Rota por coordenadas não disponível:", error);
            return null;
        }
    }

    // Função para adicionar marcadores
    function adicionarMarcadores(mapa, partida, destino) {
         mapa.eachLayer(layer => {
            if (layer instanceof L.Marker) {
                mapa.removeLayer(layer);
            }
        });
        
        L.marker([partida.lat, partida.lng])
            .addTo(mapa);
        
        L.marker([destino.lat, destino.lng])
            .addTo(mapa);
    }

    // Função principal para mostrar o mapa
    async function mostrarMapaComRota(partida, destino) {
        const mapa = L.map('mapaViagem').setView([
            (partida.lat + destino.lat) / 2, 
            (partida.lng + destino.lng) / 2
        ], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(mapa);

        adicionarMarcadores(mapa, partida, destino);

        L.polyline([
            [partida.lat, partida.lng],
            [destino.lat, destino.lng]
        ], {
            color: '#2E8B57',
            weight: 3
        }).addTo(mapa);

        const infoRota = await obterRotaReal(partida, destino, mapa);
        
        if (infoRota) {
            L.popup()
                .setLatLng([(partida.lat + destino.lat) / 2, (partida.lng + destino.lng) / 2])
                .setContent(`Distância: ${infoRota.distancia}<br>Tempo: ${infoRota.duracao}`)
                .openOn(mapa);
        }

        mapa.fitBounds([
            [partida.lat, partida.lng],
            [destino.lat, destino.lng]
        ]);
    }

    function mostrarMapaFallback() {
        const mapa = L.map('mapaViagem').setView(coordenadasFallback.centro, 7);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapa);
        
        L.popup()
            .setLatLng(coordenadasFallback.centro)
            .setContent("Mostrando mapa de referência. Rota não disponível.")
            .openOn(mapa);
    }

    if(partida.lat && partida.lng && destino.lat && destino.lng){
        mostrarMapaComRota(partida, destino).catch(error => {
            console.error('Erro ao mostrar mapa com rota:', error);
            mostrarMapaFallback();
        });
    } else {
        console.warn('Coordenadas de partida ou destino não encontradas, usando fallback');
        mostrarMapaFallback();
    }
});