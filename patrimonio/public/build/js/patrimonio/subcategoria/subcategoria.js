document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("subcategoriaForm");
    const addBtn = document.getElementById("add-btn");
    const categoriaSelect = document.getElementById("categoria-field");
    const statusField = document.getElementById("status-field");

    const customerList = new List("customerList", {
        valueNames: ["ordem", "id", "customer_name", "status", "categoria_id", "categoria_nome"],
        page: 5,
        pagination: true,
    });

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    function setCategoriaValue(value, text = "") {
        if (!categoriaSelect) return;
        if (window.PatrimonioSelect2) {
            window.PatrimonioSelect2.setValue(categoriaSelect, value ? { id: value, text } : null);
            return;
        }
        categoriaSelect.value = value || "";

        if (window.jQuery && jQuery.fn?.select2) {
            jQuery(categoriaSelect).trigger("change");
        }
    }

    function setStatusValue(value) {
        statusField.value = value || "";

        if (window.jQuery && jQuery.fn?.select2) {
            jQuery(statusField).trigger("change");
        }
    }

    function getStatusBadge(status) {
        const classes = {
            Active: "badge bg-success",
            Block: "badge bg-danger",
        };

        return `<span class="${classes[status] || 'badge bg-secondary'}">${window.patrimonioStatusLabel(status)}</span>`;
    }

    function extractStatus(statusHtml) {
        const tempDiv = document.createElement("div");
        tempDiv.innerHTML = statusHtml || "";
        return window.patrimonioStatusValue((tempDiv.textContent || tempDiv.innerText || "").trim());
    }

    function updateOrderNumbers() {
        customerList.visibleItems.forEach((item) => {
            const ordemCell = item.elm?.querySelector(".ordem");
            if (!ordemCell) return;
            ordemCell.textContent = customerList.matchingItems.indexOf(item) + 1;
        });
    }

    function resetForm() {
        form.reset();
        document.getElementById("id-field").value = "";
        setCategoriaValue("");
        setStatusValue("");
        addBtn.innerText = "Adicionar";
        addBtn.setAttribute("data-mode", "add");
        document.getElementById("exampleModalLabel").innerText = "Adicionar subcategoria";
        window.resetPatrimonioValidation?.(form);
    }

    function validateForm() {
        if (window.validatePatrimonioForm) {
            return window.validatePatrimonioForm(form);
        }
        const valid = form.checkValidity();
        form.classList.add("was-validated");
        return valid;
    }

    function getErrorMessage(payload, fallback) {
        if (payload?.message) return payload.message;
        const firstError = payload?.errors && Object.values(payload.errors)[0]?.[0];
        return firstError || fallback;
    }

    async function loadSubcategorias() {
        try {
            const res = await fetch("/subcategorias", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            if (!res.ok) throw new Error(`Erro ${res.status}`);
            const data = await res.json();

            customerList.clear();

            (Array.isArray(data.subcategorias) ? data.subcategorias : []).forEach((subcategoria) => {
                customerList.add({
                    ordem: "",
                    id: String(subcategoria.id),
                    customer_name: subcategoria.name,
                    status: getStatusBadge(subcategoria.status),
                    categoria_id: String(subcategoria.categoria_id ?? ""),
                    categoria_nome: subcategoria.categoria?.name || "",
                });
            });

            customerList.sort("id", {
                order: "desc",
                sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
            });
            updateOrderNumbers();
        } catch (error) {
            Swal.fire("Erro", error.message || "Não foi possível carregar as subcategorias", "error");
        }
    }

    customerList.on("updated", updateOrderNumbers);

    document.getElementById("create-btn")?.addEventListener("click", resetForm);
    document.getElementById("showModal")?.addEventListener("hidden.bs.modal", resetForm);

    addBtn?.addEventListener("click", async function (e) {
        e.preventDefault();

        if (!validateForm()) return;

        const mode = addBtn.getAttribute("data-mode");
        const id = document.getElementById("id-field").value.trim();
        const payload = {
            name: document.getElementById("customername-field").value.trim(),
            categoria_id: categoriaSelect.value,
            status: statusField.value,
        };

        const url = mode === "edit" ? `/subcategorias/${id}` : "/subcategorias";
        const method = mode === "edit" ? "PUT" : "POST";

        const originalText = addBtn.innerText;
        addBtn.innerText = "Processando...";
        addBtn.disabled = true;

        try {
            const res = await fetch(url, {
                method,
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify(payload),
            });

            const response = await res.json();
            if (!res.ok) {
                throw new Error(getErrorMessage(response, "Operação falhou"));
            }

            await loadSubcategorias();
            document.getElementById("close-modal")?.click();
            resetForm();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: response.message,
                timer: 1500,
                showConfirmButton: false,
            });
        } catch (error) {
            Swal.fire("Erro", error.message || "Operação falhou", "error");
        } finally {
            addBtn.innerText = originalText;
            addBtn.disabled = false;
        }
    });

    customerList.on("updated", function (list) {
        const noResult = document.querySelector(".noresult");
        if (noResult) {
            noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
        }
    });

    document.addEventListener("click", function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        const item = customerList.get("id", id)[0];
        if (!item) return;

        document.getElementById("exampleModalLabel").innerText = "Editar subcategoria";
        document.getElementById("id-field").value = item.values().id;
        document.getElementById("customername-field").value = item.values().customer_name;
        setStatusValue(extractStatus(item.values().status));
        setCategoriaValue(item.values().categoria_id, item.values().categoria_nome);

        addBtn.innerText = "Atualizar";
        addBtn.setAttribute("data-mode", "edit");
        window.resetPatrimonioValidation?.(form);
    });

    let deleteSubcategoriaId = null;

    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (!removeBtn) return;

        const row = removeBtn.closest("tr");
        deleteSubcategoriaId = row?.querySelector(".id")?.innerText?.trim() || null;
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteSubcategoriaId) return;

        try {
            const res = await fetch(`/subcategorias/${deleteSubcategoriaId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            const response = await res.json();
            if (!res.ok) {
                throw new Error(getErrorMessage(response, "Falha ao remover subcategoria"));
            }

            customerList.remove("id", deleteSubcategoriaId);
            document.getElementById("btn-close")?.click();
            deleteSubcategoriaId = null;

            Swal.fire({
                icon: "success",
                title: "Removido!",
                text: response.message,
                timer: 1500,
                showConfirmButton: false,
            });
        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao remover subcategoria", "error");
        }
    });

    loadSubcategorias();
});
