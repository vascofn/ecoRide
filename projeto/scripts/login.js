document.addEventListener("DOMContentLoaded", function() {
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