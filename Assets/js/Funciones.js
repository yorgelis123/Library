let tblUsers, tblAuthors, tblBooks;
document.addEventListener("DOMContentLoaded", function () {

    tblUsers = $('#tblUsers').DataTable({
        ajax: {
            url: base_url + "Users/listar",
            dataSrc: ''
        },
        columns: [
            { 'data': 'id_User' },
            { 'data': 'name' },
            { 'data': 'user' },
            { 'data': 'state' },
            { 'data': 'acciones' }
        ]
    });
    //fin de la tabla usuarios
    tblAuthors = $('#tblAuthors').DataTable({
        ajax: {
            url: base_url + "Authors/listar",
            dataSrc: ''
        },
        columns: [
            { 'data': 'name' },
            { 'data': 'state' },
            { 'data': 'acciones' }
        ]
    });
    //fin de la tabla autores
    tblBooks = $('#tblBooks').DataTable({
        ajax: {
            url: base_url + "Books/listar",
            dataSrc: ''
        },
        columns: [
            { 'data': 'name' },
            { 'data': 'author' },
            { 'data': 'state' },
            { 'data': 'acciones' }
        ]
    });

})

// INICIO USUARIOS
function frmUser() {
    document.getElementById("title").innerHTML = "Nuevo Usuario";
    document.getElementById("btnAccion").innerHTML = "Registrar";
    document.getElementById("claves").classList.remove("d-none"); 
    document.getElementById("frmUser").reset();
    $("#nuevoUser").modal("show");
    document.getElementById("id").value = "";

}

function registrarUser(e) {
    e.preventDefault();
    const name = document.getElementById("name");
    const user = document.getElementById("user");
    const password = document.getElementById("password");
    const confirmar = document.getElementById("confirmar");

    // Validación de campos vacíos
    if (name.value == "" || user.value == "" ) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "Todos Los Campos Son Obligatorios",
            showConfirmButton: false,
            timer: 3000
        });
    } else {
        const url = base_url + "Users/registrar";
        const frm = document.getElementById("frmUser");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                if (res == "si") {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Usuario registrado con éxito',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    frm.reset();
                    $("#nuevoUser").modal("hide");
                    tblUsers.ajax.reload();
                }else if (res == "modificado") {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Usuario modificado con éxito',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#nuevoUser").modal("hide");
                    tblUsers.ajax.reload();
                } else{
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: res,
                        showConfirmButton: false,
                        timer: 3000
                    });
                } 
            }
        }
    }
}
function btnEditarUser(id) {
    document.getElementById("title").innerHTML = "Modificar Usuario";
    document.getElementById("btnAccion").innerHTML = "Modificar";
    const url = base_url + "Users/editar/" + id;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            document.getElementById("id").value = res.id;
            document.getElementById("name").value = res.name;
            document.getElementById("user").value = res.user;
            document.getElementById("claves").classList.add("d-none"); 
            $("#nuevoUser").modal("show");
        }
    }

        
    

}
function btnEliminarUser(id) {
    Swal.fire({
        title: "Esta seguro de inhabilitar?",
        text: "El usuario no se eliminara de forma permanente, solo cambiara el estado a inactivo!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si",
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Users/eliminar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Usuario deshabilitado con exito.",
                            icon: "success"
                        });
                        tblUsers.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });

}
function btnReingresarUser(id) {
    Swal.fire({
        title: "Esta seguro de reingresar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si",
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Users/reingresar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Usuario reingresado con exito.",
                            icon: "success"
                        });
                        tblUsers.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });

}
// FIN USUARIO


