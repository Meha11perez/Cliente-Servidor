    document.addEventListener('DOMContentLoaded', () => {
        const regForm = document.getElementById('regForm');
        const loginForm = document.getElementById('loginForm');
        const msgReg = document.getElementById('msg-reg');
        const msgLogin = document.getElementById('msg-login');

        // Registro
        regForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('reg-user').value.trim();
            const password = document.getElementById('reg-pass').value;

            if(!username || !password) {
                msgReg.textContent = "Ingrese usuario y contraseña";
                return;
            }

            msgReg.textContent = "Registrando...";
        // ...existing code...
            try {
    const res = await fetch("api/registro.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username, password })
    });

    const text = await res.text(); // leer solo una vez
    let data;

    try {
        data = JSON.parse(text); // parsear JSON manualmente
    } catch (e) {
        console.error("Respuesta no JSON:", text);
        msgReg.textContent = "Error del servidor";
        return;
    }

    msgReg.textContent = data.msg || "Registro completado";

    if (data.ok) {
        document.getElementById('reg-user').value = "";
        document.getElementById('reg-pass').value = "";
    }
} catch (err) {
    console.error(err);
    msgReg.textContent = "Error de conexión con el servidor";
}

    // ...existing code...
        });

        // Login
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('login-user').value.trim();
            const password = document.getElementById('login-pass').value;

            if(!username || !password){
                msgLogin.textContent = "Ingrese usuario y contraseña";
                return;
            }

            msgLogin.textContent = "Verificando...";
            // ...existing code...
            try {
                const res = await fetch("api/login.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ username, password })
                });

                let data;
                try {
                    data = await res.json();
                } catch {
                    const text = await res.text();
                    console.error("Respuesta no JSON:", text);
                    msgLogin.textContent = "Error del servidor";
                    return;
                }

                if(data.ok){
                    window.location.href = "cliente/panel.php";
                } else {
                    msgLogin.textContent = data.msg || "Usuario o contraseña incorrectos";
                }

            } catch(err){
                console.error(err);
                msgLogin.textContent = "Error de conexión con el servidor";
            }
    // ...existing code...
        });
    });
