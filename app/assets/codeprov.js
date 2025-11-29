const app = new (function () {
    this.tbodyprov = document.getElementById("tbodyprov");
    this.idproveedor = document.getElementById("idproveedor");
    this.nombresprov = document.getElementById("nombresprov");
    this.direccionprov = document.getElementById("direccionprov");
    this.telefonoven = document.getElementById("telefonoven");
    this.nombrenegocio = document.getElementById("nombrenegocio");
    this.tipomercancia = document.getElementById("tipomercancia");

    this.listado = () => {
        fetch("../controllers/listas/listaprov.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodyprov.innerHTML = "";
                data.forEach((item) => {
                    this.tbodyprov.innerHTML += `
                    <tr>
                        <td>${item.idproveedor} </td>
                        <td>${item.nombresprov} </td>
                        <td>${item.direccionprov} </td>
                        <td>${item.telefonoven} </td>
                        <td>${item.nombrenegocio} </td>
                        <td>${item.tipomercancia} </td>
                        <td>
                            <a href="./ingresarprov.php?idproveedor=${item.idproveedor}">EDITAR</a>
                            <a href="javascript:;" class="btnee" onclick="app.eliminar(${item.idproveedor})">ELIMINAR</a>
                        </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {
        let form = new FormData();
        form.append("nombresprov", this.nombresprov.value);
        form.append("direccionprov", this.direccionprov.value);
        form.append("telefonoven", this.telefonoven.value);
        form.append("nombrenegocio", this.nombrenegocio.value);
        form.append("tipomercancia", this.tipomercancia.value);
        form.append("idproveedor", this.idproveedor.value);
        if (this.idproveedor.value === "") {
            fetch("../controllers/ingresar/guardarprov.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Insertados con Exito");
                    //this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))

        } else {
            fetch("../controllers/ingresar/actualizarprov.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    window.location.href = "../views/datosprov.php"; // redirige a la página
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))
        }
    };

    this.editar = (idproveedor) => {

        var form = new FormData();
        form.append("idproveedor", idproveedor);
        fetch("../controllers/ingresar/editarcliente.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                this.idcliente.value = data.idcliente;
                this.nombrescliente.value = data.nombrescliente;
                this.telefonocliente.value = data.telefonocliente;
                this.direccioncliente.value = data.direccioncliente;
            })

            .catch((error) => console.log(error));
    };

    this.eliminar = (idproveedor) => {
        let form = new FormData();
        form.append("idproveedor", idproveedor);
        fetch("../controllers/listas/eliminarprov.php", {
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
        let nombre = document.getElementById("buscarprov").value; // el input del formulario
        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscarprov.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodyprov");
                tbody.innerHTML = ""; // limpia la tabla
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.idproveedor}</td>
                    <td>${item.nombresprov}</td>
                    <td>${item.direccionprov}</td>
                    <td>${item.telefonoven}</td>
                    <td>${item.nombrenegocio}</td>
                    <td>${item.tipomercancia}</td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };


    this.limpiar = () => {
        this.idproveedor.value = "";
        this.nombresprov.value = "";
        this.direccionprov.value = "";
        this.telefonoven.value = "";
        this.nombrenegocio.value = "";
        this.tipomercancia.value = "";
    };


})();
app.listado();
//app.guardar();