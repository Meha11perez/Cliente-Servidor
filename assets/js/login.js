async function login() {
    // IDs correctos
        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;

    try {
        const res = await fetch("./api/login.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({ username, password })
        });

        const data = await res.json();

        if(data.ok){
            // Redirige a tu panel
            window.location.href = "panel.html";
        } else {
            alert(data.msg);
        }
    } catch (error) {
        console.error('Error en login:', error);
        alert('Error de conexión');
    }
}

// Event listener del formulario
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            login();
        });
    }
});
