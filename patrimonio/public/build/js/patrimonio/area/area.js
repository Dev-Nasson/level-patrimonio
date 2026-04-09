document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;
    const options = { valueNames: ["id", "area_nome", "polo_nome", "status", "action", "ordem-col"], page: perPage, pagination: true };
    const areaList = new List("areaList", options);
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
    let polosCache = [];
    let deleteAreaId = null;

    function badge(status) {
        const cls = status === "Active" ? "badge bg-success" : status === "Block" ? "badge bg-danger" : "badge bg-secondary";
        return `<span class="${cls}">${status || '-'}</span>`;
    }

    function fillPolos(selected = "") {
        const sel = document.getElementById("polo-field");
        if (!sel) return;
        sel.innerHTML = '<option value="">Selecione o polo</option>';
        polosCache.forEach((p) => {
            const opt = document.createElement("option");
            opt.value = p.id;
            opt.textContent = p.name;
            if (String(selected) === String(p.id)) opt.selected = true;
            sel.appendChild(opt);
        });
    }

    function renumber() {
        document.querySelectorAll("#areaTable tbody tr .ordem-col").forEach((cell, index) => {
            cell.textContent = index + 1;
        });
    }

    async function loadAreas() {
        const res = await fetch("/areas", { headers: { Accept: "application/json" } });
        const response = await res.json();
        polosCache = Array.isArray(response.polos) ? response.polos : [];
        fillPolos();
        areaList.clear();
        (response.areas || []).forEach((area, index) => {
            areaList.add({
                "ordem-col": String(index + 1),
                id: String(area.id),
                area_nome: area.name || '-',
                polo_nome: area.polo?.name || '-',
                status: badge(area.status),
                action: `
                    <button class="btn btn-sm btn-danger edit-item-btn" data-id="${area.id}" data-bs-toggle="modal" data-bs-target="#showModal"><i class="bx bx-edit-alt"></i> Editar</button>
                    <button class="btn btn-sm btn-primary remove-item-btn" data-id="${area.id}" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="bx bx-trash"></i> Remover</button>
                `,
            });
        });
        renumber();
    }

    document.getElementById("create-btn")?.addEventListener("click", function () {
        document.getElementById("areaForm")?.reset();
        document.getElementById("id-field").value = "";
        fillPolos();
        document.getElementById("add-btn").innerText = "Adicionar";
        document.getElementById("add-btn").setAttribute("data-mode", "add");
        document.getElementById("exampleModalLabel").innerText = "Adicionar área";
    });

    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();
        const form = document.getElementById("areaForm");
        if (!form.checkValidity()) {
            form.classList.add("was-validated");
            return;
        }
        const mode = this.getAttribute("data-mode");
        const id = document.getElementById("id-field").value;
        const payload = {
            name: document.getElementById("name-field").value.trim(),
            polo_id: document.getElementById("polo-field").value,
            status: document.getElementById("status-field").value,
        };
        const url = mode === "edit" ? `/areas/${id}` : "/areas";
        const method = mode === "edit" ? "PUT" : "POST";

        try {
            const res = await fetch(url, {
                method,
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": token, Accept: "application/json" },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(" | ") || "Operação falhou");
            document.getElementById("close-modal")?.click();
            form.reset();
            form.classList.remove("was-validated");
            await loadAreas();
            Swal.fire({ icon: "success", title: "Sucesso!", text: data.message, timer: 1500, showConfirmButton: false });
        } catch (error) {
            Swal.fire("Erro", error.message || "Operação falhou", "error");
        }
    });

    document.addEventListener("click", async function (e) {
        const btnEdit = e.target.closest(".edit-item-btn");
        if (btnEdit) {
            try {
                const res = await fetch(`/areas/${btnEdit.dataset.id}`, { headers: { Accept: "application/json" } });
                const response = await res.json();
                const area = response.data;
                document.getElementById("exampleModalLabel").innerText = "Editar área";
                document.getElementById("id-field").value = area.id;
                document.getElementById("name-field").value = area.name || '';
                fillPolos(area.polo_id);
                document.getElementById("status-field").value = area.status || '';
                document.getElementById("add-btn").innerText = "Atualizar";
                document.getElementById("add-btn").setAttribute("data-mode", "edit");
            } catch (err) {
                Swal.fire("Erro", "Não foi possível carregar a área", "error");
            }
        }

        const btnRemove = e.target.closest(".remove-item-btn");
        if (btnRemove) {
            deleteAreaId = btnRemove.dataset.id;
        }
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteAreaId) return;
        try {
            const res = await fetch(`/areas/${deleteAreaId}`, { method: "DELETE", headers: { "X-CSRF-TOKEN": token, Accept: "application/json" } });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || "Falha ao remover área");
            bootstrap.Modal.getInstance(document.getElementById("deleteRecordModal"))?.hide();
            deleteAreaId = null;
            await loadAreas();
            Swal.fire({ icon: "success", title: "Removido!", text: data.message, timer: 1500, showConfirmButton: false });
        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao remover área", "error");
        }
    });

    loadAreas();
});
