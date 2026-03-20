const subAssuntos = {
    duvida: [
        "Reservas",
        "Pagamentos",
        "Conta de utilizador",
        "Outro"
    ],
    reclamacao: [
        "Reportar um utilizador",
        "Reportar um incidente",
        "Outro"
    ],
    problemas: [
        "Reservas",
        "Pagamentos",
        "Conta de utilizador",
        "Técnicos e/ou de Segurança",
        "Outro"
    ],
};

function updateSubassunto() {
    const assuntoSelect = document.getElementById("assunto");
    const subAssuntoSelect = document.getElementById("subassunto");
    const selectedAssunto = assuntoSelect.value;

    subAssuntoSelect.innerHTML = '';

    if(selectedAssunto){
        if(selectedAssunto !== "outro" && selectedAssunto !== "sugestao" && selectedAssunto !== "elogio"){
            subAssuntoSelect.disabled = false;

            subAssuntos[selectedAssunto].forEach(subassunto => {
                const op = document.createElement("option");
                op.value = subassunto.toLowerCase().replace(/\s+/g, '-');
                op.textContent = subassunto;
                subAssuntoSelect.appendChild(op);
            });    
        } else {
            subAssuntoSelect.disabled = true;
            const op = document.createElement("option");
            op.value = "";
            op.textContent = "";
            op.selected = true;
            op.disabled = true;
            subAssuntoSelect.appendChild(op);
        }
    } else {
        subAssuntoSelect.disabled = true;
        const op = document.createElement("option");
        op.value = "";
        op.textContent = "Primeiro selecione um assunto";
        op.selected = true;
        op.disabled = true;
        subAssuntoSelect.appendChild(op);
    }
}


document.addEventListener("DOMContentLoaded", function(){
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});