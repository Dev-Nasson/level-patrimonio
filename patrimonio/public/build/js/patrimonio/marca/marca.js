document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("marcaForm");
  const addBtn = document.getElementById("add-btn");
  const categoriaSelect = document.querySelector('select[name="categoria_id"]');
  const statusField = document.getElementById("status-field");
  const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

  const marcaList = new List("marcaList", {
    valueNames: ["ordem", "id", "marca_nome", "status", "categoria_id", "categoria_nome"],
    page: 5,
    pagination: true,
  });

  function renderStatusBadge(status) {
    const value = (status || "").trim();
    const classes = {
      Active: "badge bg-success",
      Block: "badge bg-danger",
    };

    return `<span class="${classes[value] || "badge bg-secondary"}">${window.patrimonioStatusLabel(value)}</span>`;
  }

  function extractStatus(statusHtml) {
    const tempDiv = document.createElement("div");
    tempDiv.innerHTML = statusHtml || "";
    return window.patrimonioStatusValue((tempDiv.textContent || tempDiv.innerText || "").trim());
  }

  function updateOrderNumbers() {
    marcaList.visibleItems.forEach((item) => {
      const ordemCell = item.elm?.querySelector(".ordem");
      if (!ordemCell) return;
      ordemCell.textContent = marcaList.matchingItems.indexOf(item) + 1;
    });
  }

  function setCategoriaValue(value, text = "") {
    if (!categoriaSelect) return;

    if (window.PatrimonioSelect2) {
      window.PatrimonioSelect2.setValue(categoriaSelect, value ? { id: value, text } : null);
      return;
    }
    categoriaSelect.value = value || "";
    if (window.jQuery && window.jQuery.fn?.select2) {
      window.jQuery(categoriaSelect).trigger("change");
    }
  }

  function setStatusValue(value) {
    if (!statusField) return;

    statusField.value = value || "";
    if (window.jQuery && window.jQuery.fn?.select2) {
      window.jQuery(statusField).trigger("change");
    }
  }

  function resetForm() {
    form?.reset();
    document.getElementById("id-field").value = "";
    setCategoriaValue("");
    setStatusValue("");
    addBtn.innerText = "Adicionar";
    addBtn.setAttribute("data-mode", "add");
    document.getElementById("exampleModalLabel").innerText = "Adicionar marca";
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

  async function loadMarcas() {
    try {
      const res = await fetch("/marcas", {
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`Erro ${res.status}`);
      const response = await res.json();

      marcaList.clear();

      (Array.isArray(response.marcas) ? response.marcas : []).forEach((marca) => {
        marcaList.add({
          ordem: "",
          id: String(marca.id),
          marca_nome: marca.name || "",
          status: renderStatusBadge(marca.status),
          categoria_id: String(marca.categoria_id ?? ""),
          categoria_nome: marca.categoria?.name || "",
        });
      });

      marcaList.sort("id", {
        order: "desc",
        sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
      });
      updateOrderNumbers();
    } catch (error) {
      Swal.fire("Erro", error.message || "Não foi possível carregar as marcas", "error");
    }
  }

  marcaList.on("updated", function (list) {
    const noResult = document.querySelector(".noresult");
    if (noResult) {
      noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
    }
    updateOrderNumbers();
  });

  document.getElementById("create-btn")?.addEventListener("click", resetForm);
  document.getElementById("showModal")?.addEventListener("hidden.bs.modal", resetForm);

  addBtn?.addEventListener("click", async function (e) {
    e.preventDefault();

    if (!validateForm()) return;

    const mode = addBtn.getAttribute("data-mode");
    const id = document.getElementById("id-field").value.trim();
    const payload = {
      name: document.getElementById("customername-field").value.trim(),
      status: statusField?.value || "",
      categoria_id: categoriaSelect?.value || "",
    };

    const url = mode === "edit" ? `/marcas/${id}` : "/marcas";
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

      const response = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(getErrorMessage(response, "Operação falhou"));
      }

      await loadMarcas();
      document.getElementById("close-modal")?.click();
      resetForm();

      Swal.fire({
        icon: "success",
        title: "Sucesso!",
        text: response.message || "Operação realizada com sucesso",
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

  document.addEventListener("click", function (e) {
    const editBtn = e.target.closest(".edit-item-btn");
    if (!editBtn) return;

    const row = editBtn.closest("tr");
    const id = row?.querySelector(".id")?.textContent?.trim();
    const item = marcaList.get("id", id)[0];
    if (!item) return;

    document.getElementById("exampleModalLabel").innerText = "Editar marca";
    document.getElementById("id-field").value = item.values().id;
    document.getElementById("customername-field").value = item.values().marca_nome;
    setCategoriaValue(item.values().categoria_id, item.values().categoria_nome);
    setStatusValue(extractStatus(item.values().status));

    addBtn.innerText = "Atualizar";
    addBtn.setAttribute("data-mode", "edit");
    window.resetPatrimonioValidation?.(form);
  });

  let deleteMarcaId = null;

  document.addEventListener("click", function (e) {
    const removeBtn = e.target.closest(".remove-item-btn");
    if (!removeBtn) return;

    const row = removeBtn.closest("tr");
    deleteMarcaId = row?.querySelector(".id")?.textContent?.trim() || null;
  });

  document.getElementById("deleteRecordModal")?.addEventListener("hidden.bs.modal", function () {
    deleteMarcaId = null;
  });

  document.getElementById("delete-record")?.addEventListener("click", async function () {
    if (!deleteMarcaId) return;

    const deleteBtn = this;
    deleteBtn.disabled = true;

    try {
      const res = await fetch(`/marcas/${deleteMarcaId}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      const response = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(getErrorMessage(response, "Falha ao remover marca"));
      }

      marcaList.remove("id", deleteMarcaId);
      updateOrderNumbers();
      document.getElementById("btn-close")?.click();
      deleteMarcaId = null;

      Swal.fire({
        icon: "success",
        title: "Removido!",
        text: response.message || "Marca removida com sucesso",
        timer: 1500,
        showConfirmButton: false,
      });
    } catch (error) {
      Swal.fire("Erro ao remover", error.message || "Falha ao remover marca", "error");
    } finally {
      deleteBtn.disabled = false;
    }
  });

  loadMarcas();
});
