// Función para cerrar sesión
async function logout() {
  try {
    let res = await fetch("../api/logout.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" }
    });

    let data = await res.json();
    alert(data.msg);

    sessionStorage.removeItem("usuario");
    window.location.href = "index.html";

  } catch (error) {
    console.error("Error al cerrar sesión:", error);
    alert("Ocurrió un error al cerrar sesión.");
  }
}

// Cargar items
async function loadItems(){
    let res = await fetch("../api/items.php");
    let items = await res.json();
    let ul = document.getElementById("items");
    ul.innerHTML = "";
    items.forEach(it=>{
        let li = document.createElement("li");
        li.className = "list-group-item d-flex justify-content-between align-items-center";
        li.innerHTML = `
            <span>${it.name}</span>
            <div>
                <button class="btn btn-sm btn-warning me-1" onclick="editItem(${it.id},'${it.name}')">Editar</button>
                <button class="btn btn-sm btn-danger" onclick="deleteItem(${it.id})">Eliminar</button>
            </div>
        `;
        ul.appendChild(li);
    });
}

// Agregar item
async function addItem(){
    let name = document.getElementById("item-name").value.trim();
    if(!name) return;
    let res = await fetch("../api/items.php", {
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({name})
    });
    let data = await res.json();
    if(data.ok){
        document.getElementById("item-name").value = "";
        loadItems();
    }
}

// Editar item
async function editItem(id, oldName){
    let newName = prompt("Editar item:", oldName);
    if(!newName) return;
    let res = await fetch("../api/items.php", {
        method:"PUT",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`id=${id}&name=${encodeURIComponent(newName)}`
    });
    let data = await res.json();
    if(data.ok) loadItems();
}

// Eliminar item
async function deleteItem(id){
    if(!confirm("Eliminar este item?")) return;
    let res = await fetch("../api/items.php", {
        method:"DELETE",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`id=${id}`
    });
    let data = await res.json();
    if(data.ok) loadItems();
}
