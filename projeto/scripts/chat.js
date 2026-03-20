document.addEventListener("DOMContentLoaded", function() {
    const listaDeConversas = document.getElementById("listaDeConversas");
    const nomeDaConversa = document.getElementById("nomeDaConversa");
    const viagemBtn = document.getElementById("viagemBtns");
    const mensagensContainer = document.getElementById("mensagensContainer");
    const messagemFormTag = document.getElementById("messagemFormTag");
    const messageInput = document.getElementById("messageInput");
    const contactoSelecionadoInput = document.querySelector("input[name='contactoSelecionado']");
    const viagemSelecionadaInput = document.querySelector("input[name='viagemSelecionada']");
    const tipoUtilizadorInput = document.getElementById("tipoUtilizador");
    const viagemContainer = document.getElementById("viagemContainer");

    let contactoSelecionado = contactoSelecionadoInput ? contactoSelecionadoInput.value : null;
    let viagemSelecionada = viagemSelecionadaInput ? viagemSelecionadaInput.value : null;

    let chatPollingInterval;
    let conversasPollingInterval;

    //AJAX COMEÇA AQUI
    function buscarConversas(){
        fetch("chat.php?acao=getConversas")
            .then(response => response.json())
            .then(data => {
                listaDeConversas.innerHTML = '';
                if(data.sucesso && data.conversas.length > 0){
                    data.conversas.forEach(conversa => {
                        const li = document.createElement("li");
                        li.className = "list-group-item p-0";
                        li.innerHTML = `
                        <form method="POST" class="m-0">
                        <input type="hidden" name="contactoSelecionado" value="${conversa.nifContacto}">
                            <input type="hidden" name="viagemSelecionada" value="${conversa.idViagem}">
                            <button type="submit" class="btn w-100 text-start py-2 px-3 border-0 bg-transparent" data-nif="${conversa.nifContacto}" data-nome="${conversa.nomeContacto.nome}">
                            <span>${conversa.nomeContacto}</span>
                            ${conversa.vista > 0 ? `<span class="badge bg-danger rounded-pill">${conversa.vista}</span>` : ''}
                            </button>
                        </form>
                        `;
                        listaDeConversas.appendChild(li);
                    });
                } else {
                    listaDeConversas.innerHTML = '<li class="list-group-item">Não existem conversas</li>';
                }
            })
            .catch(error => {
                console.error('Erro ao buscar conversas:', error);
                listaDeConversas.innerHTML = '<li class="list-group-item text-center text-danger">Erro ao carregar conversas</li>';
            });
    }

    function buscarViagensPorPessoa(nifSelecionado){
        if(!nifSelecionado){
            stopChatPolling();
            return;
        }

        const formData = new FormData();
        formData.append('contactoSelecionado', nifSelecionado);

        fetch("chat.php?acao=getViagensPorPessoa", {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            viagemBtn.innerHTML = '';
            if(data.sucesso && Array.isArray(data.viagens) && data.viagens.length > 0){
                data.viagens.forEach(viagem => {
                    const btn = document.createElement('button');
                    btn.className = "btn btn-sm btn-outline-success my-1 w-100 text-start";
                    btn.setAttribute('data-id-viagem', viagem.id);
                    const dataHoraFormat = new Date(viagem.dataHora).toLocaleString('pt-PT', {day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit'});
                    btn.innerHTML = `
                        ${viagem.ruaOrigem}, ${viagem.localidadeOrigem} &rarr; ${viagem.ruaDestino}, ${viagem.localidadeDestino}
                        <br><small class="text-muted">${dataHoraFormat}</small>
                    `;
                    
                    btn.addEventListener("click", function() {
                        viagemSelecionada = viagem.id;
                        viagemSelecionadaInput.value = viagemSelecionada;
                        buscaMensagens(contactoSelecionado, viagemSelecionada);
                    });
                    
                    viagemBtn.appendChild(btn);
                });
                viagemContainer.style.display = "block";
                if (viagemSelecionada && data.viagens.some(v => v.id == viagemSelecionada)) {
                    buscaMensagens(contactoSelecionado, viagemSelecionada);
                    startChatPolling();
                } else {
                    mensagensContainer.innerHTML = '<div class="text-center text-muted">Selecione uma viagem para ver as mensagens.</div>';
                    messagemFormTag.style.display = "none";
                    stopChatPolling();
                    viagemSelecionada = null;
                    if (viagemSelecionadaInput) {
                        viagemSelecionadaInput.value = "";
                    }
                }

            } else {
                viagemBtn.innerHTML = '<p class="text-muted">Nenhuma viagem encontrada com este contacto</p>';
                mensagensContainer.innerHTML = '<div class="text-center text-muted">Não há mensagens para mostrar sem uma viagem</div>';
                messagemFormTag.style.display = "none";
            }
        })
        .catch(error => {
            console.error('Erro na requisição AJAX para getViagensPorPessoa:', error);
            viagemBtn.innerHTML = '<p class="text-danger">Erro de rede ao carregar viagens</p>';s
            stopChatPolling();
        });
    }

    function buscaMensagens(nifSelecionado, idViagem){
        if(!nifSelecionado || !idViagem){
            mensagensContainer.innerHTML = '<div class="text-center text-muted">Selecione um contacto e uma viagem para ver as mensagens</div>';
            messagemFormTag.style.display = "none";
            stopChatPolling();
            return;
        }

        const formData = new FormData();
        formData.append('contactoSelecionado', nifSelecionado);
        formData.append('viagemSelecionada', idViagem);

        fetch("chat.php?acao=getMensagens", {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            mensagensContainer.innerHTML = '';
            if(data.sucesso && Array.isArray(data.mensagens) && data.mensagens.length > 0 ){
                let dataAnterior = "";
                const hojeData = new Date();
                const ontemData = new Date(hojeData.getTime() - 86400000);

                const hoje = hojeData.toISOString().slice(0, 10);
                const ontem = ontemData.toISOString().slice(0, 10);

                data.mensagens.forEach(msg => {
                    const msgDate = new Date(msg.dataHora).toISOString().slice(0, 10);
                    const msgTime = new Date(msg.dataHora).toLocaleTimeString("pt-PT", {hour: '2-digit', minute: '2-digit'});

                    if(msgDate !== dataAnterior){
                        let escrito = '';
                        if(msgDate === hoje){
                            escrito = "Hoje";
                        } else if(msgDate === ontem) {
                            escrito = "Ontem";
                        } else {
                            escrito = new Date(msg.dataHora).toLocaleDateString('pt-PT', {day: '2-digit', month: 'long', year: 'numeric'});
                        }

                        const divData =document.createElement('div');
                        divData.className = "text-center my-2 text-muted";
                        divData.innerHTML = `<strong>${escrito}</strong>`;
                        mensagensContainer.appendChild(divData);
                        dataAnterior = msgDate;
                    }

                    const divMsg = document.createElement('div');
                    const nifLogado = document.getElementById("nifLogado").value;
                    const isAuthor = (msg.nifAutor == nifLogado);  
                    const alignmentClass = isAuthor ? 'end' : 'start';
                    const messageTypeClass = isAuthor ? 'enviada' : 'recebida';
                    divMsg.className = `d-flex flex-column align-self-${alignmentClass} mensagem p-2 rounded shadow-sm chat-mensagem-${messageTypeClass}`;
                    divMsg.innerHTML = `
                        <span>${msg.mensagem}</span>
                        <small class="text-muted text-end">
                            ${msgTime}
                            ${isAuthor ? (msg.vista == 1 ? '<i class="bi bi-check-all text-primary"></i>' : '<i class="bi bi-check-all"></i>') : ''}
                        </small>
                    `;
                    mensagensContainer.appendChild(divMsg);
                });
                viagemContainer.style.display = "none";
                mensagensContainer.appendChild(messagemFormTag);
                messagemFormTag.style.display = "flex";
                messagemFormTag.className = "border-top p-2";
            } else {
                mensagensContainer.innerHTML = '<div class="text-center text-muted">Não há mensagens nesta conversa</div>';
                messagemFormTag.style.display = "flex";
                stopChatPolling();
            }
        }) 
        .catch(error => {
            console.error('Erro ao buscar mensagens:', error);
            mensagensContainer.innerHTML = '<div class="text-center text-danger">Erro ao carregar mensagens</div>';
        });
    }

    messageInput.addEventListener('focus', () => {
        stopChatPolling();
    });

    messageInput.addEventListener('blur', () => {
        startChatPolling();
    });

    function stopChatPolling() {
        if (chatPollingInterval) {
            clearInterval(chatPollingInterval);
            chatPollingInterval = null;
            console.log("Polling do chat específico parado");
        }
    }

    function startChatPolling() {
        stopChatPolling(); 
        if (contactoSelecionado && viagemSelecionada) {
            chatPollingInterval = setInterval(() => {
                console.log("A buscar novas mensagens para a conversa atual...");
                buscaMensagens(contactoSelecionado, viagemSelecionada);
            }, 3000);
            console.log("Polling do chat específico iniciado");
        } else {
            console.log("Não é possível iniciar o polling do chat específico: contacto ou viagem não selecionados");
        }
    }

    function startConversasPolling() {
        if (!conversasPollingInterval) { 
            conversasPollingInterval = setInterval(() => {
                console.log("A buscar novas conversas/atualizações de não lidas...");
                buscarConversas();
            }, 3000); 
            console.log("Polling da lista de conversas iniciado");
        }
    }


    if (messagemFormTag){
        messagemFormTag.addEventListener("submit", function(e) {
            e.preventDefault();
            const mensagemAEnviar = messageInput.value.trim();
            
            if(mensagemAEnviar === "" || !contactoSelecionado || !viagemSelecionada){
                return;
            } 

            const formData = new FormData();
            formData.append("messageInput", mensagemAEnviar);
            formData.append("contactoSelecionado", contactoSelecionado);
            formData.append("viagemSelecionada", viagemSelecionada);

            fetch("chat.php?acao=enviaMensagens", {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.sucesso){
                    messageInput.value = "";
                    buscaMensagens(contactoSelecionado, viagemSelecionada);
                } 
            })
            .catch(error => {
                console.error('Erro na requisição AJAX para enviaMensagens:', error);
            });
        });
    }

    if(contactoSelecionado && viagemSelecionada){
        buscarViagensPorPessoa(contactoSelecionado);
        if(buscarViagensPorPessoa(contactoSelecionado)) {
            buscaMensagens(contactoSelecionado, viagemSelecionada);
        } else {
            viagemContainer.style.display = "block";
            messagemFormTag.style.display = "none";
        }
    } else {
        messagemFormTag.style.display = "none";
        viagemContainer.style.display = "none";
        stopChatPolling();
    }

    startConversasPolling();

    listaDeConversas.addEventListener("click", function(e) {
        const btn = e.target.closest('button[data-nif]');
        if(btn) {
            const newNifSelecionado = btn.dataset.nif;
            const newContactoNome = btn.dateset.nome;

            if(newNifSelecionado !== contactoSelecionado){
                contactoSelecionado = newNifSelecionado;
                contactoSelecionadoInput.value = contactoSelecionado;
                nomeDaConversa.textContent = newContactoNome;

                viagemSelecionada = null;
                viagemSelecionadaInput.value = "";
                
                mensagensContainer.innerHTML = '<div class="text-center text-muted">Selecione uma viagem para ver as mensagens</div>';
                messagemFormTag.style.display = "none";
                buscarViagensPorPessoa(contactoSelecionado);
            } else {
                buscarViagensPorPessoa(contactoSelecionado);
            }
        }
    });

    viagemBtn.addEventListener("click", function(e) {
        const clickedButton = e.target.closest(".viagem-btn");
        if (clickedButton) {
            e.preventDefault();

            viagemSelecionada = clickedButton.dataset.idViagem;
            if (viagemSelecionadaInput) {
                viagemSelecionadaInput.value = viagemSelecionada;
            }
            buscaMensagens(contactoSelecionado, viagemSelecionada);
            startChatPolling(); 
        }
    });

});