document.addEventListener("DOMContentLoaded", function () {
    const perPage = 7;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    if (!csrfToken) {
        console.error("CSRF token não encontrado!");
        return;
    }

    const options = {
        valueNames: ["id", "ordem", "user_name", "email", "roles", "status", "action"],
        page: perPage,
        pagination: true,
    };

    const usuarioList = new List("usuarioList", options);

    // ========= Helpers =========
    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text ?? "";
        return div.innerHTML;
    }

    function statusBadge(status) {
        if (status === "activo") return `<span class="badge bg-success">Activo</span>`;
        return `<span class="badge bg-danger">Inativo</span>`;
    }

    function rolesBadges(roles) {
        if (!roles || !roles.length) return `<span class="text-muted">-</span>`;
        return roles
            .map((r) => `<span class="badge bg-info me-1">${escapeHtml(r)}</span>`)
            .join("");
    }

    function getSelectedRoles() {
        const checks = document.querySelectorAll(".role-checkbox");
        const roles = [];
        checks.forEach((cb) => {
            if (cb.checked) roles.push(cb.value);
        });
        return roles;
    }

    function setSelectedRoles(roles) {
        const checks = document.querySelectorAll(".role-checkbox");
        checks.forEach((cb) => {
            cb.checked = Array.isArray(roles) ? roles.includes(cb.value) : false;
        });
    }

    function resetForm() {
        document.getElementById("usuarioForm")?.reset();
        document.getElementById("id-field").value = "";
        setSelectedRoles([]);

        document.getElementById("status-field").value = "activo";
        document.getElementById("exampleModalLabel").innerText = "Adicionar usuário";

        const btn = document.getElementById("add-btn");
        if (btn) {
            btn.innerText = "Adicionar";
            btn.dataset.mode = "add";
            btn.disabled = false;
        }

        ["name-field", "email-field", "status-field", "password-field"].forEach((id) => {
            document.getElementById(id)?.removeAttribute("disabled");
        });
        document.querySelectorAll(".role-checkbox").forEach((checkbox) => {
            checkbox.disabled = false;
        });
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

    // ========= Load =========
    async function loadUsuarios() {
        try {
            const response = await fetchJson("/usuarios");
            usuarioList.clear();

            const usuarios = response.usuarios || [];
            usuarios.forEach((u, index) => {
                usuarioList.add({
                    ordem: index + 1,
                    id: String(u.id),
                    user_name: escapeHtml(u.name),
                    email: escapeHtml(u.email),
                    roles: rolesBadges(u.roles),
                    status: statusBadge(u.status),
                });
            });
        } catch (e) {
            console.error(e);
            Swal.fire("Erro", e.message || "Não foi possível carregar os usuários", "error");
        }
    }

    loadUsuarios();

    // ========= Modal Create =========
    document.getElementById("create-btn")?.addEventListener("click", function () {
        resetForm();
    });

    // ========= Create/Update =========
    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.dataset.mode || "add";
        const id = document.getElementById("id-field").value;

        const name = document.getElementById("name-field")?.value?.trim();
        const email = document.getElementById("email-field")?.value?.trim();
        const status = document.getElementById("status-field")?.value;
        const password = document.getElementById("password-field")?.value?.trim();
        const roles = getSelectedRoles();

        if (!name || !email) {
            Swal.fire("Atenção", "Preencha Nome e Email.", "warning");
            return;
        }

        const payload = {
            name,
            email,
            status,
            roles,
        };

        if (password) payload.password = password;

        const url = mode === "edit" ? `/usuarios/${id}` : "/usuarios";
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
                body: JSON.stringify(payload),
            });

            // fecha modal
            document.getElementById("close-modal")?.click();

            await loadUsuarios();
            resetForm();

            let msg = data.message || "Sucesso!";
            if (data.generated_password) {
                msg += `\nSenha gerada: ${data.generated_password}`;
            }

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: msg,
                timer: 2200,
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

    // ========= Edit =========
    document.addEventListener("click", async function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            const data = await fetchJson(`/usuarios/${id}`);

            document.getElementById("exampleModalLabel").innerText = "Editar usuário";
            document.getElementById("id-field").value = String(data.id);
            document.getElementById("name-field").value = data.name || "";
            document.getElementById("email-field").value = data.email || "";
            document.getElementById("status-field").value = data.status || "activo";
            document.getElementById("password-field").value = "";

            setSelectedRoles(data.roles || []);

            const btn = document.getElementById("add-btn");
            if (btn) {
                btn.innerText = "Atualizar";
                btn.dataset.mode = "edit";
                btn.disabled = Boolean(data.protected);
            }

            if (data.protected) {
                ["name-field", "email-field", "status-field", "password-field"].forEach((fieldId) => {
                    document.getElementById(fieldId)?.setAttribute("disabled", "disabled");
                });
                document.querySelectorAll(".role-checkbox").forEach((checkbox) => {
                    checkbox.disabled = true;
                });
                Swal.fire("Aviso", data.protection_message || "Este utilizador é protegido.", "info");
            }
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar o usuário", "error");
        }
    });

    // ========= View =========
    document.addEventListener("click", async function (e) {
        const viewBtn = e.target.closest(".view-item-btn");
        if (!viewBtn) return;

        const row = viewBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            const data = await fetchJson(`/usuarios/${id}`);

            // initials
            const initials = (data.name || "U")
                .split(" ")
                .filter(Boolean)
                .slice(0, 2)
                .map((p) => p[0]?.toUpperCase())
                .join("");

            document.getElementById("view-initials").innerText = initials || "U";
            document.getElementById("view-name").innerText = data.name || "-";
            document.getElementById("view-email").innerText = data.email || "-";
            document.getElementById("view-created").innerText = data.created_at || "-";
            document.getElementById("view-updated").innerText = data.updated_at || "-";
            document.getElementById("view-status").innerHTML = statusBadge(data.status);

            const rolesEl = document.getElementById("view-roles");
            rolesEl.innerHTML = rolesBadges(data.roles);
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar o usuário", "error");
        }
    });

    // ========= Delete =========
    let deleteUserId = null;

    document.addEventListener("click", function (e) {
        const delBtn = e.target.closest(".remove-item-btn");
        if (!delBtn) return;

        const row = delBtn.closest("tr");
        deleteUserId = row?.querySelector(".id")?.innerText?.trim() || null;
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteUserId) return;

        const btn = this;
        const originalText = btn.innerText;
        btn.innerText = "Removendo...";
        btn.disabled = true;

        try {
            const data = await fetchJson(`/usuarios/${deleteUserId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
            });

            // fecha modal delete
            document.getElementById("btn-close")?.click();

            await loadUsuarios();
            deleteUserId = null;

            Swal.fire({
                icon: "success",
                title: "Removido!",
                text: data.message || "Usuário eliminado com sucesso.",
                timer: 1600,
                showConfirmButton: false,
            });
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível eliminar", "error");
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    });
});
