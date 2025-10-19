<div id="admin-dashboard" class="space-y-8">

    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Resumen General</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <div id="card-total-students" class="summary-card bg-blue-50 p-6 rounded-lg shadow-md flex items-center space-x-4 cursor-pointer hover:shadow-xl hover:bg-blue-100 transition-all">
                <div class="bg-blue-200 p-3 rounded-full pointer-events-none">
                    <i class="fas fa-user-graduate text-2xl text-blue-700"></i>
                </div>
                <div class="pointer-events-none">
                    <p class="text-sm font-medium text-blue-600">Total Estudiantes</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-students">...</h3>
                </div>
            </div>

            <div id="card-total-teachers" class="summary-card bg-green-50 p-6 rounded-lg shadow-md flex items-center space-x-4 cursor-pointer hover:shadow-xl hover:bg-green-100 transition-all">
                <div class="bg-green-200 p-3 rounded-full pointer-events-none">
                    <i class="fas fa-chalkboard-teacher text-2xl text-green-700"></i>
                </div>
                <div class="pointer-events-none">
                    <p class="text-sm font-medium text-green-600">Total Profesores</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-teachers">...</h3>
                </div>
            </div>

            <div id="card-pending-payments" class="summary-card bg-red-50 p-6 rounded-lg shadow-md flex items-center space-x-4 cursor-pointer hover:shadow-xl hover:bg-red-100 transition-all">
                <div class="bg-red-200 p-3 rounded-full pointer-events-none">
                    <i class="fas fa-file-invoice-dollar text-2xl text-red-700"></i>
                </div>
                <div class="pointer-events-none">
                    <p class="text-sm font-medium text-red-600">Pagos Pendientes</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="pending-payments">...</h3>
                </div>
            </div>

            <div id="card-total-courses" class="summary-card bg-yellow-50 p-6 rounded-lg shadow-md flex items-center space-x-4 cursor-pointer hover:shadow-xl hover:bg-yellow-100 transition-all">
                <div class="bg-yellow-200 p-3 rounded-full pointer-events-none">
                    <i class="fas fa-book text-2xl text-yellow-700"></i>
                </div>
                <div class="pointer-events-none">
                    <p class="text-sm font-medium text-yellow-600">Total Cursos</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-courses">...</h3>
                </div>
            </div>
            
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-wrap items-center space-x-2 mb-4 border-b border-gray-200 pb-4">
            <h2 class="text-xl font-bold text-gray-700 mr-4">Acciones</h2>
            <button id="show-academic-management-btn" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm">
                <i class="fas fa-sitemap mr-2"></i>Gestión Académica
            </button>
            <button id="show-all-students-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors text-sm">
                <i class="fas fa-users mr-2"></i>Ver todos los Estudiantes
            </button>
        </div>
        
        <div id="admin-breadcrumbs" class="flex items-center text-sm text-gray-500 mb-4"></div>
        <h2 id="admin-title" class="text-2xl font-bold text-gray-800 mb-6"></h2>
        <div id="admin-content-area" class="bg-gray-50 p-4 rounded-lg shadow-inner min-h-[400px]"></div>
    </div>
</div>

<div id="assignTeacherModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md animate-fade-in-up">
        <h3 class="text-xl font-bold mb-4">Asignar/Cambiar Profesor</h3>
        <p class="text-sm text-gray-600 mb-2">Seleccione un profesor para la asignatura.</p>
        <select id="teacher-select" class="w-full p-2 border rounded mb-4"></select>
        <div class="flex justify-end space-x-2">
            <button id="cancel-assign-teacher" class="bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded">Cancelar</button>
            <button id="save-assign-teacher" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded">Guardar Cambios</button>
        </div>
    </div>
</div>

<div id="addStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg animate-fade-in-up">
        <h3 class="text-xl font-bold mb-4">Añadir Estudiante a la Asignatura</h3>
        <input type="text" id="student-search" placeholder="Buscar estudiante por nombre..." class="w-full p-2 border rounded mb-4">
        <div id="available-students-list" class="max-h-60 overflow-y-auto border rounded p-2 bg-gray-50"></div>
        <div class="flex justify-end space-x-2 mt-4">
            <button id="cancel-add-student" class="bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded">Cerrar</button>
        </div>
    </div>
</div>
<div id="viewSubjectsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg animate-fade-in-up">
        <h3 id="subjects-modal-title" class="text-xl font-bold mb-4">Asignaturas Inscritas</h3>
        <div id="student-subjects-list" class="max-h-60 overflow-y-auto border rounded p-2 bg-gray-50">
            </div>
        <div class="flex justify-end space-x-2 mt-4">
            <button id="close-subjects-modal" class="bg-gray-300 hover:bg-gray-400 text-black py-2 px-4 rounded">Cerrar</button>
        </div>
    </div>
</div>