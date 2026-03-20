document.getElementById("alterImagem").addEventListener("change", function(event) {
    const file = event.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById("previewImg").src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});


document.addEventListener("DOMContentLoaded", function(){
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if(alert.id !== "noResultsMessage"){
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();    
            }
        });
    }, 5000);
});

document.getElementById('showPasswordFields').addEventListener('click', function() {
    const passwordFields = document.getElementById('passwordFields');
    const changeBtn = document.getElementById('showPasswordFields');
    if (passwordFields.style.display === 'none') {
        changeBtn.textContent = 'Cancelar';
        passwordFields.style.display = 'block';
        document.getElementById('alterPassword').required = true;
        document.getElementById('alterPassword').setAttribute('value', "");
        document.getElementById('confirmPassword').required = true;
        document.getElementById('confirmPassword').setAttribute('value', "");
    } else {
        changeBtn.textContent = 'Alterar Password';
        passwordFields.style.display = 'none';
        document.getElementById('alterPassword').required = false;
        document.getElementById('confirmPassword').required = false;
    }
});

document.querySelectorAll('.toggle-evaluation').forEach(button => {
    button.addEventListener('click', function() {
      const evaluationArea = this.previousElementSibling;
      if(evaluationArea.style.display === 'none') {
        evaluationArea.style.display = 'block';
        this.innerHTML = '<i class="fas fa-times"></i> Cancelar';
      } else {
        evaluationArea.style.display = 'none';
        this.innerHTML = '<i class="fas fa-comment-alt"></i> Avaliar Condutor';
      }
    });
});