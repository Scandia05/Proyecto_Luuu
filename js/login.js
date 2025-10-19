// js/login.js
// Maneja el envío del formulario de inicio de sesión.

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const errorMessageDiv = document.getElementById('errorMessage');
            
            // Limpiar mensaje de error previo
            errorMessageDiv.textContent = '';

            fetch('api/auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Si el login es exitoso, redirigir al panel de control.
                    window.location.href = 'dashboard.php';
                } else {
                    // Si hay un error, mostrarlo al usuario.
                    errorMessageDiv.textContent = data.message || 'Error desconocido.';
                }
            })
            .catch(error => {
                errorMessageDiv.textContent = 'Error de conexión con el servidor.';
                console.error('Error:', error);
            });
        });
    }
});