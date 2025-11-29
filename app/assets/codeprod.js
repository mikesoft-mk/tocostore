const app = new (function () {
    this.tbodyprod = document.getElementById("tbodyprod");
    this.idproducto = document.getElementById("idproducto");
    this.nombreproducto = document.getElementById("nombreproducto");
    this.precioproducto = document.getElementById("precioproducto");
    this.stock = document.getElementById("stock");
    this.idproveedor = document.getElementById("idproveedor");
    this.idcategoria = document.getElementById("idcategoria");

    this.listado = () => {
        fetch("../controllers/listas/listaprod.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodyprod.innerHTML = "";
                const rol = data.rol;

                data.producto.forEach((item) => {
                    let acciones = "";

                    if (rol === "Administrador") {
                        acciones = `
                        <a href="./ingresarprod.php?idproducto=${item.idproducto}">EDITAR</a>
                        <a href="javascript:;" onclick="app.eliminar(${item.idproducto})">ELIMINAR</a>
                    `;
                    } else {
                        acciones = `<p>Acionnes denegada 🚫</p>`;
                    }
                    this.tbodyprod.innerHTML += `
                    <tr>
                        <td>${item.idproducto} </td>
                        <td>${item.nombreproducto} </td>
                        <td>${item.precioproducto} </td>
                        <td>${item.stock} </td>
                        <td>${item.idproveedor} </td>
                        <td>${item.nombresprov} </td>
                        <td>${item.idcategoria} </td>
                        <td>${item.nombrecategoria} </td>
                        <td>${acciones}</td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {
        let form = new FormData();
        form.append("nombreproducto", this.nombreproducto.value);
        form.append("precioproducto", this.precioproducto.value);
        form.append("stock", this.stock.value);
        form.append("idproveedor", this.idproveedor.value);
        form.append("idcategoria", this.idcategoria.value);
        form.append("idproducto", this.idproducto.value);
        if (this.idproducto.value === "") {
            fetch("../controllers/ingresar/guardarprod.php", {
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
            fetch("../controllers/ingresar/actualizarprod.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    window.location.href = "../views/datosprod.php"; // redirige a la página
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

    this.eliminar = (idproducto) => {
        let form = new FormData();
        form.append("idproducto", idproducto);
        fetch("../controllers/listas/eliminarprod.php", {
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
        let nombre = document.getElementById("buscarprod").value; // el input del formulario
        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscarprod.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodyprod");
                tbody.innerHTML = ""; // limpia la tabla
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                        <td>${item.idproducto} </td>
                        <td>${item.nombreproducto} </td>
                        <td>${item.precioproducto} </td>
                        <td>${item.stock} </td>
                        <td>${item.idproveedor} </td>
                        <td>${item.nombresprov} </td>
                        <td>${item.idcategoria} </td>
                        <td>${item.nombrecategoria} </td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };



    this.limpiar = () => {
        this.idproducto.value = "";
        this.nombreproducto.value = "";
        this.precioproducto.value = "";
        this.stock.value = "";
        this.idproveedor.value = "";
        this.idcategoria.value = "";
    };


})();
app.listado();
//app.guardar();