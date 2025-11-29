const app = new (function () {
    this.tbodycliente = document.getElementById("tbodycliente");
    this.idcliente = document.getElementById("idcliente");
    this.nombrescliente = document.getElementById("nombrescliente");
    this.telefonocliente = document.getElementById("telefonocliente");
    this.direccioncliente = document.getElementById("direccioncliente");
    this.buscarcliente = document.getElementById("buscarcliente");

    this.listado = () => {
        fetch("../controllers/listas/listacliente.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodycliente.innerHTML = "";
                const rol = data.rol;

                data.clientes.forEach((item) => {
                    let acciones = "";

                    if (rol === "Administrador") {
                        acciones = `
                        <a href="./ingresarcl.php?idcliente=${item.idcliente}">EDITAR</a>
                        <a href="javascript:;" onclick="app.eliminar(${item.idcliente})">ELIMINAR</a>
                    `;
                    } else {
                        acciones = `<p>Acionnes denegada 🚫</p>`;
                    }
                    this.tbodycliente.innerHTML += `
                    <tr>
                        <td>${item.idcliente} </td>
                        <td>${item.nombrescliente} </td>
                        <td>${item.telefonocliente} </td>
                        <td>${item.direccioncliente} </td>
                        <td>${acciones}</td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {
        let form = new FormData();
        form.append("nombrescliente", this.nombrescliente.value);
        form.append("telefonocliente", this.telefonocliente.value);
        form.append("direccioncliente", this.direccioncliente.value);
        form.append("idcliente", this.idcliente.value);
        if (this.idcliente.value === "") {
            fetch("../controllers/ingresar/guardarcliente.php", {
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
            fetch("../controllers/ingresar/actualizarcliente.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    window.location.href = "../views/datosregistrar.php"; // redirige a la página
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))
        }
    };

    this.editar = (idcliente) => {

        var form = new FormData();
        form.append("idcliente", idcliente);
        fetch("../controllers/listas/editarcliente.php", {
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

    this.eliminar = (idcliente) => {
        let form = new FormData();
        form.append("idcliente", idcliente);
        fetch("../controllers/listas/eliminarcliente.php", {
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

    this.limpiar = () => {
        this.idcliente.value = "";
        this.nombrescliente.value = "";
        this.direccioncliente.value = "";
        this.telefonocliente.value = "";
    };

    this.buscar = () => {
        let nombre = document.getElementById("buscarcliente").value; // el input del formulario
        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscarcli.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodycliente");
                tbody.innerHTML = ""; // limpia la tabla
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.idcliente}</td>
                    <td>${item.nombrescliente}</td>
                    <td>${item.telefonocliente}</td>
                    <td>${item.direccioncliente}</td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };



})();
app.listado();
//app.guardar();

