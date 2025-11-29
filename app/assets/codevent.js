const app = new (function () {
    this.tbodyventa = document.getElementById("tbodyventa");
    this.idventa = document.getElementById("idventa");
    this.idcliente = document.getElementById("idcliente");
    this.idvendedor = document.getElementById("idvendedor");
    this.fechaventa = document.getElementById("fechaventa");
    this.totalventa = document.getElementById("totalventa");

    this.listadot = () => {
        fetch("../controllers/listas/listacliente.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodycliente.innerHTML = "";
                data.forEach((item) => {
                    this.tbodycliente.innerHTML += `
                    <tr>
                        <td>${item.idcliente} </td>
                        <td>${item.nombrescliente} </td>
                        <td>${item.telefonocliente} </td>
                        <td>${item.direccioncliente} </td>
                        <td>
                            <a id="btn-edit" onclick="app.editar(${item.idcliente})" href="./ingresarcl.php">EDITAR</a>
                            <a href="javascript:;" class="btnee" onclick="app.eliminar(${item.idcliente})">ELIMINAR</a>
                        </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardart = () => {
        let form = new FormData();
        form.append("idcliente", this.idcliente.value);
        form.append("idvendedor", this.idvendedor.value);
        form.append("fechaventa", this.fechaventa.value);
        form.append("totalventa", this.totalventa.value);
        form.append("idventa", this.idventa.value);
        if (this.idventa.value === "") {
            fetch("../controllers/ingresar/guardarventa.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Insertados con Exito");
                    this.listadot();
                    this.limpiart();

                })
                .catch((error) => console.log(error))

        } else {
            fetch("../controllers/ingresar/actualizarventa.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    this.listadot();
                    this.limpiart();

                })
                .catch((error) => console.log(error))
        }
    };

    this.editart = (idcliente) => {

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

    this.eliminart = (idcliente) => {
        let form = new FormData();
        form.append("idcliente", idcliente);
        fetch("../controllers/listas/eliminar .php", {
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

    this.limpiart = () => {
        this.idcliente.value = "";
        this.nombrescliente.value = "";
        this.direccioncliente.value = "";
        this.telefonocliente.value = "";
    };


})();
app.listadot();
//app.guardar();

