import VEICULOS from './marcasEmodelos.js';

if(window.location.href == "registo.php"){
  document.getElementById('registerImagem').addEventListener('change', function() {
    var fileName = this.files[0] ? this.files[0].name : "Nenhuma fotografia selecionada";
    document.getElementById('file-name').textContent = fileName;
  });

  document.addEventListener("DOMContentLoaded", function(){
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    if(userLogged) {
        var modal = new bootstrap.Modal(document.getElementById("userLoggedModal"), {
          backdrop: 'static',
          keyboard: false
        });
        modal.show();
  
        document.querySelector('#userLoggedModal .btn-success').addEventListener('click', function() {
          history.back();
        });
      }

  });
} else {
  function carregarMarcas() {
    const selectMarca = document.getElementById("condutorMarca");

    const marcasOrdenadas = [...VEICULOS.marcas].sort((a, b) => a.nome.localeCompare(b.nome));
    selectMarca.innerHTML = '<option value="" disabled selected>Marca do veículo</option>';

    marcasOrdenadas.forEach(marca => {
      const option = document.createElement("option");
      option.value = marca.id;
      option.textContent = marca.nome;
      selectMarca.appendChild(option);

    });
    selectMarca.disabled = false;

    selectMarca.addEventListener("change", function() {
      const marcaId = this.value;
        const marcaSelecionada = VEICULOS.marcas.find(m => m.id === marcaId);

        if(marcaSelecionada) {
          carregarModelos(marcaSelecionada.modelos);
        } else {
          document.getElementById('condutorModelo').innerHTML = '<option value="" disabled selected>Modelo do Veículo</option>';
          document.getElementById('condutorModelo').disabled = true;
        }
    });
  } 

  function carregarModelos(modelos) {
    const selectModelo = document.getElementById('condutorModelo');
    
    const modelosOrdenados = [...modelos].sort((a, b) => a.localeCompare(b));
    
    selectModelo.innerHTML = '<option value="" disabled selected>Marca do veículo</option>';

    modelosOrdenados.forEach(modelo => {
      const option = document.createElement('option');
      option.value = modelo;
      option.textContent = modelo;
      selectModelo.appendChild(option);
    });

    selectModelo.disabled = false;
  }
  
  document.addEventListener("DOMContentLoaded", function(){
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    carregarMarcas();

    document.getElementById('condutorMarca').addEventListener('change', function() {
      document.getElementById('marcaNomeHidden').value = this.options[this.selectedIndex].textContent;
    });
  });
}
