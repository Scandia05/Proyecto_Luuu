document.addEventListener('DOMContentLoaded', function() {
    fetchTeacherData();
});

let teacherData = []; // Almacenar datos globalmente para no recargarlos

/**
 * Busca los datos del profesor (materias y estudiantes) desde la API.
 */
function fetchTeacherData() {
    fetch('api/get_teacher_data.php')
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                teacherData = result.data;
                displaySubjects(teacherData);
            } else {
                console.error('Error al obtener datos del profesor:', result.message);
                document.getElementById('subjects-container').innerHTML = '<p class="text-red-500 text-center">No se pudieron cargar los datos.</p>';
            }
        })
        .catch(error => console.error('Error de red:', error));
}

/**
 * Muestra la lista de materias asignadas al profesor.
 * @param {Array} data - Array con los datos de las materias y sus estudiantes.
 */
function displaySubjects(data) {
    const container = document.getElementById('subjects-container');
    container.innerHTML = ''; // Limpiar

    if (data.length > 0) {
        data.forEach(item => {
            const subjectDiv = document.createElement('div');
            subjectDiv.className = 'p-3 bg-gray-50 border rounded-md cursor-pointer hover:bg-blue-100 hover:border-blue-300 transition-colors';
            subjectDiv.textContent = item.subject_name;
            subjectDiv.dataset.subjectId = item.subject_id; // Guardar el ID para el evento click

            subjectDiv.addEventListener('click', () => {
                // Resaltar materia seleccionada
                document.querySelectorAll('#subjects-container div').forEach(div => div.classList.remove('bg-blue-200', 'border-blue-400'));
                subjectDiv.classList.add('bg-blue-200', 'border-blue-400');
                
                displayStudentsForSubject(item.subject_id);
            });
            container.appendChild(subjectDiv);
        });
    } else {
        container.innerHTML = '<p class="text-center p-4 text-gray-500">No tienes materias asignadas.</p>';
    }
}

/**
 * Muestra la lista de estudiantes para una materia específica.
 * @param {number} subjectId - El ID de la materia seleccionada.
 */
function displayStudentsForSubject(subjectId) {
    const container = document.getElementById('students-container');
    const subjectData = teacherData.find(item => item.subject_id == subjectId);

    if (!subjectData) return;

    if (subjectData.students.length > 0) {
        let tableHTML = `
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Nombre del Estudiante</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Correo Electrónico</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
        `;
        subjectData.students.forEach(student => {
            tableHTML += `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">${student.full_name}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${student.email}</td>
                </tr>
            `;
        });
        tableHTML += '</tbody></table></div>';
        container.innerHTML = tableHTML;
    } else {
        container.innerHTML = `
            <div class="text-center p-10 text-gray-500">
                <i class="fas fa-user-graduate text-4xl mb-3"></i>
                <p>No hay estudiantes inscritos en esta materia.</p>
            </div>
        `;
    }
}
