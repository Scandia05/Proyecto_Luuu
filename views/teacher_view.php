<!-- views/teacher_view.php -->
<div id="teacher-dashboard" class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Columna de Materias Asignadas -->
    <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-3">Mis Materias</h2>
        <div id="subjects-container" class="space-y-3">
            <!-- Las materias se cargarán aquí vía JavaScript -->
            <p class="text-center p-4 text-gray-500">Cargando materias...</p>
        </div>
    </div>

    <!-- Columna de Lista de Estudiantes -->
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-3">Estudiantes Inscritos</h2>
        <div id="students-container">
            <!-- El contenido se actualizará al seleccionar una materia -->
            <div class="text-center p-10 text-gray-500">
                <i class="fas fa-hand-pointer text-4xl mb-3"></i>
                <p>Selecciona una materia para ver los estudiantes.</p>
            </div>
        </div>
    </div>
</div>

