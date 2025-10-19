// Se ejecuta cuando el contenido HTML de la página se ha cargado completamente.
document.addEventListener('DOMContentLoaded', function() {
    // Llama a las funciones para obtener y mostrar los datos del panel.
    fetchDashboardStats();
    fetchStudents();
});

/**
 * Realiza una solicitud a la API para obtener las estadísticas del panel
 * y las muestra en las tarjetas de resumen.
 */
function fetchDashboardStats() {
    fetch('api/get_dashboard_stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('total-students').textContent = data.stats.total_students;
                document.getElementById('total-teachers').textContent = data.stats.total_teachers;
                document.getElementById('pending-payments').textContent = data.stats.pending_payments;
                document.getElementById('total-courses').textContent = data.stats.total_courses;
            } else {
                console.error('Error al cargar las estadísticas:', data.message);
            }
        })
        .catch(error => {
            console.error('Error de red al cargar las estadísticas:', error);
        });
}


/**
 * Realiza una solicitud a la API para obtener la lista de estudiantes
 * y la muestra en la tabla correspondiente.
 */
function fetchStudents() {
    // Realiza la petición al endpoint que devuelve los datos de los estudiantes.
    fetch('api/get_students.php')
        .then(response => {
            // Convierte la respuesta del servidor a formato JSON.
            if (!response.ok) {
                throw new Error('La respuesta de la red no fue exitosa');
            }
            return response.json();
        })
        .then(data => {
            // Selecciona el cuerpo de la tabla donde se insertarán los datos.
            const tableBody = document.getElementById('students-table-body');
            tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla (ej: "Cargando...").

            // Verifica si la solicitud fue exitosa y si hay estudiantes para mostrar.
            if (data.success && data.students.length > 0) {
                // Itera sobre cada estudiante recibido y crea una fila en la tabla.
                data.students.forEach(student => {
                    // Define el estilo del estado de pago según su valor.
                    const paymentStatusClass = student.payment_status === 'pagado' 
                        ? 'bg-green-100 text-green-800' 
                        : 'bg-red-100 text-red-800';
                    
                    // Crea el HTML para la fila del estudiante.
                    const row = `
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${student.full_name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${student.email}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${student.career_name || 'No asignada'}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${paymentStatusClass}">
                                    ${student.payment_status}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-blue-600 hover:text-blue-900 transition-colors">Ver Detalles</a>
                            </td>
                        </tr>
                    `;
                    // Añade la fila creada al cuerpo de la tabla.
                    tableBody.innerHTML += row;
                });
            } else {
                // Si no hay estudiantes, muestra un mensaje en la tabla.
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center p-4 text-gray-500">No se encontraron estudiantes.</td></tr>';
            }
        })
        .catch(error => {
            // Si ocurre un error durante la solicitud, lo muestra en la consola y en la tabla.
            console.error('Error al cargar los estudiantes:', error);
            const tableBody = document.getElementById('students-table-body');
            tableBody.innerHTML = '<tr><td colspan="5" class="text-center p-4 text-red-500">Error al cargar los datos. Por favor, intente más tarde.</td></tr>';
        });
}

