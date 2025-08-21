<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit;
}

$currentUser = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel de Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light, panel-usuario">
<div class="container py-4">
<h1 class="mb-4 text-center">Perfil de Usuarios</h1>

<div class="row justify-content-center mb-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Perfil</div>
      <div class="card-body">
        <p>Usuario: <strong id="username"><?php echo htmlspecialchars($currentUser); ?></strong></p>
        <button class="btn btn-danger" onclick="logout()">Cerrar Sesión</button>
      </div>
    </div>
  </div>
</div>

<div class="row justify-content-center mb-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Items</div>
      <div class="card-body">
        <div class="input-group mb-3">
          <input id="item-name" class="form-control" placeholder="Nuevo item">
          <button class="btn btn-primary" onclick="addItem()">Agregar</button>
        </div>
        <ul id="items" class="list-group">
        </ul>
      </div>
    </div>
  </div>
</div>
</div>

<script>
// Logout
function logout(){
    fetch('../api/logout.php', {credentials: "include"})
        .then(() => window.location.href = "../index.html");
}

async function cargarItems(){
    try {
        const res = await fetch("../api/items.php", {method:"GET", credentials:"include"});
        const items = await res.json();
        const lista = document.getElementById("items");
        lista.innerHTML = "";

        if(items.length === 0){
            lista.innerHTML = '<li class="list-group-item text-muted">No tienes items</li>';
            return;
        }

        items.forEach(item => {
            const fecha = new Date(item.created_at.replace(' ', 'T')).toLocaleString();
            const li = document.createElement("li");
            li.className = "list-group-item d-flex justify-content-between align-items-center";

            li.innerHTML = `
                <div>
                    <strong>${item.name}</strong><br>
                    <small class="text-muted">Creado: ${fecha}</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-warning me-1 edit-btn">Editar</button>
                    <button class="btn btn-sm btn-danger delete-btn">Eliminar</button>
                </div>
            `;

            li.querySelector(".edit-btn").addEventListener("click", () => editItem(item.id, item.name));
            li.querySelector(".delete-btn").addEventListener("click", () => deleteItem(item.id));

            lista.appendChild(li);
        });
    } catch(e){
        console.error("Error al cargar items:", e);
    }
}

async function addItem(){
    const input = document.getElementById("item-name");
    const name = input.value.trim();
    if(!name) return alert("Escribe un nombre para el item");

    try {
        const res = await fetch("../api/items.php", {
            method: "POST",
            credentials: "include",
            headers: {"Content-Type":"application/json"},
            body: JSON.stringify({name})
        });

        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch(e){
            console.error("Respuesta no válida del servidor:", text);
            alert("Error al comunicarse con el servidor");
            return;
        }

        if(data.ok){
            input.value = "";

            // Insertar item directamente en la lista
            const fecha = new Date(data.created_at.replace(' ', 'T')).toLocaleString();
            const li = document.createElement("li");
            li.className = "list-group-item d-flex justify-content-between align-items-center";
            li.innerHTML = `
                <div>
                    <strong>${data.name}</strong><br>
                    <small class="text-muted">Creado: ${fecha}</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-warning me-1 edit-btn">Editar</button>
                    <button class="btn btn-sm btn-danger delete-btn">Eliminar</button>
                </div>
            `;
            li.querySelector(".edit-btn").addEventListener("click", () => editItem(data.id, data.name));
            li.querySelector(".delete-btn").addEventListener("click", () => deleteItem(data.id));
            document.getElementById("items").prepend(li);

        } else {
            alert("Error: " + (data.error || "No se pudo crear el item"));
        }

    } catch(e){
        console.error("Error en fetch:", e);
        alert("Error al comunicarse con el servidor");
    }
}

// Editar item
async function editItem(id, oldName){
    const newName = prompt("Editar item:", oldName);
    if(!newName) return;

    try {
        const res = await fetch("../api/items.php", {
            method:"PUT",
            credentials:"include",
            headers:{"Content-Type":"application/json"},
            body: JSON.stringify({id,name:newName})
        });

        const data = await res.json();
        if(data.ok) cargarItems();
        else alert("Error: " + (data.error || "No se pudo editar el item"));
    } catch(e){
        console.error("Error en editItem:", e);
    }
}

// Eliminar item
async function deleteItem(id){
    if(!confirm("Eliminar este item?")) return;

    try {
        const res = await fetch("../api/items.php", {
            method:"DELETE",
            credentials:"include",
            headers:{"Content-Type":"application/json"},
            body: JSON.stringify({id})
        });

        const data = await res.json();
        if(data.ok) cargarItems();
        else alert("Error: " + (data.error || "No se pudo eliminar el item"));
    } catch(e){
        console.error("Error en deleteItem:", e);
    }
}

// Inicializar
cargarItems();
</script>
</body>
</html>
