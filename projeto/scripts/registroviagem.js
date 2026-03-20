document.addEventListener('DOMContentLoaded', function() {
    const floatingAddBtn = document.getElementById('floatingAddBtn');
    const formContainer = document.getElementById('formContainer');
    const viagensSection = document.getElementById('viagens-disponiveis');

    if (viagensSection && viagensSection.children.length > 1) {
        floatingAddBtn.classList.remove('d-none');
    }
    
    if (floatingAddBtn) {
        floatingAddBtn.addEventListener('click', function() {
            if (formContainer) {
                formContainer.classList.toggle('d-none');
                
                if (!formContainer.classList.contains('d-none')) {
                    formContainer.scrollIntoView({behavior: 'smooth'});
                }
                
                const icon = floatingAddBtn.querySelector('i');
                if (formContainer.classList.contains('d-none')) {
                    icon.classList.replace('fa-times', 'fa-plus');
                } else {
                    icon.classList.replace('fa-plus', 'fa-times');
                }
            }
        });
    }

    if (viagensSection && viagensSection.children.length <= 1) {
        formContainer?.classList.remove('d-none');
    }

    document.querySelectorAll('.btn-editar-viagem').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const idViagem = this.getAttribute('data-id');
            
            window.location.href = `updateviagem.php?id=${idViagem}`;
        });
    });

    //-----MAPA----

    let map = null;
    let marcadorOrigem  = null;
    let marcadorDestino  = null;
    let rota = null;

    function initMap() { 
        if(map) return; //já inicializado

        map = L.map('mapa').setView([38.736946, -9.142685], 10); // Center on Portugal
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        map.on('click', function(e){
            if (!marcadorOrigem){
                //faz o set da origem
                marcadorOrigem = L.marker(e.latlng, {
                    draggable: true,
                    icon:L.divIcon({className: 'origin-marker', html: '<div>A</div>'})
                }).addTo(map);
                updateForm('origem', e.latlng); 
            } else if (!marcadorDestino){
                //faz o set do marcador do destino
                marcadorDestino = L.marker(e.latlng, {
                    draggable: true,
                    icon: L.divIcon({className: 'destination-marker', html: '<div>B</div>'})
                }).addTo(map);
                updateForm('destino', e.latlng);
                drawRoute(marcadorOrigem.getLatLng(), marcadorDestino.getLatLng());
            }
        });

        //fazer reset dos marcadors no botao
        document.getElementById("resetMarcadores")?.addEventListener("click", resetMarcadores);
    }

    function updateForm(type, latlng){
        //faz update dos inputs hidden
        document.getElementById(`${type}Lat`).value = latlng.lat;
        document.getElementById(`${type}Lng`).value = latlng.lng;

        //reverse geocode para colocar nos input's de texto

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latlng.lat}&lon=${latlng.lng}`)
            .then(response => response.json())
            .then(data => {
                const address = data.address;
                let displayText = '';
                
                if (address.road) displayText += address.road;
                if (address.house_number) displayText += `, ${address.house_number}`;
                if (address.city) displayText += `, ${address.city}`;
                
                // Fill form fields based on type
                if (type === 'origem') {
                    document.getElementById('ruaOrigem').value = address.road || '';
                    document.getElementById('numOrigem').value = address.house_number || '';
                    document.getElementById('localOrigem').value = address.city || '';
                } else {
                    document.getElementById('ruaDestino').value = address.road || '';
                    document.getElementById('numDestino').value = address.house_number || '';
                    document.getElementById('localDestino').value = address.city || '';
                }
            });
    }

    function drawRoute(origem, destino){
        //deixa apenas uma rota e remove caso já haja uma
         if (rota) {
            map.removeControl(rota);
            rota = null;
        }

        rota = L.Routing.control({
            waypoints: [
                L.latLng(origem.lat, origem.lng),
                L.latLng(destino.lat, destino.lng)
            ],
            routeWhileDragging: true,
            lineOptions: {
            styles: [{color: '#4CAF50', opacity: 0.7, weight: 5}],
            addWaypoints: false, // prevençao
            extendToWaypoints: false, // prevencao extender 
        },
        show: false, 
        addWaypoints: false, 
        routeWhileDragging: true,
        waypointMode: 'snap', 
        // Disable popup com as instruçoes do caminho
        instructions: {
            container: null 
        }
        }).addTo(map);

        //retira a função do routing the mostrar o popup do caminho
            rota.on('routesfound', function(e) {
        rota.getPlan().options.instructions = null;
        });

        
        marcadorOrigem.on('dragend', () => updateForm('origem', marcadorOrigem.getLatLng()));
        marcadorDestino.on('dragend', () => updateForm('destino', marcadorDestino.getLatLng()));
    }

    function resetMarcadores(){
        if(marcadorOrigem) map.removeLayer(marcadorOrigem);
        if(marcadorDestino) map.removeLayer(marcadorDestino);
        if(rota){
            map.removeControl(rota);
            rota = null;
        }

        marcadorOrigem = null;
        marcadorDestino = null;
    
        //reset do forms
        document.getElementById('ruaOrigem').value = '';
        document.getElementById('numOrigem').value = '';
        document.getElementById('localOrigem').value = '';
        document.getElementById('ruaDestino').value = '';
        document.getElementById('numDestino').value = '';
        document.getElementById('localDestino').value = '';
        document.getElementById('origemLat').value = '';
        document.getElementById('origemLng').value = '';
        document.getElementById('destinoLat').value = '';
        document.getElementById('destinoLng').value = '';

    }

    //Inicializar o mapa quando o formulario estiver visível
    floatingAddBtn?.addEventListener('click', function() {
        if (!formContainer.classList.contains('d-none')) {
            setTimeout(initMap, 50); //Permitir ao DOM para fazer update
        }
    });

    //se nao existerm viagens, inicializar o mapa
    if (!viagensSection || viagensSection.children.length <= 1) {
        setTimeout(initMap, 50); //Permitir ao DOM para fazer update
    }

    async function geocodeAddress(rua, numero, localidade) {
        const moradaString = `${rua}, ${numero}, ${localidade}`;
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(moradaString)}`;

        try {
            const response = await fetch(url);
            const data = await response.json();
            if(data && data.length > 0){
                return {lat: data[0].lat, lon: data[0].lon};
            }
            return null;
        } catch (error){
            console.error('Error during geocoding:', error);
            return null;
        }
    }

    registoViagemForm?.addEventListener('submit', async function(event) {

        const ruaOrigem = document.getElementById('ruaOrigem').value;
        const numOrigem = document.getElementById('numOrigem').value;
        const localOrigem = document.getElementById('localOrigem').value;

        const ruaDestino = document.getElementById('ruaDestino').value;
        const numDestino = document.getElementById('numDestino').value;
        const localDestino = document.getElementById('localDestino').value;

        const originCoords = await geocodeAddress(ruaOrigem, numOrigem, localOrigem);
    
        if (originCoords) {
            document.getElementById('origemLat').value = originCoords.lat;
            document.getElementById('origemLng').value = originCoords.lon;
        } else {
            alert('Não foi possível encontrar as coordenadas para a origem. Por favor, verifique o endereço.');
            return; 
        }

        const destinoCoords = await geocodeAddress(ruaDestino, numDestino, localDestino);
        if (destinoCoords) {
            document.getElementById('destinoLat').value = destinoCoords.lat;
            document.getElementById('destinoLng').value = destinoCoords.lon;
        } else {
            alert('Não foi possível encontrar as coordenadas para o destino. Por favor, verifique o endereço.');
            return;
        }
        this.submit();
    });

});



