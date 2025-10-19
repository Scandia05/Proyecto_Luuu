// Se ejecuta cuando el contenido de la página se ha cargado.
document.addEventListener('DOMContentLoaded', function() {
    fetchStudentData();
});

/**
 * Busca los datos del estudiante (perfil y materias) y los muestra en el panel.
 */
function fetchStudentData() {
    fetch('api/get_student_data.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Actualizar la información del perfil
                updateProfileInfo(data.info);
                // Actualizar la lista de materias
                updateSubjectsList(data.subjects);
            } else {
                console.error('Error al obtener los datos del estudiante:', data.message);
            }
        })
        .catch(error => console.error('Error de red:', error));
}

/**
 * Actualiza las tarjetas de perfil con la información del estudiante.
 * @param {object} info - Objeto con los datos del perfil (career_name, payment_status).
 */
function updateProfileInfo(info) {
    document.getElementById('student-career').textContent = info.career_name || 'No asignada';
    
    const paymentStatusEl = document.getElementById('payment-status-text');
    paymentStatusEl.textContent = info.payment_status.charAt(0).toUpperCase() + info.payment_status.slice(1);

    // Cambiar color del texto según el estado
    if (info.payment_status === 'pagado') {
        paymentStatusEl.classList.add('text-green-700');
    } else {
        paymentStatusEl.classList.add('text-red-700');
    }
}

/**
 * Muestra la lista de materias inscritas.
 * @param {array} subjects - Un arreglo de objetos, donde cada objeto es una materia.
 */
function updateSubjectsList(subjects) {
    const list = document.getElementById('subjects-list');
    list.innerHTML = ''; // Limpiar el mensaje "Cargando..."

    if (subjects.length > 0) {
        subjects.forEach(subject => {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between bg-gray-50 p-4 rounded-md border border-gray-200';
            li.innerHTML = `
                <span class="text-gray-700 font-medium">${subject.subject_name}</span>
                <span class="text-blue-600 hover:underline cursor-pointer">Ver detalles</span>
            `;
            list.appendChild(li);
        });
    } else {
        list.innerHTML = '<li class="text-center p-4 text-gray-500">No tienes materias inscritas.</li>';
    }
}
