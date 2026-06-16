<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaStock</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header>

    </header>
    <main class="container">
        <section class="cards-group">
            <article class="card span-2">

            </article>
            <article class="card span-2">

            </article>
            <article class="card span-2">

            </article>
            <article class="card span-2 bg-primary">

            </article>
            <article class="card span-5">
                <div class="card-header">
                    <div class="title-header">
                        <i class="fa-solid fa-pills"></i> Medicamentos
                    </div>
                    <div class="icons-header">
                        <i id="btnAddMed" class="fa-solid fa-plus text-primary"></i>
                        <i id="btnEditMed" class="fa-solid fa-pencil text-secondary"></i>
                        <i id="btnDelMed" class="fa-regular fa-trash-can text-danger"></i>
                    </div>
                </div>
                <div class="card-body">
                    <table id="medicamentos">
                        <thead>
                            <tr>
                                <th>Código Único</th>
                                <th>Nombre Comercial</th>
                                <th>Forma</th>
                                <th>Concentración</th>
                                <th>Receta</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </article>
            <article class="card span-3">
                <div class="card-header">
                    <div class="title-header">
                        <i class="fa-solid fa-shapes"></i> Categorías
                    </div>
                    <div class="icons-header">
                        <i id="btnAddCat" class="fa-solid fa-plus text-primary"></i>
                        <i id="btnEditCat" class="fa-solid fa-pencil text-secondary"></i>
                        <i id="btnDelCat" class="fa-regular fa-trash-can text-danger"></i>
                    </div>
                </div>
                <div class="card-body">
                    <table id="categorias">
                        <thead>
                            <tr>
                                <th colspan="2">Nombre de la categoría</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </article>
            <article class="card span">
                <div class="card-header">
                    <div class="title-header">
                        <i class="fa-regular fa-clipboard"></i> Trazabilidad de Lotes
                    </div>
                    <div class="buttons-header">
                        <button id="btnAddLote" type="button" class="active">Agregar Lote</button>
                        <button type="button">Editar</button>
                        <button type="button">Eliminar</button>
                    </div>
                </div>
                <div class="card-body">
                    <table id="lotes">
                        <thead>
                            <tr>
                                <th>Nº Lote</th>
                                <th>Ingreso</th>
                                <th>Caducidad</th>
                                <th>Stock</th>
                                <th>Ubicación</th>
                                <th>P. Compra</th>
                                <th>P. Venta</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <dialog id="modalCategoria" class="dialog-sm">
        <div class="card">
            <div class="card-header border-b">
                <h3>Categorias</h3>
            </div>
            <div class="card-body p-1rem">
                <form id="formCategoria" class="form">
                    <div class="form-group">
                        <label for="nombreCat" class="form-label">Nombre:</label>
                        <input type="text" id="nombreCat" name="nombreCat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-secondary">Guardar</button>
                        <button id="btnCanCat" type="button" class="btn btn-secondary">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <dialog id="modalMedicamento" class="dialog-md">
        <div class="card">
            <div class="card-header border-b">
                <h3>Medicamentos</h3>
            </div>
            <div class="card-body p-1rem">
                <form id="formMedicamento" class="form">
                    <div class="form-group">
                        <label for="codigo" class="form-label">Código único:</label>
                        <input type="text" id="codigo" name="codigo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nomComercial" class="form-label">Nombre comercial:</label>
                        <input type="text" id="nomComercial" name="nomComercial" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nomGenerico" class="form-label">Nombre generico:</label>
                        <input type="text" id="nomGenerico" name="nomGenerico" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="forma" class="form-label">Forma:</label>
                        <input type="text" id="forma" name="forma" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="concentracion" class="form-label">Concentración:</label>
                        <input type="text" id="concentracion" name="concentracion" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="reqReceta" class="form-label">Requiere receta:</label>
                        <select name="reqReceta" id="reqReceta" class="form-control" required>
                            <option value=0>Venta libre</option>
                            <option value=1>Requerida</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-secondary">Guardar</button>
                        <button id="btnCanMed" type="button" class="btn btn-secondary">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <dialog id="modalLote" class="dialog-sm">
        <div class="card">
            <div class="card-header border-b">
                <h3>Lotes</h3>
            </div>
            <div class="card-body p-1rem">
                <form id="formLote" class="form">
                    <div class="form-group grid-2">
                        <div>
                            <label for="numLote" class="form-label">Número de lote:</label>
                            <input type="text" id="numLote" name="numLote" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group grid-2">
                        <div>
                            <label for="fecIngreso" class="form-label">Fecha de ingreso:</label>
                            <input type="date" id="fecIngreso" name="fecIngreso" class="form-control" required>
                        </div>
                        <div>
                            <label for="fecCaducidad" class="form-label">Fecha caducidad:</label>
                            <input type="date" id="fecCaducidad" name="fecCaducidad" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group grid-2">
                        <div>
                            <label for="stock" class="form-label">Existencias:</label>
                            <input type="text" id="stock" name="stock" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="ubicacion" class="form-label">Ubicación:</label>
                        <input type="text" id="ubicacion" name="ubicacion" class="form-control" required>
                    </div>
                    <div class="form-group grid-2">
                        <div>
                            <label for="precioCompra" class="form-label">Precio de compra:</label>
                            <input type="text" id="precioCompra" name="precioCompra" class="form-control" required>
                        </div>
                        <div>
                            <label for="precioVenta" class="form-label">Precio de venta:</label>
                            <input type="text" id="precioVenta" name="precioVenta" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-secondary">Guardar</button>
                        <button id="btnCanLote" type="button" class="btn btn-secondary">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <script src="assets/js/app.js"></script>
</body>
</html>