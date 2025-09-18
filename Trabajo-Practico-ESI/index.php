<?php require "partials/header.php" ?>

<div class="container mt-5">
    <div class="col-md-6 mx-auto p-4 shadow rounded bg-light">
        <h1 class="text-center text-primary mb-4">Bienvenidos a la clase de ESI</h1>
        <form action="def-palabra.php" method="post">
            <div class="mb-3">
                <label for="palabra" class="form-label fw-bold">Elige una palabra:</label>
                <select name="palabra" id="palabra" class="form-select">
                    <option value="autocuidado">Autocuidado</option>
                    <option value="respeto">Respeto</option>
                    <option value="amistad">Amistad</option>
                </select>
            </div>
            <div class="text-center">
                <input type="submit" value="Ver mensaje" class="btn btn-primary btn-lg px-4">
            </div>
        </form>
    </div>
</div>

<?php require "partials/footer.php" ?>





