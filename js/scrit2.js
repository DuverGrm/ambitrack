//Reportes
let datos = [];
let editando = -1;

//Mostrar Tabla
function mostrarDatos() {
  const tabla = document.getElementById("listaDatos");
  tabla.innerHTML = "";
  datos.forEach((datos, index) => {
    tabla.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${datos.nombre}</td>
        <td>${datos.email}</td>
        <td>${datos.asunto}</td>
        <td>${datos.mensaje}</td>
        <td>${datos.imagen}</td>
        <td>
          <button onclick="editarDatos(${index})">Editar</button>
          <button onclick="eliminarDatos(${index})">Eliminar</button>
            </td>
            </tr>
        `;

    });
}

//Agrgar los datos
function agregarDatos() {
    const nombre = document.getElementById("nombre");
    const email = document.getElementById("email");
    const asunto = document.getElementById("asunto");
    const mensaje = document.getElementById("mensaje");
    const imagen = document.getElementById("imagen");

    const valornombre = nombre.value.trim();
    const valoremail = email.value.trim();
    const valorasunto = asunto.value.trim();
    const valormensaje = mensaje.value.trim();
    const valorimagen = imagen.value.trim();

    if (valornombre === "" || valoremail === "" || valorasunto === "" || valormensaje === "" || valorimagen === "") {
        return alert("Complete todos los espacios");
    }

    const datos1 = {
        nombre: valornombre,
        email: valoremail,
        asunto: valorasunto,
        mensaje: valormensaje,
        imagen : valorimagen
    };

    if (editando === -1) {
        datos.push(datos1); //Crear
    } else {
        datos[editando] = datos1; //Actualizar
        editando = -1;
    }

    limpiarDatos();
    mostrarDatos();
}

// Editar
function editarDatos(index) {
    const datos1 = datos[index];
    document.getElementById("nombre").value = datos1.nombre;
    document.getElementById("email").value = datos1.email;
    document.getElementById("asunto").value = datos1.asunto;
    document.getElementById("mensaje").value = datos1.mensaje;
    document.getElementById("imagen").value = datos1.imagen;
    editando = index;
}

// Eliminar los datos
function eliminarDatos(index) {
    if (confirm("¿Estas seguro de eliminar este dato?")) {
        datos.splice(index, 1);//Eliminar 
        mostrarDatos();
    }
}

//Limpiar
function limpiarDatos() {
    document.getElementById("nombre").value = "";
    document.getElementById("email").value = "";
    document.getElementById("asunto").value = "";
    document.getElementById("mensaje").value = "";
    document.getElementById("imagen").value = "";
}