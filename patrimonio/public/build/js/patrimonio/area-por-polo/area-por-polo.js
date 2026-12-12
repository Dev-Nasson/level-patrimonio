document.addEventListener("DOMContentLoaded", function () {
    const list = new List("areaPorPoloList", {
        valueNames: ["ordem", "id", "area_nome", "polo_nome", "status", "action"],
        page: 10,
        pagination: true,
    });
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    let cache = [];
    let deleteId = null;

    function badge(status) {
        const color = status === "Active" ? "success" : "danger";
        return `<span class="badge bg-${color}">${window.patrimonioStatusLabel(status)}</span>`;
    }

    function fillSelect(id, items, placeholder, selected = "") {
        const select = document.getElementById(id);
        select.innerHTML = `<option value="">${placeholder}</option>`;
        items.forEach((item) => {
            const option = document.createElement("option");
            option.value = item.id;
            option.textContent = item.name;
            option.selected = String(item.id) === String(selected);
            select.appendChild(option);
        });
    }

    async function load() {
        const response = await fetch("/areas-por-polo", {
            headers: { Accept: "application/json" },
        });
        if (!response.ok) throw new Error("Não foi possível carregar os vínculos.");
        const data = await response.json();
        cache = data.vinculos || [];
        fillSelect("area-field", data.areas || [], "Selecione a área");
        fillSelect("polo-field", data.polos || [], "Selecione o polo");
        list.clear();

        cache.forEach((item, index) => {
            const actions = [];
            if (window.PatrimonioAcl?.can("area.edit")) {
                actions.push(`<button type="button" class="btn btn-sm btn-primary edit-item-btn"
                    data-id="${item.id}" data-bs-toggle="modal" data-bs-target="#showModal" title="Editar">
                    <i class="bx bx-edit-alt"></i></button>`);
            }
            if (window.PatrimonioAcl?.can("area.delete")) {
                actions.push(`<button type="button" class="btn btn-sm btn-danger remove-item-btn"
                    data-id="${item.id}" data-bs-toggle="modal" data-bs-target="#deleteRecordModal" title="Eliminar">
                    <i class="bx bx-trash"></i></button>`);
            }
            list.add({
                ordem: String(index + 1),
                id: String(item.id),
                area_nome: item.area?.name || "-",
                polo_nome: item.polo?.name || "-",
                status: badge(item.status),
                action: actions.join(" "),
            });
        });
    }

    document.getElementById("create-btn")?.addEventListener("click", function () {
        const form = document.getElementById("areaPorPoloForm");
        form.reset();
        form.classList.remove("was-validated");
        document.getElementById("id-field").value = "";
        document.getElementById("status-field").value = "Active";
        document.getElementById("save-btn").dataset.mode = "add";
        document.getElementById("save-btn").textContent = "Vincular";
        document.getElementById("exampleModalLabel").textContent = "Vincular área ao polo";
    });

    document.getElementById("save-btn")?.addEventListener("click", async function () {
        const form = document.getElementById("areaPorPoloForm");
        if (!form.checkValidity()) {
            form.classList.add("was-validated");
            return;
        }

        const id = document.getElementById("id-field").value;
        const edit = this.dataset.mode === "edit";
        const response = await fetch(edit ? `/areas-por-polo/${id}` : "/areas-por-polo", {
            method: edit ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token,
                Accept: "application/json",
            },
            body: JSON.stringify({
                area_id: document.getElementById("area-field").value,
                polo_id: document.getElementById("polo-field").value,
                status: document.getElementById("status-field").value,
            }),
        });
        const data = await response.json();
        if (!response.ok) {
            Swal.fire("Erro", data.message || Object.values(data.errors || {}).flat().join(" | "), "error");
            return;
        }
        bootstrap.Modal.getInstance(document.getElementById("showModal"))?.hide();
        await load();
        Swal.fire({ icon: "success", title: "Sucesso!", text: data.message, timer: 1600, showConfirmButton: false });
    });

    document.addEventListener("click", function (event) {
        const editButton = event.target.closest(".edit-item-btn");
        if (editButton) {
            const item = cache.find((value) => String(value.id) === editButton.dataset.id);
            if (!item) return;
            document.getElementById("id-field").value = item.id;
            document.getElementById("area-field").value = item.area_id;
            document.getElementById("polo-field").value = item.polo_id;
            document.getElementById("status-field").value = item.status;
            document.getElementById("save-btn").dataset.mode = "edit";
            document.getElementById("save-btn").textContent = "Atualizar";
            document.getElementById("exampleModalLabel").textContent = "Editar vínculo";
        }

        const removeButton = event.target.closest(".remove-item-btn");
        if (removeButton) deleteId = removeButton.dataset.id;
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteId) return;
        const response = await fetch(`/areas-por-polo/${deleteId}`, {
            method: "DELETE",
            headers: { "X-CSRF-TOKEN": token, Accept: "application/json" },
        });
        const data = await response.json();
        if (!response.ok) {
            Swal.fire("Erro", data.message || "Não foi possível eliminar o vínculo.", "error");
            return;
        }
        bootstrap.Modal.getInstance(document.getElementById("deleteRecordModal"))?.hide();
        deleteId = null;
        await load();
        Swal.fire({ icon: "success", title: "Removido!", text: data.message, timer: 1600, showConfirmButton: false });
    });

    load().catch((error) => Swal.fire("Erro", error.message, "error"));
});
