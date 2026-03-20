let precoRange, precoValue, precoMin, precoMax, precoMinValue, precoMaxValue
let filterToggle, searchArea, hideFilters, mainSearch
let mapOrigem, mapDestino
let destinoMarker = null;
let origemMarker = null;

if(document.getElementById("precoRange")){
    precoRange = document.getElementById("precoRange");
}

if(document.getElementById("precoValue")){
    precoValue = document.getElementById("precoValue");
}

if(document.getElementById("precoMin")){
    precoMin = document.getElementById("precoMin");
    precoMinValue = parseFloat(precoMin.value) || 0;
}

if(document.getElementById("precoMax")){
    precoMax = document.getElementById("precoMax");
    precoMaxValue = parseFloat(precoMax.value) || 1000;
}

if(precoRange && precoValue && precoMin && precoMinValue && precoMax && precoMaxValue){
    noUiSlider.create(precoRange, {
        start: [precoMinValue, precoMaxValue],
        connect: true,
        range: {
            'min': precoMinValue,
            'max': precoMaxValue
        },
        step: 1
    });
    
    precoRange.noUiSlider.on("update", function(values) {
        const min = Math.round(values[0]);
        const max = Math.round(values[1]);
        precoValue.textContent = `€${min} - €${max}`;
        precoMin.value = min;
        precoMax.value = max;
    });
}

async function calcularRotaReal(latOrigem, lngOrigem, latDestino, lngDestino) {
    const url = `https://router.project-osrm.org/route/v1/driving/${lngOrigem},${latOrigem};${lngDestino},${latDestino}?overview=false`;

    try {
        const response = await fetch(url);
        const data = await response.json();

        if (data.routes && data.routes.length > 0) {
            const route = data.routes[0];
            return {
                distance: route.distance,
                duration: route.duration 
            };
        } else {
            console.warn("Nenhuma rota encontrada para as coordenadas fornecidas:", latOrigem, lngOrigem, latDestino, lngDestino);
            return { distance: null, duration: null };
        }
    } catch (error) {
        console.error("Erro ao obter informações da rota:", error);
        return { distance: null, duration: null };
    }
}

