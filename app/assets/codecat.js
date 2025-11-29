const app = new (function () {
    this.tbodycat = document.getElementById("tbodycat");
    this.idcategoria = document.getElementById("idcategoria");
    this.nombrecategoria = document.getElementById("nombrecategoria");

    this.listado = () => {
        fetch("../controllers/listas/listacat.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodycat.innerHTML = "";
                data.forEach((item) => {
                    this.tbodycat.innerHTML += `
                    <tr>
                        <td>${item.idcategoria} </td>
                        <td>${item.nombrecategoria} </td>
                        <td>
                            <a href="./ingresarcat.php?idcategoria=${item.idcategoria}">EDITAR</a>
                            <a href="javascript:;" class="btn btn-danger btn-sm" onclick="app.eliminar(${item.idcategoria})">ELIMINAR</a>
                        </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {
        let form = new FormData();
        form.append("nombrecategoria", this.nombrecategoria.value);
        form.append("idcategoria", this.idcategoria.value);
        if (this.idcategoria.value === "") {
            fetch("../controllers/ingresar/guardarcat.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Insertados con Exito");
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))

        } else {
            fetch("../controllers/ingresar/actualizarcat.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    window.location.href = "../views/datoscat.php"; // redirige a la página
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))
        }
    };

    this.editar = (id) => {
        var form = new FormData();
        form.append("id", id);
        fetch("../controllers/editar.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                this.id.value = data.id;
                this.nombres.value = data.nombres;
                this.email.value = data.email;
                this.edad.value = data.edad;
            })
            .catch((error) => console.log(error));
    };

    this.eliminar = (id) => {
        let form = new FormData();
        form.append("idcategoria", id);
        fetch("../controllers/listas/eliminarcat.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                alert("Eliminado con Exito");
                this.listado();
            })
            .catch((error) => console.log(error));
    };

    this.buscar = () => {
        let nombre = document.getElementById("buscarcat").value; // el input del formulario
        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscarcat.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodycat");
                tbody.innerHTML = ""; // limpia la tabla
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.idcategoria}</td>
                    <td>${item.nombrecategoria}</td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };


    this.limpiar = () => {
        this.idcategoria.value = "";
        this.nombrecategoria.value = "";
    };

})();
app.listado();
//app.guardar();