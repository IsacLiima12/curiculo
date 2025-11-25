<?php include "header.php"; ?>

<section class="content">
    <h2>Fale Conosco</h2>
    <form action="enviar.php" method="post">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="mensagem">Mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" rows="5" required></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>
</section>

<?php include "footer.php"; ?>
