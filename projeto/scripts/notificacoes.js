function fetchNotificacoes() {
    fetch('verifica_notificacoes.php')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('notificacoes');
            if (data.length > 0) {
                const ids = [];
                data.forEach(notif => {
                    ids.push(notif.id);
                    const div = document.createElement('div');
                    div.className = 'notificacao';

                    let mensagem = "";
                    if (typeof tipoUtilizador !== "undefined" && tipoUtilizador === "Passageiro" && notif.updated == 1) {
                        mensagem = `
                            A sua viagem com o condutor <strong>${notif.nome}</strong><br>
                            De: <strong>${notif.localidadeOrigem}</strong>, ${notif.ruaOrigem}<br>
                            Para: <strong>${notif.localidadeDestino}</strong>, ${notif.ruaDestino}<br>
                            <strong>Sofreu alterações!</strong>
                        `;
                    } else {
                        mensagem = `
                            <strong>${notif.nome}</strong> reservou uma viagem:<br>
                            De: <strong>${notif.localidadeOrigem}</strong>, ${notif.ruaOrigem}<br>
                            Para: <strong>${notif.localidadeDestino}</strong>, ${notif.ruaDestino}<br>
                            Em: ${notif.dataHora}
                        `;
                    }

                    div.innerHTML = `
                        <button class="fechar-btn">&times;</button>
                        <div>${mensagem}</div>
                        <div class="progress-bar"></div>
                    `;

                    div.querySelector('.fechar-btn').addEventListener('click', () => {
                        div.classList.add('slide-out');
                        setTimeout(() => div.remove(), 400);
                    });

                    setTimeout(() => {
                        div.classList.add('slide-out');
                        setTimeout(() => div.remove(), 400);
                    }, 10000);

                    container.appendChild(div);
                });

                fetch('apaga_notificacoes.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ids: ids })
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Notificações apagadas:", data);
                });
            }
        })
        .catch(error => console.error('Erro ao buscar notificações:', error));
}
setInterval(fetchNotificacoes, 1000);