document.addEventListener("DOMContentLoaded", function() {
    if(document.getElementById("filterToggle")){
        filterToggle = document.getElementById("filterToggle");
    }

    if(document.getElementById("searchArea")){
        searchArea = document.getElementById("searchArea");
    }

    if(document.getElementById("hideFilters")){
        hideFilters = document.getElementById("hideFilters");
    }

    if(document.getElementById("mainSearch")){
        mainSearch = document.getElementById("mainSearch");
    }

    if(document.getElementById("mapOrigem")){
        mapOrigem = document.getElementById("mapOrigem");
    }

    if(document.getElementById("mapDestino")){
        mapDestino = document.getElementById("mapDestino");
    }

    if(filterToggle && searchArea && hideFilters && mainSearch){
        filterToggle.addEventListener("click", function() {
            searchArea.style.display = "block";
            filterToggle.disabled = true;
            mainSearch.disabled = true;
            mapOrigem.invalidateSize(); 
            mapDestino.invalidateSize();
        });
    
        hideFilters.addEventListener("click", function() {
            searchArea.style.display = "none";
            filterToggle.disabled = false;
            mainSearch.disabled = false;
        });

        const allViagensCards = document.querySelectorAll('.card-viagem');

        mainSearch.addEventListener("input", function() {
        const searchTerm = this.value.toLowerCase().trim();
        let hasMatches = false;
        
        const tituloViagens = document.querySelector('#viagens-disponiveis h3');

        allViagensCards.forEach(card => {
            const origem = card.dataset.localidadeOrigem.toLowerCase();
            const destino = card.dataset.localidadeDestino.toLowerCase();
            const ruaOrigem = card.dataset.ruaOrigem.toLowerCase();
            const ruaDestino = card.dataset.ruaDestino.toLowerCase();
            const condutor = card.querySelector('.me-3').textContent.toLowerCase();
            const preco = card.querySelector('h3.mb-0').textContent.toLowerCase();
            const matches = searchTerm === '' || 
                        origem.includes(searchTerm) || 
                        destino.includes(searchTerm) ||
                        ruaOrigem.includes(searchTerm) ||
                        ruaDestino.includes(searchTerm) ||
                        condutor.includes(searchTerm) ||
                        preco.includes(searchTerm);
                
            card.style.display = matches ? 'block' : 'none';
            if (matches){
            hasMatches = true;
            }
        });

        if (tituloViagens) {
            tituloViagens.style.display = hasMatches ? 'block' : 'none';
        }

        const noResultsMsg = document.getElementById("noResultsMessage");
            if (!hasMatches && searchTerm !== '') {
                if (!noResultsMsg) {
                    const msgDiv = document.createElement('div');
                    msgDiv.id = 'noResultsMessage';
                    msgDiv.className = 'alert alert-info mt-3';
                    msgDiv.textContent = 'Nenhuma viagem encontrada';
                    document.getElementById('viagens-disponiveis').appendChild(msgDiv);
                }
            } else if (noResultsMsg) {
                noResultsMsg.remove();
            }
        });

        const limparFiltros = document.getElementById("limparFiltros");
        if (limparFiltros) {
        limparFiltros.addEventListener("click", function() {
            document.getElementById("origem").value = "";
            document.getElementById("destino").value = "";
            document.getElementById("data").value = "";

            const minPrice = parseFloat(precoMin.getAttribute('data-default-min')) || 0;
            const maxPrice = parseFloat(precoMax.getAttribute('data-default-max')) || 1000;
            precoRange.noUiSlider.set([minPrice, maxPrice]);

            precoMin.value = minPrice;
            precoMax.value = maxPrice;

            precoValue.textContent = `€${minPrice} - €${maxPrice}`;

            document.getElementById("filterForm").submit();
        });
        }  
        
        showMapFiltros();
    }

    document.querySelectorAll('.card-viagem').forEach(card => {
        const latOrigem = parseFloat(card.dataset.latitudeOrigem);
        const lngOrigem = parseFloat(card.dataset.longitudeOrigem);
        const latDestino = parseFloat(card.dataset.latitudeDestino);
        const lngDestino = parseFloat(card.dataset.longitudeDestino);

        const distanciaSpan = card.querySelector('.distancia');
        const tempoSpan = card.querySelector('.duracao');

        if (isNaN(latOrigem) || isNaN(lngOrigem) || isNaN(latDestino) || isNaN(lngDestino)) {
            console.error("Coordenadas inválidas para o cartão de viagem:", card);
            if (distanciaSpan){
                distanciaSpan.textContent = "Erro";    
            } 
            
            if (tempoSpan){
                tempoSpan.textContent = "Erro";    
            } 

            return; 
        }

        //Mudado para usar coordenas
        calcularRotaReal(latOrigem, lngOrigem, latDestino, lngDestino)
            .then(info => {
                if(info.distance !== null && info.duration !== null){
                    if(distanciaSpan) {
                        const km = info.distance / 1000;
                        distanciaSpan.textContent = `${km.toFixed(1)} km`;
                    }

                    if(tempoSpan) {
                        const hours = Math.floor(info.duration / 3600);
                        const minutes = Math.round((info.duration % 3600) / 60);
                        let result = '';
                        if(hours > 0) {
                            result += `${hours}h`; 
                        }
                        if(minutes > 0 || (hours === 0 && minutes === 0)){
                            result += `${minutes}min`;
                        }
                        tempoSpan.textContent = result;
                    }
                } else {
                    distanciaSpan.textContent = "Não disponível";
                    tempoSpan.textContent = "Não disponível";
                }
            });
    });

});

//API

