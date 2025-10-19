<!-- views/student_view.php -->
<div id="student-dashboard" class="space-y-8">

    <!-- Sección de Resumen del Estudiante -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Mi Perfil Académico</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tarjeta de Carrera -->
            <div class="bg-indigo-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-indigo-200 p-3 rounded-full">
                    <i class="fas fa-graduation-cap text-2xl text-indigo-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-indigo-600">Mi Carrera</p>
                    <h3 class="text-2xl font-bold text-gray-800" id="student-career">Cargando...</h3>
                </div>
            </div>
            <!-- Tarjeta de Estado de Pago -->
            <div class="bg-orange-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-orange-200 p-3 rounded-full">
                    <i class="fas fa-dollar-sign text-2xl text-orange-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-orange-600">Estado de Pago</p>
                    <h3 class="text-2xl font-bold text-gray-800" id="payment-status-text">Cargando...</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Materias Inscritas -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Mis Materias Inscritas</h2>
        <ul id="subjects-list" class="space-y-3">
            <!-- Las materias se cargarán aquí vía JavaScript -->
            <li class="text-center p-4 text-gray-500">Cargando materias...</li>
        </ul>
    </div>
</div>