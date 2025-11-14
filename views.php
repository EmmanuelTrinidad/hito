<form method="POST" action="../controllers/procesarPedido.php">
    <label>ID Cliente: <label>
         <input type="number" name="idCliente" required>

    <h3>Libro:<h3>
    <label>ID libro:<label>
         <input type="number" name="carrito[0]idLibro]" required>

    <label>Cantidad:<label>
         <input type="number" name="carrito[0][cantidad]" required>

<button type="submit">Resgistrar Pedido</button>
</form>
