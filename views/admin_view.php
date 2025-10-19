<!-- views/admin_view.php -->
<!-- Este es el contenido específico que ve el administrador -->
<div id="admin-dashboard" class="space-y-8">

    <!-- Sección de Resumen con Tarjetas -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Resumen General</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Tarjeta Total Estudiantes -->
            <div class="bg-blue-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-blue-200 p-3 rounded-full">
                    <i class="fas fa-user-graduate text-2xl text-blue-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-blue-600">Total Estudiantes</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-students">...</h3>
                </div>
            </div>
            <!-- Tarjeta Total Profesores -->
            <div class="bg-green-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-green-200 p-3 rounded-full">
                    <i class="fas fa-chalkboard-teacher text-2xl text-green-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-green-600">Total Profesores</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-teachers">...</h3>
                </div>
            </div>
            <!-- Tarjeta Pagos Pendientes -->
            <div class="bg-red-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-red-200 p-3 rounded-full">
                    <i class="fas fa-file-invoice-dollar text-2xl text-red-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-red-600">Pagos Pendientes</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="pending-payments">...</h3>
                </div>
            </div>
            <!-- Tarjeta Total Cursos -->
            <div class="bg-yellow-50 p-6 rounded-lg shadow-md flex items-center space-x-4">
                <div class="bg-yellow-200 p-3 rounded-full">
                    <i class="fas fa-book text-2xl text-yellow-700"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-yellow-600">Total Cursos</p>
                    <h3 class="text-3xl font-bold text-gray-800" id="total-courses">...</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Listado de Estudiantes -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col md:flex-row justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Listado de Estudiantes</h2>
            <div class="flex items-center space-x-4 mt-4 md:mt-0">
                <input type="text" placeholder="Buscar..." class="w-full md:w-auto px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-plus mr-2"></i>Nuevo
                </button>
            </div>
        </div>

        <!-- Tabla de Estudiantes -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre Completo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Carrera</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado de Pago</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody id="students-table-body" class="divide-y divide-gray-200">
                    <tr><td colspan="5" class="text-center p-6 text-gray-500">Cargando estudiantes...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

