document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;
    const options = { valueNames: ["id", "polo_nome", "status", "action", "ordem-col"], page: perPage, pagination: true };
    const poloList = new List("poloList", options);
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
    let deletePoloId = null;

    function badge(status) {
        const cls = status === "Active" ? "badge bg-success" : status === "Block" ? "badge bg-danger" : "badge bg-secondary";
        return `<span class="${cls}">${window.patrimonioStatusLabel(status)}</span>`;
    }

    function renumber() {
        document.querySelectorAll("#poloTable tbody tr .ordem-col").forEach((cell, index) => {
            cell.textContent = index + 1;
        });
    }



    async function loadPolos() {
    const res = await fetch("/polos", {
        headers: {
            Accept: "application/json"
        }
    });

    const polos = await res.json();

    poloList.clear();

    (polos || []).forEach((polo, index) => {
        const actions = [];

        // Primeiro: Editar
        if (window.PatrimonioAcl?.can("polo.edit")) {
            actions.push(`
                <button
                    type="button"
                    class="btn btn-sm btn-primary edit-item-btn"
                    data-id="${polo.id}"
                    data-bs-toggle="modal"
                    data-bs-target="#showModal"
                    title="Editar"
                >
                    <i class="bx bx-edit-alt"></i>
                </button>
            `);
        }

        // Segundo: Eliminar
        if (window.PatrimonioAcl?.can("polo.delete")) {
            actions.push(`
                <button
                    type="button"
                    class="btn btn-sm btn-danger remove-item-btn"
                    data-id="${polo.id}"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteRecordModal"
                    title="Eliminar"
                >
                    <i class="bx bx-trash"></i>
                </button>
            `);
        }

        poloList.add({
            "ordem-col": String(index + 1),
            id: String(polo.id),
            polo_nome: polo.name || "-",
            status: badge(polo.status),
            action: actions.join(" "),
        });
    });

    renumber();
}

    // async function loadPolos() {
    //     const res = await fetch("/polos", { headers: { Accept: "application/json" } });
    //     const polos = await res.json();

    //     poloList.clear();

    //     (polos || []).forEach((polo, index) => {
    //         const actions = [];
    //         if (window.PatrimonioAcl?.can("polo.edit")) {
    //             actions.push(`<button class="btn btn-sm btn-danger edit-item-btn" data-id="${polo.id}" data-bs-toggle="modal" data-bs-target="#showModal"><i class="bx bx-edit-alt"></i> </button>`);
    //         }
    //         if (window.PatrimonioAcl?.can("polo.delete")) {
    //             actions.push(`<button class="btn btn-sm btn-primary remove-item-btn" data-id="${polo.id}" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="bx bx-trash"></i> </button>`);
    //         }
    //         poloList.add({
    //             "ordem-col": String(index + 1),
    //             id: String(polo.id),
    //             polo_nome: polo.name || '-',
    //             status: badge(polo.status),
    //             action: actions.join(" "),
    //         });
    //     });

    //     renumber();
    // }

    document.getElementById("create-btn")?.addEventListener("click", function () {
        document.getElementById("poloForm")?.reset();
        document.getElementById("id-field").value = "";
        document.getElementById("add-btn").innerText = "Adicionar";
        document.getElementById("add-btn").setAttribute("data-mode", "add");
        document.getElementById("exampleModalLabel").innerText = "Adicionar polo";
    });

    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const form = document.getElementById("poloForm");

        if (!form.checkValidity()) {
            form.classList.add("was-validated");
            return;
        }

        const mode = this.getAttribute("data-mode");
        const id = document.getElementById("id-field").value;

        const payload = {
            name: document.getElementById("name-field").value.trim(),
            status: document.getElementById("status-field").value,
        };

        const url = mode === "edit" ? `/polos/${id}` : "/polos";
        const method = mode === "edit" ? "PUT" : "POST";

        try {
            const res = await fetch(url, {
                method,
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token,
                    Accept: "application/json",
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.message || Object.values(data.errors || {}).flat().join(" | ") || "Operação falhou");
            }

            document.getElementById("close-modal")?.click();
            form.reset();
            form.classList.remove("was-validated");

            await loadPolos();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });
        } catch (error) {
            Swal.fire("Erro", error.message || "Operação falhou", "error");
        }
    });

    document.addEventListener("click", function (e) {
        const btnEdit = e.target.closest(".edit-item-btn");
        if (btnEdit) {
            const row = btnEdit.closest("tr");
            if (!row) return;

            const id = row.querySelector(".id")?.innerText?.trim() || "";
            const name = row.querySelector(".polo_nome")?.innerText?.trim() || "";
            const statusText = window.patrimonioStatusValue(row.querySelector(".status")?.innerText?.trim() || "");

            document.getElementById("exampleModalLabel").innerText = "Editar polo";
            document.getElementById("id-field").value = id;
            document.getElementById("name-field").value = name;
            document.getElementById("status-field").value = statusText;
            document.getElementById("add-btn").innerText = "Atualizar";
            document.getElementById("add-btn").setAttribute("data-mode", "edit");
        }

        const btnRemove = e.target.closest(".remove-item-btn");
        if (btnRemove) {
            deletePoloId = btnRemove.dataset.id;
        }
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deletePoloId) return;

        try {
            const res = await fetch(`/polos/${deletePoloId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": token,
                    Accept: "application/json",
                },
            });

            const data = await res.json();

            if (!res.ok) throw new Error(data.message || "Falha ao remover polo");

            bootstrap.Modal.getInstance(document.getElementById("deleteRecordModal"))?.hide();
            deletePoloId = null;

            await loadPolos();

            Swal.fire({
                icon: "success",
                title: "Removido!",
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });
        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao remover polo", "error");
        }
    });

    loadPolos();
});
