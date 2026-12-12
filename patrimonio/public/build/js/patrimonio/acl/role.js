document.addEventListener("DOMContentLoaded", function () {
    const perPage = 7;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    const options = {
        valueNames: ["id", "ordem", "role_name", "permissions", "total", "action"],
        page: perPage,
        pagination: true,
    };

    const roleList = new List("roleList", options);

    // ========= Helpers =========
    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text ?? "";
        return div.innerHTML;
    }

    function permsBadges(perms) {
        const list = Array.isArray(perms) ? perms : [];
        if (!list.length) return `<span class="text-muted">-</span>`;

        const max = 6;
        const first = list.slice(0, max);
        const rest = list.length - first.length;

        const badges = first
            .map((p) => `<span class="badge bg-info me-1">${escapeHtml(p)}</span>`)
            .join("");

        return rest > 0
            ? badges + `<span class="badge bg-light text-dark">+${rest}</span>`
            : badges;
    }

    function getSelectedPerms() {
        const checks = document.querySelectorAll(".perm-checkbox");
        const perms = [];
        checks.forEach((cb) => {
            if (cb.checked) perms.push(cb.value);
        });
        return perms;
    }

    function setSelectedPerms(perms) {
        const list = Array.isArray(perms) ? perms : [];
        document.querySelectorAll(".perm-checkbox").forEach((cb) => {
            cb.checked = list.includes(cb.value);
        });
        syncModuleToggles();
    }

    function resetForm() {
        document.getElementById("roleForm")?.reset();
        document.getElementById("id-field").value = "";
        document.getElementById("name-field").value = "";
        document.getElementById("perm-search").value = "";
        document.getElementById("toggleAllPerms").checked = false;

        // limpar checks
        document.querySelectorAll(".perm-checkbox").forEach((cb) => (cb.checked = false));
        document.querySelectorAll(".module-toggle").forEach((cb) => (cb.checked = false));

        // reexibir tudo caso tenha sido filtrado
        document
            .querySelectorAll(".perm-checkbox")
            .forEach((cb) => cb.closest(".form-check")?.classList.remove("d-none"));

        document.getElementById("exampleModalLabel").innerText = "Adicionar papel";

        const btn = document.getElementById("add-btn");
        if (btn) {
            btn.innerText = "Adicionar";
            btn.dataset.mode = "add";
            btn.disabled = false;
        }

        document.getElementById("name-field")?.removeAttribute("disabled");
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

    function syncModuleToggles() {
        // Para cada módulo, marca o toggle se TODAS as perms do módulo estiverem marcadas
        const moduleToggles = document.querySelectorAll(".module-toggle");
        moduleToggles.forEach((toggle) => {
            const module = toggle.dataset.module;
            if (!module) return;

            const boxes = document.querySelectorAll(`.perm-checkbox[data-module="${module}"]`);
            const any = boxes.length > 0;
            const allChecked = any && Array.from(boxes).every((b) => b.checked);
            toggle.checked = allChecked;
        });

        // toggleAll
        const allPermBoxes = document.querySelectorAll(".perm-checkbox");
        const allChecked =
            allPermBoxes.length > 0 && Array.from(allPermBoxes).every((b) => b.checked);
        const toggleAll = document.getElementById("toggleAllPerms");
        if (toggleAll) toggleAll.checked = allChecked;
    }

    // ========= Load =========
    async function loadRoles() {
        try {
            const response = await fetchJson("/papeis");
            roleList.clear();

            const roles = response.roles || [];
            roles.forEach((r, index) => {
                roleList.add({
                    ordem: index + 1,
                    id: String(r.id),
                    role_name: escapeHtml(r.name),
                    permissions: permsBadges(r.permissions),
                    total: String((r.permissions || []).length),
                });
            });
        } catch (e) {
            console.error(e);
            Swal.fire("Erro", e.message || "Não foi possível carregar os papéis", "error");
        }
    }

    loadRoles();

    // ========= Modal Create =========
    document.getElementById("create-btn")?.addEventListener("click", function () {
        resetForm();
    });

    // ========= Search permissions in modal =========
    document.getElementById("perm-search")?.addEventListener("input", function () {
        const q = (this.value || "").trim().toLowerCase();

        document.querySelectorAll(".perm-checkbox").forEach((cb) => {
            const label = cb.closest(".form-check")?.querySelector("label")?.innerText || "";
            const hay = (cb.value + " " + label).toLowerCase();
            const wrap = cb.closest(".form-check");
            if (!wrap) return;
            if (!q || hay.includes(q)) wrap.classList.remove("d-none");
            else wrap.classList.add("d-none");
        });
    });

    // ========= Toggle All Permissions =========
    document.getElementById("toggleAllPerms")?.addEventListener("change", function () {
        const checked = this.checked;
        document.querySelectorAll(".perm-checkbox").forEach((cb) => {
            // se estiver oculto pelo filtro, não mexe
            const wrap = cb.closest(".form-check");
            if (wrap && wrap.classList.contains("d-none")) return;
            cb.checked = checked;
        });
        syncModuleToggles();
    });

    // ========= Module Toggle =========
    document.querySelectorAll(".module-toggle").forEach((toggle) => {
        toggle.addEventListener("change", function () {
            const module = this.dataset.module;
            const checked = this.checked;
            if (!module) return;

            document
                .querySelectorAll(`.perm-checkbox[data-module="${module}"]`)
                .forEach((cb) => {
                    const wrap = cb.closest(".form-check");
                    if (wrap && wrap.classList.contains("d-none")) return;
                    cb.checked = checked;
                });

            syncModuleToggles();
        });
    });

    // Atualiza toggles quando clica numa permissão
    document.querySelectorAll(".perm-checkbox").forEach((cb) => {
        cb.addEventListener("change", syncModuleToggles);
    });

    // ========= Create/Update =========
    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.dataset.mode || "add";
        const id = document.getElementById("id-field").value;

        const name = document.getElementById("name-field")?.value?.trim();
        const permissions = getSelectedPerms();

        if (!name) {
            Swal.fire("Atenção", "Informe o nome do papel.", "warning");
            return;
        }

        const url = mode === "edit" ? `/papeis/${id}` : "/papeis";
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
                body: JSON.stringify({ name, permissions }),
            });

            document.getElementById("close-modal")?.click();
            await loadRoles();
            resetForm();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: data.message || "Operação realizada com sucesso.",
                timer: 2000,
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
            const data = await fetchJson(`/papeis/${id}`);

            const isProtected = Boolean(data.protected);
            const isSystemRole = Boolean(data.system);

            document.getElementById("exampleModalLabel").innerText = "Editar papel";
            document.getElementById("id-field").value = String(data.id);
            document.getElementById("name-field").value = data.name || "";
            document.getElementById("perm-search").value = "";

            setSelectedPerms(data.permissions || []);

            const btn = document.getElementById("add-btn");
            if (btn) {
                btn.innerText = "Atualizar";
                btn.dataset.mode = "edit";
                btn.disabled = isProtected;
            }

            // Nomes dos papéis do sistema nunca podem ser alterados.
            const nameField = document.getElementById("name-field");
            if (nameField) {
                if (isSystemRole) nameField.setAttribute("disabled", "disabled");
                else nameField.removeAttribute("disabled");
            }

            if (isProtected) {
                Swal.fire(
                    "Aviso",
                    data.protection_message || "Este papel é protegido e não pode ser editado aqui.",
                    "info"
                );
            }
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar o papel", "error");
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
            const data = await fetchJson(`/papeis/${id}`);

            const nameEl = document.getElementById("view-name");
            const permsEl = document.getElementById("view-perms");
            const totalEl = document.getElementById("view-total");

            if (nameEl) nameEl.textContent = data.name || "-";

            const perms = data.permissions || [];
            if (permsEl) {
                permsEl.innerHTML = perms.length
                    ? perms
                          .map((p) => `<span class="badge bg-info">${escapeHtml(p)}</span>`)
                          .join("")
                    : '<span class="text-muted">Sem permissões atribuídas</span>';
            }

            if (totalEl) totalEl.textContent = String(perms.length);
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar os detalhes", "error");
        }
    });

    // ========= Delete =========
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
            await fetchJson(`/papeis/${deleteId}`, {
                method: "DELETE",
                headers: { "X-CSRF-TOKEN": csrfToken },
            });

            document.getElementById("btn-close")?.click();
            deleteId = null;
            await loadRoles();

            Swal.fire({
                icon: "success",
                title: "Eliminado",
                text: "Papel eliminado com sucesso.",
                timer: 1800,
                showConfirmButton: false,
            });
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível eliminar", "error");
        }
    });
});