function showMapFiltros(){
    const defaultCenterOrigin = [38.72072145524805, -9.145891571161387];
    const defaultCenterDestination = [41.1535651609245, -8.604737971159858];  
    const defaultZoom = 12; 
    
    mapOrigem = L.map('mapOrigem').setView(defaultCenterOrigin, defaultZoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(mapOrigem);
    
    mapDestino = L.map('mapDestino').setView(defaultCenterDestination, defaultZoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(mapDestino);

    mapOrigem.on('click', function(e) {
        if (origemMarker) {
            mapOrigem.removeLayer(origemMarker);
        }
        
        origemMarker = L.marker(e.latlng, {
            draggable: true,
            icon: L.icon({
                iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            })
        }).addTo(mapOrigem)
        .openPopup();

        origemMarker.on("click", function(e) {
            mapOrigem.removeLayer(origemMarker);
            document.getElementById('origemLat').value = 38.72072145524805;
            document.getElementById('origemLng').value = -9.145891571161387;
            document.getElementById('origem').disabled = false;
            document.getElementById('origem').placeholder = "Ex: Lisboa, Avenida da Liberdade";
            document.getElementById('origem').value = "";

            mapOrigem.setView(defaultCenterOrigin, defaultZoom);
        });

        document.getElementById('origemLat').value = e.latlng.lat;
        document.getElementById('origemLng').value = e.latlng.lng;
        document.getElementById('origem').disabled = true;
        
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
            .then(response => response.json())
            .then(data => {
                const address = data.address || {};
                const displayName = [
                    address.road,
                    address.house_number,
                    address.city || address.town || address.village
                ].filter(Boolean).join(', ');
                
                document.getElementById('origem').value = displayName;
                document.getElementById('origem').placeholder = displayName;
                origemMarker.setPopupContent(`Origem: ${displayName}`);
            })
            .catch(error => {
                console.error("Erro na requisição Nominatim (Origem):", error); // Adicione esta linha
            });
    });

    mapDestino.on('click', function(e) {
        if (destinoMarker) {
            mapDestino.removeLayer(destinoMarker);
        }
        
        destinoMarker = L.marker(e.latlng, {
            draggable: true,
            icon: L.icon({
                iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41]
            })
        }).addTo(mapDestino)
        .openPopup();

        destinoMarker.on("click", function(e) {
            mapDestino.removeLayer(destinoMarker);
            document.getElementById('destinoLat').value = 41.1535651609245;
            document.getElementById('destinoLng').value = -8.604737971159858;
            document.getElementById('destino').disabled = false;
            document.getElementById('destino').placeholder = "Ex: Porto, Rua de Santa Catarina";
            document.getElementById('destino').value = "";

            mapDestino.setView(defaultCenterDestination, defaultZoom);
        });

        document.getElementById('destinoLat').value = e.latlng.lat;
        document.getElementById('destinoLng').value = e.latlng.lng;
        document.getElementById('destino').disabled = true;
        
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
            .then(response => response.json())
            .then(data => {
                const address = data.address || {};
                const displayName = [
                    address.road,
                    address.house_number,
                    address.city || address.town || address.village
                ].filter(Boolean).join(', ');
                
                document.getElementById('destino').value = displayName;
                document.getElementById('destino').placeholder = displayName;
                destinoMarker.setPopupContent(`Destino: ${displayName}`);
                console.log(document.getElementById('destino').value);
            })
            .catch(error => {
                console.error("Erro na requisição Nominatim (Destino):", error);
            });

    });
    
    function geocodificar2(address, mapInstance, type, latInputId, lngInputId) {
        if (!address){
            return;
        }

        fetch(`http://nominatim.openstreetmap.org/search?q=${encodeURIComponent(address)}&format=json&limit=1`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
            if (data && data.length > 0) {
                const lat = parseFloat(data[0].lat);
                const lon = parseFloat(data[0].lon);
                
                let markerInstance;
                if(type === "origem" && origemMarker){
                    mapInstance.removeLayer(origemMarker);
                    origemMarker = null;
                }
                if(type === "destino" && destinoMarker) {
                    mapInstance.removeLayer(destinoMarker);
                    destinoMarker = null;
                }
                
                markerInstance = L.marker([lat, lon], {
                    draggable: true,
                    icon: L.icon({
                        iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-icon.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41]
                    })
                }).addTo(mapInstance);

                mapInstance.setView([lat, lon], 15);

                document.getElementById(latInputId).value = lat;
                document.getElementById(lngInputId).value = lon;

                markerInstance.on('dragend', function(e) {
                    const newLat = e.target.getLatLng().lat;
                    const newLon = e.target.getLatLng().lng;
                    document.getElementById(latInputId).value = newLat;
                    document.getElementById(lngInputId).value = newLon;
                });

                if (type === "origem") {
                    origemMarker = markerInstance;
                } else if (type === "destino") {
                    destinoMarker = markerInstance;
                }


                return markerInstance;
            }
        })
        .catch(error => {
            console.error('Erro na geocodificação (Input -> Mapa):', error);
        });

    }

    if (document.getElementById("origem")) {
        const origemInput = document.getElementById("origem");
        origemInput.addEventListener("change", function() {
            geocodificar2(origemInput.value, mapOrigem, "origem", 'origemLat', 'origemLng', 'origem').then(marker => {
                origemMarker = marker
            });
        });
    }

    if (document.getElementById("destino")) {
        const destinoInput = document.getElementById("destino");
        destinoInput.addEventListener("change", function() {
            geocodificar2(destinoInput.value, mapDestino, "destino", 'destinoLat', 'destinoLng', 'destino').then(marker => {
                destinoMarker = marker;
            });
        });
    }

}

    