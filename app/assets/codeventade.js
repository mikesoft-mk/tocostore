const app = new (function () {
    this.tbodydetalle = document.getElementById("tbodydetalle");
    this.tbodydetalle2 = document.getElementById("tbodydetalle2");
    this.tbodyventa = document.getElementById("tbodyventa");
    this.tbodyventa2 = document.getElementById("tbodyventa2");
    this.iddetalle = document.getElementById("iddetalle");
    this.cantidad = document.getElementById("cantidad");
    this.idproducto = document.getElementById("idproducto");
    this.preciounitario = document.getElementById("preciounitario");
    this.subtotal = document.getElementById("subtotal");
    this.idventa = document.getElementById("idventa");

    this.idcliente = document.getElementById("idcliente");
    this.idvendedor = document.getElementById("idvendedor");
    this.fechaventa = document.getElementById("fechaventa");
    this.totalventa = document.getElementById("totalventa");

    this.totalVenta = 0;

    this.listado = () => {
        fetch("../controllers/listas/listadetalle.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodydetalle.innerHTML = "";
                const rol = data.rol;

                data.detalleventa.forEach((item) => {
                    let acciones = "";

                    if (rol === "Administrador") {
                        acciones = `
                        <a onclick="app.editar(${item.iddetalle})" href="javascript:;">EDITAR</a>
                        <a href="javascript:;" onclick="app.eliminar(${item.iddetalle},${item.idproducto},${item.cantidad}, ${item.subtotal})">ELIMINAR</a>
                    `;
                    } else {
                        acciones = `<p>Acionnes denegada 🚫</p>`;
                    }
                    this.tbodydetalle.innerHTML += `
                    <tr>
                        <td>${item.iddetalle} </td>
                        <td>${item.idventa} </td>
                        <td>${item.idproducto} </td>
                        <td>${item.nombreproducto} </td>
                        <td>${item.cantidad} </td>
                        <td>${item.preciounitario} </td>
                        <td>${item.subtotal} </td>
                        <td>${acciones}</td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.listado2 = () => {
        fetch("../controllers/listas/listaventa.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodyventa.innerHTML = "";
                const rol = data.rol;

                data.ventas.forEach((item) => {

                    this.tbodyventa.innerHTML += `
                    <tr>
                        <td>${item.idventa} </td>
                        <td>${item.totalventa} </td>
                        <td>${item.fechaventa} </td>
                        <td>${item.idcliente} </td>
                        <td>${item.nombrescliente} </td>
                        <td>${item.idvendedor} </td>
                        <td>${item.nombresven} </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.listado4 = () => {
        fetch("../controllers/listas/listaventa2.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodyventa2.innerHTML = "";
                const rol = data.rol;

                data.ventas.forEach((item) => {

                    this.tbodyventa2.innerHTML += `
                    <tr>
                        <td>${item.idventa} </td>
                        <td>${item.totalventa} </td>
                        <td>${item.fechaventa} </td>
                        <td>${item.idcliente} </td>
                        <td>${item.nombrescliente} </td>
                        <td>${item.idvendedor} </td>
                        <td>${item.nombresven} </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };


    this.listado3 = () => {
        fetch("../controllers/listas/listadetalle2.php")
            .then((res) => res.json())
            .then((data) => {
                this.tbodydetalle2.innerHTML = "";
                const rol = data.rol;

                data.detalleventa.forEach((item) => {
                    this.tbodydetalle2.innerHTML += `
                    <tr>
                        <td>${item.iddetalle} </td>
                        <td>${item.idventa} </td>
                        <td>${item.idproducto} </td>
                        <td>${item.nombreproducto} </td>
                        <td>${item.cantidad} </td>
                        <td>${item.preciounitario} </td>
                        <td>${item.subtotal} </td>
                    </tr>
                    `;
                });
            })
            .catch((error) => console.log(error));
    };

    this.guardar = () => {

        let idproducto = this.idproducto.value;
        let cantidad = parseFloat(this.cantidad.value);

        // Validar cantidad negativa o cero
        if (cantidad <= 0) {
            alert("La cantidad debe ser mayor a cero");
            return;
        }

        // Consultar stock real del producto
        let formStock = new FormData();
        formStock.append("idproducto", idproducto);
        fetch("../controllers/listas/stockproducto.php", { method: "POST", body: formStock })
            .then((res) => res.json())
            .then((data) => {

                let stockDisponible = parseFloat(data.stock);

                if (cantidad > stockDisponible) {
                    alert("Cantidad ingresada supera el stock disponible (" + stockDisponible + ")");
                    return;
                }

                let form = new FormData();
                form.append("idventa", this.idventa.value);
                form.append("idproducto", this.idproducto.value);
                form.append("cantidad", this.cantidad.value);
                form.append("preciounitario", this.preciounitario.value);
                //form.append("subtotal", this.subtotal.value);
                form.append("iddetalle", this.iddetalle.value);
                if (this.iddetalle.value === "") {
                    //
                    fetch("../controllers/ingresar/guardardetalle.php", {
                        method: "POST",
                        body: form,
                    })
                        .then((res) => res.json())
                        .then((data) => {
                            //console.log(data);
                            alert("Datos Insertados con Exito");

                            let subt = parseFloat(this.cantidad.value) * parseFloat(this.preciounitario.value);
                            this.totalVenta += subt;
                            // Actualiza input TOTAL
                            document.getElementById("totalventa").value = this.totalVenta.toFixed(2);

                            // 🔹 Restar stock en backend
                            let formStockrest = new FormData();
                            formStockrest.append("idproducto", this.idproducto.value);
                            formStockrest.append("cantidad", this.cantidad.value);

                            fetch("../controllers/ingresar/restarstock.php", { method: "POST", body: formStockrest })
                                .then(res => res.json())
                                .then(data => {
                                    console.log("Stock actualizado correctamente");
                                })
                                .catch((error) => console.log(error))
                            this.listado();
                            this.limpiar();
                        })
                        .catch((error) => console.log(error))

                } else {
                    fetch("../controllers/ingresar/actualizardetalle.php", {
                        method: "POST",
                        body: form,
                    })
                        .then((res) => res.json())
                        .then((data) => {
                            //console.log(data);
                            alert("Datos Actualizados con Exito");
                            this.listado();
                            this.limpiar();
                        })
                        .catch((error) => console.log(error))
                }
            })
            .catch((error) => console.log(error))
    };

    this.editar = (iddetalle) => {

        var form = new FormData();
        form.append("iddetalle", iddetalle);
        fetch("../controllers/listas/editardetalle.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                this.idventa.value = data.idventa;
                this.idproducto.value = data.idproducto;
                this.cantidad.value = data.cantidad;
                this.preciounitario.value = data.preciounitario;
                // this.subtotal.value = data.subtotal;
                this.iddetalle.value = data.iddetalle;

            })

            .catch((error) => console.log(error));
    };
    this.editar2 = (idventa) => {

        var form = new FormData();
        form.append("idventa", idventa);
        fetch("../controllers/listas/editarventa.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                this.idventa.value = data.idventa;
                this.idcliente.value = data.idcliente;
                this.idproveedor.value = data.idproveedor;
                this.totalventa.value = data.totalventa;
                // this.subtotal.value = data.subtotal;
                //this.iddetalle.value = data.iddetalle;

            })

            .catch((error) => console.log(error));
    };

    this.eliminar = (iddetalle, idproducto, cantidad, subtotal) => {

        let formStocksum = new FormData();
        formStocksum.append("idproducto", idproducto);
        formStocksum.append("cantidad", cantidad);

        fetch("../controllers/ingresar/sumarstock.php", { method: "POST", body: formStocksum })
            .then(res => res.json())
            .then(data => {
                console.log("Stock  + actualizado correctamente");

                let form = new FormData();
                form.append("iddetalle", iddetalle);
                fetch("../controllers/listas/eliminardetalle.php", {
                    method: "POST",
                    body: form,
                })
                    .then((res) => res.json())
                    .then((data) => {
                        alert("Eliminado con Exito");

                        if (this.totalVenta == 0.00) {
                            this.totalVenta = 0.00;
                            // Actualiza input TOTAL
                            document.getElementById("totalventa").value = this.totalVenta.toFixed(2);
                        } else {
                            this.totalVenta -= parseFloat(subtotal);
                            document.getElementById("totalventa").value = this.totalVenta.toFixed(2);
                        }

                    })
                    .catch((error) => console.log(error))
                this.listado();
            })
            .catch((error) => console.log(error));
    };

    this.limpiar = () => {
        this.idventa.value = "";
        //this.idproducto.value = "";
        this.cantidad.value = "";
        //this.preciounitario.value = "";
        //this.subtotal.value = "";
        //this.preciounitario.value = "";
    };

    this.limpiarventa = () => {
        this.idcliente.value = "";
        // this.idvendedor.value = "";
        this.fechaventa.value = "";
        this.ventatotal.value = "";
        //this.subtotal.value = "";
        //this.preciounitario.value = "";
    };

    this.nuevaventa = () => {

        // this.totalVenta = 0;
        //document.getElementById("totalventa").value = '0.00';

        let form = new FormData();
        form.append("idcliente", this.idcliente.value);
        form.append("idvendedor", this.idvendedor.value);
        form.append("fechaventa", this.fechaventa.value);
        form.append("idventa", this.idventa.value);
        if (this.idventa.value === "") {
            fetch("../controllers/ingresar/guardarventa.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Venta Creada con Exito");

                    //this.listado();
                    this.listado2();
                    this.limpiar();

                })
                .catch((error) => console.log(error))

        } else {
            fetch("../controllers/ingresar/actualizardetalle.php", {
                method: "POST",
                body: form,
            })
                .then((res) => res.json())
                .then((data) => {
                    //console.log(data);
                    alert("Datos Actualizados con Exito");
                    this.listado();
                    this.limpiar();

                })
                .catch((error) => console.log(error))
        }
    };

    this.cobrarventa = () => {
        let form = new FormData();
        form.append("idcliente", this.idcliente.value);
        form.append("idvendedor", this.idvendedor.value);
        form.append("fechaventa", this.fechaventa.value);
        form.append("totalventa", this.totalventa.value);
        form.append("idventa", this.idventa.value);

        fetch("../controllers/ingresar/actualizarventa.php", {
            method: "POST",
            body: form,
        })
            .then((res) => res.json())
            .then((data) => {
                //console.log(data);
                alert("Venta Registrada");
                this.totalVenta = 0.00;
                // Actualiza input TOTAL
                document.getElementById("totalventa").value = this.totalVenta.toFixed(2);

                this.listado2();
                this.limpiarventa();

            })
            .catch((error) => console.log(error))

    };

    this.buscarven = () => {
        let fechainicio = document.getElementById("fechainicio").value;
        let fechafinal = document.getElementById("fechafinal").value;

        let form = new FormData();
        form.append("fechainicio", fechainicio);
        form.append("fechafinal", fechafinal);

        fetch("../controllers/listas/buscarven.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodyventa2");
                tbody.innerHTML = "";
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.idventa} </td>
                        <td>${item.totalventa} </td>
                        <td>${item.fechaventa} </td>
                        <td>${item.idcliente} </td>
                        <td>${item.nombrescliente} </td>
                        <td>${item.idvendedor} </td>
                        <td>${item.nombresven} </td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };

    this.buscardet = () => {
        let nombre = document.getElementById("buscardetalle").value;

        let form = new FormData();
        form.append("nombre", nombre);

        fetch("../controllers/listas/buscardet.php", {
            method: "POST",
            body: form,
        })
            .then(res => res.json())
            .then(data => {
                let tbody = document.querySelector("#tbodydetalle2");
                tbody.innerHTML = "";
                data.forEach(item => {
                    tbody.innerHTML += `
                <tr>
                    <td>${item.iddetalle} </td>
                        <td>${item.idventa} </td>
                        <td>${item.idproducto} </td>
                        <td>${item.nombreproducto} </td>
                        <td>${item.cantidad} </td>
                        <td>${item.preciounitario} </td>
                        <td>${item.subtotal} </td>
                </tr>
            `;
                });
            })
            .catch(error => console.error(error));
    };


})();
//app.listado();
//app.listado2();
app.listado3();
app.listado4();
//app.guardar();

