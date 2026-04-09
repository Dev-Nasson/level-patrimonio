document.addEventListener("DOMContentLoaded", function () {
    const perPage = 10;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    const options = {
        valueNames: ["id", "ordem", "perm_name", "module", "action_name", "action"],
        page: perPage,
        pagination: true,
    };

    const permissionList = new List("permissionList", options);

    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text ?? "";
        return div.innerHTML;
    }

    function splitPerm(name) {
        const parts = String(name || "").split(".");
        return {
            module: parts[0] || "-",
            action: parts[1] || "-",
        };
    }

    function actionBadge(action) {
        const a = (action || "").toLowerCase();
        if (a === "view") return '<span class="badge bg-info">Ver</span>';
        if (a === "create") return '<span class="badge bg-success">Criar</span>';
        if (a === "edit") return '<span class="badge bg-warning text-dark">Editar</span>';
        if (a === "delete") return '<span class="badge bg-danger">Eliminar</span>';
        return `<span class="badge bg-light text-dark">${escapeHtml(action)}</span>`;
    }

    function resetForm() {
        document.getElementById("permissionForm")?.reset();
        document.getElementById("id-field").value = "";
        document.getElementById("name-field").value = "";
        document.getElementById("exampleModalLabel").innerText = "Adicionar permissão";

        const btn = document.getElementById("add-btn");
        if (btn) {
            btn.innerText = "Adicionar";
            btn.dataset.mode = "add";
        }
    }

    async function fetchJson(url, opts = {}) {
        const res = await fetch(url, {
            credentials: "same-origin",
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
                ...(opts.headers || {}),
            },
            ...opts,
        });

        let data = {};
        try {
            data = await res.json();
        } catch (_) {}

        if (!res.ok) {
            const msg =
                data?.message ||
                (data?.errors ? Object.values(data.errors).flat().join("\n") : null) ||
                `Erro ${res.status}`;
            throw new Error(msg);
        }

        return data;
    }

    async function loadPermissions() {
        try {
            const response = await fetchJson("/permissoes");
            permissionList.clear();

            const perms = response.permissions || [];
            perms.forEach((p, index) => {
                const sp = splitPerm(p.name);
                permissionList.add({
                    ordem: index + 1,
                    id: String(p.id),
                    perm_name: escapeHtml(p.name),
                    module: `<span class="badge bg-light text-dark text-capitalize">${escapeHtml(
                        sp.module
                    )}</span>`,
                    action_name: actionBadge(sp.action),
                });
            });
        } catch (e) {
            console.error(e);
            Swal.fire(
                "Erro",
                e.message || "Não foi possível carregar as permissões",
                "error"
            );
        }
    }

    loadPermissions();

    // Create modal
    document.getElementById("create-btn")?.addEventListener("click", resetForm);

    // Create/Update
    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.dataset.mode || "add";
        const id = document.getElementById("id-field").value;

        const name = document.getElementById("name-field")?.value?.trim();

        if (!name) {
            Swal.fire("Atenção", "Informe o nome da permissão.", "warning");
            return;
        }

        const url = mode === "edit" ? `/permissoes/${id}` : "/permissoes";
        const method = mode === "edit" ? "PUT" : "POST";

        const originalText = btn.innerText;
        btn.innerText = "Processando...";
        btn.disabled = true;

        try {
            const data = await fetchJson(url, {
                method,
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ name }),
            });

            document.getElementById("close-modal")?.click();
            await loadPermissions();
            resetForm();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: data.message || "Operação realizada.",
                timer: 1800,
                showConfirmButton: false,
            });
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Operação falhou", "error");
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    });

    // Edit
    document.addEventListener("click", async function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            const data = await fetchJson(`/permissoes/${id}`);

            document.getElementById("exampleModalLabel").innerText = "Editar permissão";
            document.getElementById("id-field").value = String(data.id);
            document.getElementById("name-field").value = data.name || "";

            const btn = document.getElementById("add-btn");
            if (btn) {
                btn.innerText = "Atualizar";
                btn.dataset.mode = "edit";
            }
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar", "error");
        }
    });

    // View
    document.addEventListener("click", async function (e) {
        const viewBtn = e.target.closest(".view-item-btn");
        if (!viewBtn) return;

        const row = viewBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            const data = await fetchJson(`/permissoes/${id}`);
            const sp = splitPerm(data.name);

            document.getElementById("view-name").textContent = data.name || "-";
            document.getElementById("view-module").textContent = sp.module;
            document.getElementById("view-action").textContent = sp.action;
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar detalhes", "error");
        }
    });

    // Delete
    let deleteId = null;

    document.addEventListener("click", function (e) {
        const rmBtn = e.target.closest(".remove-item-btn");
        if (!rmBtn) return;
        const row = rmBtn.closest("tr");
        deleteId = row?.querySelector(".id")?.innerText?.trim() || null;
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteId) return;

        try {
            await fetchJson(`/permissoes/${deleteId}`, {
                method: "DELETE",
                headers: { "X-CSRF-TOKEN": csrfToken },
            });

            document.getElementById("btn-close")?.click();
            deleteId = null;
            await loadPermissions();

            Swal.fire({
                icon: "success",
                title: "Eliminado",
                text: "Permissão eliminada com sucesso.",
                timer: 1600,
                showConfirmButton: false,
            });
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível eliminar", "error");
        }
    });
});
