<script>
const tipoUtilizador = <?php echo isset($_SESSION['tipo']) ? '"' . htmlspecialchars($_SESSION['tipo'], ENT_QUOTES) . '"' : 'null'; ?>;
console.log("Tipo de utilizador:", tipoUtilizador);
</script>
<script src="scripts/notificacoes.js"></script>
<link rel="stylesheet" href="styles/notificacoes.css">
<div id="notificacoes" class="notificacao-container"></div>