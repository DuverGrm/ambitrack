let datos = [];
let editando = -1;

// Mostrar datos en la tabla (dinámica, si existe)
function mostrarDatos() {
    const tabla = document.getElementById("listaDatos");
    if (!tabla) return;
    tabla.innerHTML = "";
    datos.forEach((datos, index) => {
        tabla.innerHTML += `
        <tr>
            <td>${index + 1}</td>
            <td>${datos.name}</td>
            <td>${datos.email}</td>
            <td>${datos.subject}</td>
            <td>${datos.message}</td>
            <td class="acciones">
                <button type="button" class="btn btn-warning btn-sm" onclick="editarDatos(${index})">Editar</button>
                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarDatos(${index})">Eliminar</button>
            </td>
        </tr>
        `;
    });
}

// Agregar o actualizar datos desde el formulario de contact.html
function agregarDatos() {
    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const subject = document.getElementById("subject");
    const message = document.getElementById("message");

    const valorName = name.value.trim();
    const valorEmail = email.value.trim();
    const valorSubject = subject.value.trim();
    const valorMessage = message.value.trim();

    if (valorName === "" || valorEmail === "" || valorSubject === "" || valorMessage === "") {
        alert("Complete todos los espacios");
        return;
    }

    const datos1 = {
        name: valorName,
        email: valorEmail,
        subject: valorSubject,
        message: valorMessage
    };

    if (editando === -1) {
        datos.push(datos1); // Crear
    } else {
        datos[editando] = datos1; // Actualizar
        editando = -1;
    }

    limpiarDatos();
    mostrarDatos();
}

// Editar los datos desde la tabla
function editarDatos(index) {
    const datos1 = datos[index];
    document.getElementById("name").value = datos1.name;
    document.getElementById("email").value = datos1.email;
    document.getElementById("subject").value = datos1.subject;
    document.getElementById("message").value = datos1.message;
    editando = index;
}

// Eliminar los datos desde la tabla
function eliminarDatos(index) {
    if (confirm("¿Estas seguro de eliminar este dato?")) {
        datos.splice(index, 1);//Eliminar 
        mostrarDatos();
    }
}


// Limpiar los datos del formulario
function limpiarDatos() {
    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    document.getElementById("subject").value = "";
    document.getElementById("message").value = "";
    document.getElementById
}

let map = null;
let marker = null;
const defaultCoords = [2.44492576, -76.6147276]; // Coordenadas por defecto (ej. Popayán, Colombia)

        name= valorName,
        email= valorEmail,
        subject= valorSubject,
        message= valorMessage
    if (map) {
        map.remove();
    }
    
    // Inicializa el mapa en el contenedor 'map-container' con las coordenadas dadas
    map = L.map('map-container').setView([lat, lng], 16); // 16 es el nivel de zoom
    
    // Agrega los tiles de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Agrega el marcador
    marker = L.marker([lat, lng]).addTo(map)
        .bindPopup("¡Tu ubicación de reporte!")
        .openPopup();
    document.getElementById("name").value = datos1.name;
    document.getElementById("email").value = datos1.email;
    document.getElementById("subject").value = datos1.subject;
    document.getElementById("message").value = datos1.message;
function onLocationSuccess(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;
    
    // Actualiza los campos ocultos del formulario con la ubicación
    document.getElementById("name").value = "";
    document.getElementById("email").value = "";
    document.getElementById("subject").value = "";
    document.getElementById("message").value = "";
    // Inicializa/Actualiza el mapa con la ubicación del usuario
    initMap(lat, lng);

    // Actualiza el texto del botón
    const locateBtn = document.getElementById('locate-btn');
    locateBtn.innerHTML = '<i class="fa fa-check me-2"></i> Ubicación Obtenida';
    locateBtn.classList.remove('btn-info');
    locateBtn.classList.add('btn-success');
}

// 3. FUNCIÓN DE ERROR DE GEOLOCALIZACIÓN
function onLocationError(error) {
    let errorMessage;
    switch(error.code) {
        case error.PERMISSION_DENIED:
            errorMessage = "Permiso denegado: Por favor, activa la ubicación de tu navegador.";
            break;
        case error.POSITION_UNAVAILABLE:
            errorMessage = "Información de ubicación no disponible.";
            break;
        case error.TIMEOUT:
            errorMessage = "Tiempo de espera agotado para obtener la ubicación.";
            break;
        default:
            errorMessage = "Error desconocido al obtener la ubicación.";
            break;
    }
    
    alert('Error de Geolocalización: ' + errorMessage);
    
    // Inicializa con las coordenadas por defecto en caso de error
    initMap(defaultCoords[0], defaultCoords[1]);
}

// 4. FUNCIÓN QUE SE EJECUTA AL PRESIONAR EL BOTÓN
function getLocationForReport() {
    const locateBtn = document.getElementById('locate-btn');
    locateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Buscando...';
    
    if (navigator.geolocation) {
        // Llama a la API de geolocalización del navegador
        navigator.geolocation.getCurrentPosition(onLocationSuccess, onLocationError, {
            enableHighAccuracy: true,
            timeout: 5000, // 5 segundos de espera
            maximumAge: 0
        });
    } else {
        alert("Tu navegador no soporta la geolocalización.");
        // Muestra el mapa por defecto si no hay soporte
        initMap(defaultCoords[0], defaultCoords[1]);
    }
}


// 5. ASIGNAR EVENTO AL BOTÓN y CARGAR EL MAPA POR DEFECTO
document.addEventListener('DOMContentLoaded', () => {
    // 5a. Asigna la función al botón que tiene el ID 'locate-btn'
    const locateBtn = document.getElementById('locate-btn');
    if (locateBtn) {
        locateBtn.addEventListener('click', getLocationForReport);
    }
    
    // 5b. Carga el mapa por defecto al cargar la página
    initMap(defaultCoords[0], defaultCoords[1]);
});

// Nota: La función agregarDatos() debe ser implementada por ti para manejar el envío del formulario. 
// Asegúrate de que incluya los valores de 'report-lat' y 'report-lng'.