// INICIO AUTORES
function frmAuthor() {
    document.getElementById("title").innerHTML = "Nuevo Autor";
    document.getElementById("btnAccion").innerHTML = "Registrar";
    document.getElementById("frmAuthor").reset();
    $("#nuevoAuthor").modal("show");
    document.getElementById("id").value = "";
}
function registrarAuthor(e) {
    e.preventDefault();
    const name = document.getElementById("name");
    if (name.value == "") {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "Todos los campos son obligatorios",
            showConfirmButton: false,
            timer: 3000
        });

    }else if (!/^[a-zA-Z\s]+$/.test(name.value)) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "El nombre solo puede contener letras",
            showConfirmButton: false,
            timer: 3000
        });
    } else {
        const url = base_url + "Authors/registrar";
        const frm = document.getElementById("frmAuthor");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                if (res == "si") {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Autor registrado con exito',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    frm.reset();
                    $("#nuevoAuthor").modal("hide");
                    tblAuthors.ajax.reload();
                } else if (res == "modificado") {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Autor modificado con exito',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#nuevoAuthor").modal("hide");
                    tblAuthors.ajax.reload();
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: res,
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            }
        }

    }
}
function btnEditarAuthor(id) {
    document.getElementById("title").innerHTML = "Modificar Autor";
    document.getElementById("btnAccion").innerHTML = "Modificar";
    const url = base_url + "Authors/editar/" + id;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            document.getElementById("id").value = res.id;
            document.getElementById("name").value = res.name;
            $("#nuevoAuthor").modal("show");
        }
    }

}
function btnEliminarAuthor(id) {
    Swal.fire({
        title: "Esta seguro de inhabilitar?",
        text: "el autor no se eliminara de forma permanente, solo cambiara el estado a inactivo!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "si",
        cancelButtonText: 'no'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Authors/eliminar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Autor deshabilitado con exito.",
                            icon: "success"
                        });
                        tblAuthors.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });

}
function btnReingresarAuthor(id) {
    Swal.fire({
        title: "Esta seguro de reingresar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "si",
        cancelButtonText: 'no'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Authors/reingresar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Autor reingresado con exito.",
                            icon: "success"
                        });
                        tblAuthors.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });

}
// FIN AUTORES

// INICIO LIBROS

function frmBook() {
    document.getElementById("title").innerHTML = "Nuevo Libro";
    document.getElementById("btnAccion").innerHTML = "Registrar";
    document.getElementById("frmBook").reset();
    document.getElementById("id").value = "";
    $("#nuevoBooks").modal("show");
}
function registrarBook(e) {
    e.preventDefault();
    const name = document.getElementById("name");
    const id_Author = document.getElementById("author");
    if (name.value == "") {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "Todos los campos son obligatorios",
            showConfirmButton: false,
            timer: 3000
        });
    }else if (!/^[a-zA-Z\s]+$/.test(name.value)) {
        Swal.fire({
            position: "top-end",
            icon: "error",
            title: "El nombre solo puede contener letras",
            showConfirmButton: false,
            timer: 3000
        });
    } else {
        const url = base_url + "Books/registrar";
        const frm = document.getElementById("frmBook");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                const res = JSON.parse(this.responseText);
                if (res == "si") {
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: "Libro registrado con exito",
                        showConfirmButton: false,
                        timer: 3000
                    });
                    frm.reset();
                    $("#nuevoBook").modal("hide");
                    tblBooks.ajax.reload();
                } else if (res == "modificado") {
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: "Libro modificado con exito",
                        showConfirmButton: false,
                        timer: 3000
                    });
                    $("#nuevoBook").modal("hide");
                    tblBooks.ajax.reload();
                } else {
                    Swal.fire({
                        position: "top-end",
                        icon: "error",
                        title: res,
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            }
        }
    }

}
function btnEditarBook(id) {
    document.getElementById("title").innerHTML = "Modificar Libro";
    document.getElementById("btnAccion").innerHTML = "Modificar";
    const url = base_url + "Books/editar/" + id;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            const res = JSON.parse(this.responseText);
            document.getElementById("id").value = res.id;
            document.getElementById("name").value = res.codigo;
            document.getElementById("author").value = res.id_Author;
            $("#nuevoBooks").modal("show");
        }
    }
}
function btnEliminarBook(id) {
    Swal.fire({
        title: "Esta seguro de inhabilitar?",
        text: "el libro no se eliminara de forma permanente, solo cambiara el estado a inactivo!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "si",
        cancelButtonText: 'no'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Books/eliminar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Libro deshabilitado con exito.",
                            icon: "success"
                        });
                        tblBooks.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });
}
function btnReingresarBook(id) {
    Swal.fire({
        title: "Esta seguro de reingresar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "si",
        cancelButtonText: 'no'
    }).then((result) => {
        if (result.isConfirmed) {
            const url = base_url + "Books/reingresar/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    const res = JSON.parse(this.responseText);
                    if (res == "ok") {
                        Swal.fire({
                            title: "Mensaje!",
                            text: "Libro reingresado con exito.",
                            icon: "success"
                        });
                        tblBooks.ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Mensaje!",
                            res,
                            icon: "error"
                        });
                    }
                }
            }
        }
    });

}


function alertas(mensaje, icono) {
    Swal.fire({
        position: 'top-end',
        icon: icono,
        title: mensaje,
        showConfirmButton: false,
        timer: 3000
    });

}


















