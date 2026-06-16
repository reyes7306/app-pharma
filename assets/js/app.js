let idCat, idMed, idLote, fila, colorRow, process;

document.addEventListener('DOMContentLoaded', () => {
    cargarDatos('categorias');
    cargarDatos('medicamentos');
    cargarDatos('lotes');

    document.getElementById('btnAddCat').addEventListener('click', ()=> {
        process = "new";
        document.getElementById('modalCategoria').showModal();
    })

    document.getElementById('btnAddMed').addEventListener('click', ()=> {
        process = "new";
        document.getElementById('modalMedicamento').showModal();
    })

    document.getElementById('btnAddLote').addEventListener('click', ()=> {
        process = "new";
        document.getElementById('modalLote').showModal();
    })

    document.querySelector('#btnCanCat').addEventListener('click', ()=> {
        document.getElementById('modalCategoria').close();
    })

    document.querySelector('#btnCanMed').addEventListener('click', ()=> {
        document.getElementById('modalMedicamento').close();
    })

    document.querySelector('#btnCanLote').addEventListener('click', ()=> {
        document.getElementById('modalLote').close();
    })

    document.getElementById('categorias').addEventListener('click', (e) => {
        idCat = onSelectRow(e);
        cargarDatos('medicamentos');
        console.log('ID Categoria: ', idCat);
    });

    document.getElementById('medicamentos').addEventListener('click', (e) => {
        idMed = onSelectRow(e);
        cargarDatos('lotes');
        console.log('ID Medicamentos: ', idMed);
    });

    document.getElementById('lotes').addEventListener('click', (e) => {
        idLote = onSelectRow(e);
        console.log('ID Lote: ', idLote);
    });

    /* Obtener la referencia al formulario del boton submit
    document.addEventListener('submit', (e) => {
        e.preventDefault();

        guardar();
    });

    document.getElementById('btnAgregar').addEventListener('click', ()=> {
        process = "new";
        document.getElementById('modalActivo').showModal();
    })

    document.getElementById('btnCancelar').addEventListener('click', ()=> {
        document.getElementById('modalActivo').close();
    })

    document.getElementById('btnEditar').addEventListener('click', ()=> {
        process = "update";
        editar();
    })

    document.getElementById('btnEliminar').addEventListener('click', ()=> {
        eliminar();
    })*/

});

function cargarDatos(v) {
    let i;
    const fd = new FormData();
    fd.append('dato', v);
    if(v === 'medicamentos' && idCat)
        fd.append('id', idCat);
    if(v === 'lotes' && idMed)
        fd.append('id', idMed);
    fetch('./app/cargar_datos.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        if(v === 'categorias') {
            const tbody = document.querySelector('#categorias tbody');
            tbody.innerHTML = '';
            i = 0;
            data.forEach(dato => {
                const row = document.createElement('tr');
                idCat = (i == 0 ? dato.idCategoria : idCat);
                row.dataset.id = dato.idCategoria;
                row.innerHTML = `
                    <td>${dato.categoria}</td>
                    <td class="text-center">1</td>
                `;
                tbody.appendChild(row);
                i++;
            });
        } else if(v === 'medicamentos') {
            const tbody = document.querySelector('#medicamentos tbody');
            tbody.innerHTML = '';
            data.forEach(dato => {
                const row = document.createElement('tr');
                row.dataset.id = dato.codigo;
                row.innerHTML = `
                    <td>${dato.codigo}</td>
                    <td>${dato.nombreComercial}</td>
                    <td class="text-center">${dato.forma}</td>
                    <td class="text-center">${dato.concentracion}</td>
                    <td class="text-center fw-bold"><span class="badge-secondary ${dato.requiereReceta ? 'text-primary' : 'text-secondary'}">${dato.requiereReceta ? 'REQUERIDA' : 'VENTA LIBRE'}</span></td>
                `;
                tbody.appendChild(row);
            });
        } else if(v === 'lotes') {
            const tbody = document.querySelector('#lotes tbody');
            tbody.innerHTML = '';
            data.forEach(dato => {
                const row = document.createElement('tr');
                row.dataset.id = dato.idLote;
                row.innerHTML = `
                    <td>${dato.numeroLote}</td>
                    <td>${dato.fechaIngreso}</td>
                    <td class="text-center">${dato.fechaCaducidad}</td>
                    <td class="text-center">${dato.stock}</td>
                    <td class="text-center">${dato.ubicacion}</td>
                    <td>${dato.precioCompra}</td>
                    <td>${dato.precioVenta}</td>
                    <td class="text-center">Activo</td>
                `;
                tbody.appendChild(row);
            });
        }
    })
    .catch(error => console.error('Error:', error));
};

function guardar() {
    const fd = new FormData(document.getElementById('formActivo'));

    fd.append('process', process);
    fd.append('id', id);
    fetch('guardar.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        id = null;
        document.getElementById('modalActivo').close();
        cargar_activos();
    });
}

function editar() {
    const fd = new FormData();
    fd.append('id', id);
    fetch('edit.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('codigo').value = data.codigo;
        document.getElementById('descripcion').value = data.descripcion;
        document.getElementById('marca').value = data.marca;
        document.getElementById('modelo').value = data.modelo;
        document.getElementById('serie').value = data.numero_serie;
        document.getElementById('stockMinimo').value = data.stock_minimo;
        document.getElementById('existencias').value = data.existencias;
        document.getElementById('precio').value = data.precio;
        document.getElementById('modalActivo').showModal();
    })
}

function eliminar() {
    if(id) {
        if(confirm("¿Esta seguro de eliminar el registro?")) {
            const fd = new FormData();
            fd.append('id', id);
            fetch('eliminar.php', {
                method: 'POST',
                body: fd
            })
            .then(response => response.json())
            .then(data => {
                id = null;
                cargar_activos();
            })
        }
    } else
        alert("Debe seleccionar el registro a eliminar.")
}

function onSelectRow(e) {
    let id;
    if(fila) fila.style.background = colorRow;
    fila = e.target.closest('tr');
    if(fila && fila.parentElement.tagName !== "THEAD") {
        id = fila.dataset.id;
        colorRow = fila.style.background;
        fila.style.background = "#a2f5e4";
    }
    return id;
}

