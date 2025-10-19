document.addEventListener('DOMContentLoaded', function() {
    // --- REFERENCIAS A ELEMENTOS PRINCIPALES ---
    const breadcrumbsEl = document.getElementById('admin-breadcrumbs');
    const titleEl = document.getElementById('admin-title');
    const contentAreaEl = document.getElementById('admin-content-area');
    const assignTeacherModal = document.getElementById('assignTeacherModal');
    const addStudentModal = document.getElementById('addStudentModal');

    if (!breadcrumbsEl || !titleEl || !contentAreaEl || !assignTeacherModal || !addStudentModal) {
        console.error('Error crítico: No se encontraron los elementos necesarios del panel de administrador o los modales.');
        return;
    }

    // --- ESTADO DE LA APLICACIÓN ---
    const state = {
        breadcrumbs: [],
        currentSubjectId: null,
        currentSubjectName: null
    };

    // --- FUNCIONES DE RENDERIZADO Y UTILIDADES ---
    function showLoading() {
        contentAreaEl.innerHTML = `<div class="flex justify-center items-center h-full"><p class="text-gray-500">Cargando...</p></div>`;
    }

    function showError(message) {
        contentAreaEl.innerHTML = `<div class="text-center p-10 text-red-500"><i class="fas fa-exclamation-triangle text-4xl mb-3"></i><p>${message}</p></div>`;
    }

    function renderBreadcrumbs() {
        if (state.breadcrumbs.length === 0) {
            breadcrumbsEl.innerHTML = '';
            return;
        }
        let html = '<a href="#" class="hover:underline academic-home-link">Gestión Académica</a>';
        state.breadcrumbs.forEach((crumb, index) => {
            html += `<span class="mx-2">/</span>`;
            if (index === state.breadcrumbs.length - 1) {
                html += `<span class="font-semibold text-gray-700">${crumb.name}</span>`;
            } else {
                html += `<a href="#" class="hover:underline breadcrumb-link" data-level="${index}">${crumb.name}</a>`;
            }
        });
        breadcrumbsEl.innerHTML = html;
    }
    
    async function apiRequest(url, method = 'GET', body = null) {
        try {
            const options = { method, headers: {} };
            if (method === 'POST' || method === 'PUT') {
                options.headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }
            const response = await fetch(url, options);
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Ocurrió un error en la petición.');
            }
            return result;
        } catch (error) {
            console.error('Error en la API:', error.message);
            alert(`Error: ${error.message}`);
            return null;
        }
    }
    
    // --- LÓGICA DE CARGA DE VISTAS ---
    async function loadDashboardStats() {
        const result = await apiRequest('api/get_dashboard_stats.php');
        if (result && result.stats) {
            document.getElementById('total-students').textContent = result.stats.total_students;
            document.getElementById('total-teachers').textContent = result.stats.total_teachers;
            document.getElementById('pending-payments').textContent = result.stats.pending_payments;
            document.getElementById('total-courses').textContent = result.stats.total_courses;
        } else {
            ['total-students', 'total-teachers', 'pending-payments', 'total-courses'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.textContent = 'Error';
            });
        }
    }

    async function loadCareers() {
        state.breadcrumbs = [];
        renderBreadcrumbs();
        titleEl.textContent = 'Seleccione una Carrera';
        showLoading();
        const result = await apiRequest('api/get_academic_data.php?action=get_careers');
        if (!result || !result.data) return showError('No se pudieron cargar las carreras.');

        let html = '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">';
        if (result.data.length > 0) {
            result.data.forEach(career => {
                html += `<div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow cursor-pointer career-item" data-id="${career.id}" data-name="${career.name}"><div class="flex items-center"><i class="fas fa-graduation-cap text-blue-500 text-2xl mr-4"></i><h3 class="font-bold text-gray-800">${career.name}</h3></div></div>`;
            });
        } else {
            html = '<p class="text-center text-gray-500">No se encontraron carreras registradas.</p>';
        }
        html += '</div>';
        contentAreaEl.innerHTML = html;
    }

    async function loadSubjects(careerId, careerName) {
        state.breadcrumbs = [{ name: careerName, level: 0, id: careerId }];
        renderBreadcrumbs();
        titleEl.textContent = 'Asignaturas de la Carrera';
        showLoading();
        const result = await apiRequest(`api/get_academic_data.php?action=get_subjects&career_id=${careerId}`);
        if (!result || !result.data) return showError('No se pudieron cargar las asignaturas.');
        
        if (result.data.length === 0) {
            contentAreaEl.innerHTML = '<p class="text-center text-gray-500">No hay asignaturas para esta carrera.</p>';
            return;
        }

        const semesters = result.data.reduce((acc, subject) => {
            const semester = subject.semester || 'Sin semestre';
            if (!acc[semester]) acc[semester] = [];
            acc[semester].push(subject);
            return acc;
        }, {});

        let html = '<div class="space-y-4">';
        Object.keys(semesters).sort((a, b) => a - b).forEach(semester => {
            html += `<div><h3 class="text-lg font-bold text-gray-700 mb-2 border-b pb-1">Semestre ${semester}</h3><ul class="space-y-2">`;
            semesters[semester].forEach(subject => {
                html += `<li class="bg-white p-3 rounded-md shadow-sm hover:bg-gray-50 transition-colors cursor-pointer subject-item" data-id="${subject.id}" data-name="${subject.name}"><i class="fas fa-book text-green-500 mr-3"></i><span>${subject.name}</span></li>`;
            });
            html += '</ul></div>';
        });
        html += '</div>';
        contentAreaEl.innerHTML = html;
    }
    
    async function loadSubjectDetails(subjectId, subjectName) {
        state.currentSubjectId = subjectId;
        state.currentSubjectName = subjectName;
        const careerCrumb = state.breadcrumbs[0];
        state.breadcrumbs = [careerCrumb, { name: subjectName, level: 1, id: subjectId }];
        renderBreadcrumbs();
        titleEl.textContent = `Detalles de: ${subjectName}`;
        showLoading();

        const result = await apiRequest(`api/get_academic_data.php?action=get_subject_details&subject_id=${subjectId}`);
        if (!result || !result.data) return showError('No se pudieron cargar los detalles de la asignatura.');

        let studentsHtml = '<p class="text-gray-500">No hay estudiantes inscritos.</p>';
        if (result.data.students.length > 0) {
            studentsHtml = '<ul class="divide-y divide-gray-200">';
            result.data.students.forEach(student => {
                studentsHtml += `<li class="py-2 flex justify-between items-center">${student.full_name} 
                    <button class="remove-student-btn text-red-500 hover:text-red-700 text-xs font-semibold" data-student-id="${student.id}" data-student-name="${student.full_name}">Quitar</button>
                </li>`;
            });
            studentsHtml += '</ul>';
        }

        contentAreaEl.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1 bg-white p-4 rounded-lg shadow">
                    <h3 class="font-bold text-lg mb-2 text-gray-700">Profesor Asignado</h3>
                    <p class="text-blue-600 font-semibold mb-3"><i class="fas fa-user-tie mr-2"></i>${result.data.teacher}</p>
                    <button class="assign-teacher-btn w-full bg-gray-200 hover:bg-gray-300 text-sm py-2 px-3 rounded">Asignar / Cambiar</button>
                </div>
                <div class="md:col-span-2 bg-white p-4 rounded-lg shadow">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="font-bold text-lg text-gray-700">Alumnos Inscritos (${result.data.students.length})</h3>
                        <button class="add-student-btn bg-green-500 hover:bg-green-600 text-white text-sm py-2 px-3 rounded">Añadir Estudiante</button>
                    </div>
                    <div class="max-h-60 overflow-y-auto pr-2">${studentsHtml}</div>
                </div>
            </div>`;
    }
    
async function loadAllStudents(showActions = false) {
        state.breadcrumbs = [];
        breadcrumbsEl.innerHTML = '';
        titleEl.textContent = 'Listado General de Estudiantes';
        showLoading();
        const result = await apiRequest('api/get_students.php');
        if (!result || !result.students) return showError('No se pudieron cargar los estudiantes.');
        
        // The table header changes based on the parameter
        let html = '<div class="overflow-x-auto"><table class="min-w-full bg-white"><thead><tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">';
        html += '<th class="py-3 px-6 text-left">Nombre Completo</th>';
        html += '<th class="py-3 px-6 text-left">Email</th>';
        html += '<th class="py-3 px-6 text-left">Carrera</th>';
        html += `<th class="py-3 px-6 text-center">${showActions ? 'Acciones' : 'Estado de Pago'}</th>`;
        html += '</tr></thead><tbody class="text-gray-600 text-sm font-light">';

        if (result.students.length > 0) {
            result.students.forEach(student => {
                html += `<tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">${student.full_name}</td>
                            <td class="py-3 px-6 text-left">${student.email}</td>
                            <td class="py-3 px-6 text-left">${student.career_name || 'No asignada'}</td>
                            <td class="py-3 px-6 text-center">`;
                
                // The content of the last cell is now conditional
                if (showActions) {
                    html += `<button class="view-subjects-btn bg-indigo-500 hover:bg-indigo-600 text-white text-xs py-1 px-3 rounded" data-student-id="${student.id}" data-student-name="${student.full_name}">Ver Asignaturas</button>`;
                } else {
                    const statusColor = student.payment_status === 'pagado' ? 'bg-green-200 text-green-700' : 'bg-red-200 text-red-700';
                    html += `<span class="py-1 px-3 rounded-full text-xs ${statusColor}">${student.payment_status}</span>`;
                }
                
                html += `</td></tr>`;
            });
        } else {
            html += '<tr><td colspan="4" class="text-center py-4 text-gray-500">No se encontraron estudiantes.</td></tr>';
        }
        html += '</tbody></table></div>';
        contentAreaEl.innerHTML = html;
    }

    // ===== INICIO DE FUNCIONES NUEVAS =====
    async function loadAllTeachers() {
        state.breadcrumbs = [];
        breadcrumbsEl.innerHTML = '';
        titleEl.textContent = 'Listado General de Profesores';
        showLoading();
        const result = await apiRequest('api/get_academic_data.php?action=get_all_teachers_with_subjects');
        if (!result || !result.data) return showError('No se pudieron cargar los profesores.');

        let html = '<div class="overflow-x-auto"><table class="min-w-full bg-white"><thead><tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal"><th class="py-3 px-6 text-left">Nombre Completo</th><th class="py-3 px-6 text-left">Email</th><th class="py-3 px-6 text-left">Asignaturas Asignadas</th></tr></thead><tbody class="text-gray-600 text-sm font-light">';
        if (result.data.length > 0) {
            result.data.forEach(teacher => {
                html += `<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="py-3 px-6 text-left whitespace-nowrap">${teacher.full_name}</td><td class="py-3 px-6 text-left">${teacher.email}</td><td class="py-3 px-6 text-left">${teacher.subjects || 'Ninguna asignada'}</td></tr>`;
            });
        } else {
            html += '<tr><td colspan="3" class="text-center py-4">No se encontraron profesores.</td></tr>';
        }
        html += '</tbody></table></div>';
        contentAreaEl.innerHTML = html;
    }

    async function loadPendingPayments() {
        state.breadcrumbs = [];
        breadcrumbsEl.innerHTML = '';
        titleEl.textContent = 'Estudiantes con Pagos Pendientes';
        showLoading();
        const result = await apiRequest('api/get_academic_data.php?action=get_pending_payment_students');
        if (!result || !result.data) return showError('No se pudieron cargar los datos de pagos.');

        let html = '<div class="overflow-x-auto"><table class="min-w-full bg-white"><thead><tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal"><th class="py-3 px-6 text-left">Nombre Completo</th><th class="py-3 px-6 text-left">Email</th><th class="py-3 px-6 text-left">Carrera</th></tr></thead><tbody class="text-gray-600 text-sm font-light">';
        if (result.data.length > 0) {
            result.data.forEach(student => {
                html += `<tr class="border-b border-gray-200 hover:bg-gray-100"><td class="py-3 px-6 text-left whitespace-nowrap">${student.full_name}</td><td class="py-3 px-6 text-left">${student.email}</td><td class="py-3 px-6 text-left">${student.career_name || 'No asignada'}</td></tr>`;
            });
        } else {
            html += '<tr><td colspan="3" class="text-center py-4">No hay estudiantes con pagos pendientes.</td></tr>';
        }
        html += '</tbody></table></div>';
        contentAreaEl.innerHTML = html;
    }

    async function loadAllSubjects() {
        state.breadcrumbs = [];
        breadcrumbsEl.innerHTML = '';
        titleEl.textContent = 'Listado General de Cursos';
        showLoading();
        const result = await apiRequest('api/get_academic_data.php?action=get_all_subjects_by_career');
        if (!result || !result.data) return showError('No se pudieron cargar los cursos.');

        let html = '<div class="space-y-6">';
        if (result.data.length > 0) {
            const groupedByCareer = result.data.reduce((acc, subject) => {
                const career = subject.career_name;
                if (!acc[career]) acc[career] = [];
                acc[career].push(subject);
                return acc;
            }, {});

            for (const career in groupedByCareer) {
                html += `<div class="bg-white p-4 rounded-lg shadow-sm"><h3 class="text-xl font-bold text-gray-800 mb-3 border-b-2 pb-2">${career}</h3><ul class="divide-y divide-gray-100">`;
                groupedByCareer[career].forEach(subject => {
                    html += `<li class="p-2 text-gray-700 flex justify-between items-center"><span><i class="fas fa-book-open text-gray-400 mr-3"></i>${subject.subject_name}</span><span class="text-sm text-gray-500">Semestre ${subject.semester}</span></li>`;
                });
                html += `</ul></div>`;
            }
        } else {
            html = '<p class="text-center text-gray-500">No se encontraron cursos registrados.</p>';
        }
        html += '</div>';
        contentAreaEl.innerHTML = html;
    }

    async function openStudentSubjectsModal(studentId, studentName) {
        const modalTitle = document.getElementById('subjects-modal-title');
        const subjectList = document.getElementById('student-subjects-list');
        
        modalTitle.textContent = `Asignaturas de: ${studentName}`;
        subjectList.innerHTML = '<p>Cargando asignaturas...</p>';
        viewSubjectsModal.style.display = 'flex';

        const result = await apiRequest(`api/get_academic_data.php?action=get_student_subjects&student_id=${studentId}`);
        if (!result || !result.data || result.data.length === 0) {
            subjectList.innerHTML = '<p class="text-center text-gray-500">Este estudiante no tiene asignaturas inscritas.</p>';
            return;
        }

        let html = '<ul class="divide-y divide-gray-100">';
        result.data.forEach(subject => {
            html += `<li class="py-2 flex justify-between items-center">
                        <span>${subject.subject_name}</span>
                        <span class="text-sm text-gray-500">Semestre ${subject.semester}</span>
                    </li>`;
        });
        html += '</ul>';
        subjectList.innerHTML = html;
    }
    // ===== FIN DE FUNCIONES NUEVAS =====

    async function openAssignTeacherModal() {
    const result = await apiRequest('api/get_academic_data.php?action=get_all_teachers');
    if (!result || !result.data) return;
    
    const teacherSelect = document.getElementById('teacher-select');
    teacherSelect.innerHTML = '<option value="">Seleccione un profesor...</option>';
    result.data.forEach(teacher => {
        teacherSelect.innerHTML += `<option value="${teacher.id}">${teacher.full_name}</option>`;
    });
    assignTeacherModal.style.display = 'flex';
}
  async function openAddStudentModal() {
    const studentList = document.getElementById('available-students-list');
    studentList.innerHTML = '<p>Cargando estudiantes...</p>';
    addStudentModal.style.display = 'flex';
    document.getElementById('student-search').value = ''; // Limpiar búsqueda

    const result = await apiRequest(`api/get_academic_data.php?action=get_available_students&subject_id=${state.currentSubjectId}`);
    if (!result || !result.data || result.data.length === 0) {
        studentList.innerHTML = '<p class="text-center text-gray-500">No hay estudiantes disponibles para añadir.</p>';
        return;
    }

    let html = '<ul class="divide-y divide-gray-100">';
    result.data.forEach(student => {
        html += `<li class="py-2 flex justify-between items-center student-item">
            <span>${student.full_name}</span>
            <button class="add-this-student-btn bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 px-2 rounded" data-student-id="${student.id}">Añadir</button>
        </li>`;
    });
    html += '</ul>';
    studentList.innerHTML = html;
}
   
    function closeModal() {
        assignTeacherModal.style.display = 'none';
        addStudentModal.style.display = 'none';
        viewSubjectsModal.style.display = 'none'; // Se añade el nuevo modal
    }

    // --- MANEJO DE EVENTOS ---
document.body.addEventListener('click', async function(e) {
    const target = e.target;
    
    // Clic en las tarjetas de resumen
    const summaryCard = target.closest('.summary-card');
    if (summaryCard) {
        e.preventDefault();
        const cardId = summaryCard.id;
        if (cardId === 'card-total-students') {
            // --- MODIFICATION START ---
            loadAllStudents(true); // showActions = true
            // --- MODIFICATION END ---
        } else if (cardId === 'card-total-teachers') {
            loadAllTeachers();
        } else if (cardId === 'card-pending-payments') {
            loadPendingPayments();
        } else if (cardId === 'card-total-courses') {
            loadAllSubjects();
        }
        return;
    }

    // Navegación principal y gestión académica
    if (target.closest('#show-academic-management-btn') || target.closest('.academic-home-link')) {
        e.preventDefault();
        loadCareers();
    } else if (target.closest('#show-all-students-btn')) {
        e.preventDefault();
        // --- MODIFICATION START ---
        loadAllStudents(false); // showActions = false
        // --- MODIFICATION END ---
    } else if (target.closest('.breadcrumb-link')) {
        e.preventDefault();
        const level = parseInt(target.closest('.breadcrumb-link').dataset.level);
        if (level === 0) loadSubjects(state.breadcrumbs[0].id, state.breadcrumbs[0].name);
    } else if (target.closest('.career-item')) {
        const item = target.closest('.career-item');
        loadSubjects(item.dataset.id, item.dataset.name);
    } else if (target.closest('.subject-item')) {
        const item = target.closest('.subject-item');
        loadSubjectDetails(item.dataset.id, item.dataset.name);
    }
    
    // Clic en el botón "Ver Asignaturas" de la tabla de estudiantes
    else if (target.matches('.view-subjects-btn')) {
        e.preventDefault();
        const studentId = target.dataset.studentId;
        const studentName = target.dataset.studentName;
        openStudentSubjectsModal(studentId, studentName);
    }

    // Interacciones dentro de los detalles de la asignatura
    else if (target.matches('.assign-teacher-btn')) {
        openAssignTeacherModal();
    }
    else if (target.matches('.add-student-btn')) {
        openAddStudentModal();
    }
    else if (target.matches('.remove-student-btn')) {
        const studentId = target.dataset.studentId;
        const studentName = target.dataset.studentName;
        if (confirm(`¿Está seguro de que desea quitar a "${studentName}" de esta asignatura?`)) {
            const result = await apiRequest('api/manage_assignments.php', 'POST', {
                action: 'remove_student_from_subject',
                subject_id: state.currentSubjectId,
                student_id: studentId
            });
            if (result) {
                loadSubjectDetails(state.currentSubjectId, state.currentSubjectName);
            }
        }
    }
    
    // Interacciones dentro de los modales
    else if (target.matches('#cancel-assign-teacher') || target.matches('#cancel-add-student') || target.matches('#close-subjects-modal')) {
        closeModal();
        // Recargar solo si estamos en la vista de detalles de asignatura
        if (state.currentSubjectId) {
            loadSubjectDetails(state.currentSubjectId, state.currentSubjectName);
        }
    }
    else if (target.matches('#save-assign-teacher')) {
        const teacherId = document.getElementById('teacher-select').value;
        if (teacherId) {
            const result = await apiRequest('api/manage_assignments.php', 'POST', {
                action: 'assign_teacher',
                subject_id: state.currentSubjectId,
                teacher_id: teacherId
            });
            if (result) {
                closeModal();
                loadSubjectDetails(state.currentSubjectId, state.currentSubjectName);
            }
        } else {
            alert('Por favor, seleccione un profesor.');
        }
    }
    else if (target.matches('.add-this-student-btn')) {
        const studentId = target.dataset.studentId;
        target.textContent = 'Añadido';
        target.disabled = true;
        target.classList.add('bg-gray-400');
        
        await apiRequest('api/manage_assignments.php', 'POST', {
            action: 'add_student_to_subject',
            subject_id: state.currentSubjectId,
            student_id: studentId
        });
    }
});
    document.getElementById('student-search').addEventListener('input', function(e) {
        const filter = e.target.value.toLowerCase();
        document.querySelectorAll('#available-students-list .student-item').forEach(item => {
            const name = item.querySelector('span').textContent.toLowerCase();
            item.style.display = name.includes(filter) ? 'flex' : 'none';
        });
    });

    // --- CARGA INICIAL ---
    loadDashboardStats();
    loadCareers();
});