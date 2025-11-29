const app = new (function () {
    this.tbodyven = document.getElementById("tbodyven");
    this.idvendedor = document.getElementById("idvendedor");
    this.nombresven = document.getElementById("nombresven");
    this.rol = document.getElementById("rol");
    this.passwordven = document.getElementById("passwordven");
    this.direccionven = document.getElementById("direccionven");
    this.telefonoven = document.getElementById("telefonoven");
    this.correoven = document.getElementById("correoven");

    this.listado = () => {
        fetch("../controllers/listas/listavendedor.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodyven.innerHTML = "";
                data.forEach((item) => {
                    this.tbodyven.innerHTML += `
                    <tr>
                        <td>${item.idvendedor} </td>
                        <td>${item.nombresven} </td>
                        <td>${item.passwordven} </td>
                        <td>${item.rol} </td>
                        <td>${item.direccionven} </td>
                        <td>${item.telefonoven} </td>
                        <td>${item.correoven} </td>
                        <td>
                            <a href="./ingresarven.php?idvendedor=${item.idvendedor}">EDITAR</a>
                            <a href="javascript:;" class="btnee" onclick="app.eliminar(${item.idvendedor})">ELIMINAR</a>
                        </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {
        let form = new FormData();
        form.append("nombresven", this.nombresven.value);
        form.append("passwordven", this.passwordven.value);
        form.append("rol", this.rol.value);
        form.append("direccionven", this.direccionven.value);
        form.append("telefonoven", this.telefonoven.value);
        form.append("correoven", this.correoven.value);
        form.append("idvendedor", this.idvendedor.value);
        if (this.idvendedor.value === "") {
            fetch("../controllers/ingresar/guardarven.php", {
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
            fetch("../controllers/ingresar/actualizarven.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    window.location.href = "../views/datosven.php"; // redirige a la página
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))
        }
    };

    this.editar = (idcliente) => {

        var form = new FormData();
        form.append("idcliente", idcliente);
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

    this.eliminar = (idvendedor) => {
        let form = new FormData();
        form.append("idvendedor", idvendedor);
        fetch("../controllers/listas/eliminarven.php", {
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
        let nombre = document.getElementById("buscarven").value; // el input del formulario
        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscarvende.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodyven");
                tbody.innerHTML = ""; // limpia la tabla
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.idvendedor}</td>
                    <td>${item.nombresven}</td>
                    <td>${item.passwordven}</td>
                    <td>${item.rol}</td>
                    <td>${item.direccionven}</td>
                    <td>${item.telefonoven}</td>
                    <td>${item.correoven}</td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };


    this.limpiar = () => {
        this.idvendedor.value = "";
        this.nombresven.value = "";
        this.passwordven.value = "";
        this.rol.value = "";
        this.direccionven.value = "";
        this.telefonoven.value = "";
        this.correoven.value = "";
    };


})();
app.listado();
//app.guardar();