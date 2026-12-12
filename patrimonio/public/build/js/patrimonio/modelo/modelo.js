document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("ModeloForm");
  const addBtn = document.getElementById("add-modelo-btn");
  const marcaSelect = document.querySelector('select[name="marca_id"]');
  const statusField = document.getElementById("status-field-modelo");
  const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content");

  const modeloList = new List("modeloList", {
    valueNames: ["ordem", "id_modelo", "marca", "modelo", "status", "marca_id"],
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
    modeloList.visibleItems.forEach((item) => {
      const ordemCell = item.elm?.querySelector(".ordem");
      if (!ordemCell) return;
      ordemCell.textContent = modeloList.matchingItems.indexOf(item) + 1;
    });
  }

  function setMarcaValue(value, text = "") {
    if (!marcaSelect) return;

    if (window.PatrimonioSelect2) {
      window.PatrimonioSelect2.setValue(marcaSelect, value ? { id: value, text } : null);
      return;
    }
    marcaSelect.value = value || "";
    if (window.jQuery && window.jQuery.fn?.select2) {
      window.jQuery(marcaSelect).trigger("change");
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
    document.getElementById("id_modelo").value = "";
    setMarcaValue("");
    setStatusValue("");
    addBtn.innerText = "Adicionar";
    addBtn.setAttribute("data-mode", "add");
    document.getElementById("exampleModalLabelModelo").innerText = "Adicionar Modelo";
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

  async function loadModelos() {
    try {
      const res = await fetch("/modelos", {
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`Erro ${res.status}`);
      const response = await res.json();

      modeloList.clear();

      (Array.isArray(response.modelos) ? response.modelos : []).forEach((modelo) => {
        modeloList.add({
          ordem: "",
          id_modelo: String(modelo.id),
          marca: modelo.marca?.name || "",
          modelo: modelo.name || "",
          status: renderStatusBadge(modelo.status),
          marca_id: String(modelo.marca_id ?? ""),
        });
      });

      modeloList.sort("id_modelo", {
        order: "desc",
        sortFunction: (a, b) => Number(b.values().id_modelo) - Number(a.values().id_modelo),
      });
      updateOrderNumbers();
    } catch (error) {
      Swal.fire("Erro", error.message || "Não foi possível carregar os modelos", "error");
    }
  }

  modeloList.on("updated", function (list) {
    const noResult = document.querySelector(".noresultModelo");
    if (noResult) {
      noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
    }
    updateOrderNumbers();
  });

  document.getElementById("create-modelo-btn")?.addEventListener("click", resetForm);
  document.getElementById("showModalmodelo")?.addEventListener("hidden.bs.modal", resetForm);

  addBtn?.addEventListener("click", async function (e) {
    e.preventDefault();

    if (!validateForm()) return;

    const mode = addBtn.getAttribute("data-mode");
    const id = document.getElementById("id_modelo").value.trim();
    const payload = {
      name: document.getElementById("customername-field-modelo").value.trim(),
      marca_id: marcaSelect?.value || "",
      status: statusField?.value || "",
    };

    const url = mode === "edit" ? `/modelos/${id}` : "/modelos";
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

      await loadModelos();
      document.getElementById("close-modal-modelo")?.click();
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
    const editBtn = e.target.closest(".edit-modelo-btn");
    if (!editBtn) return;

    const row = editBtn.closest("tr");
    const id = row?.querySelector(".id_modelo")?.textContent?.trim();
    const item = modeloList.get("id_modelo", id)[0];
    if (!item) return;

    document.getElementById("exampleModalLabelModelo").innerText = "Editar Modelo";
    document.getElementById("id_modelo").value = item.values().id_modelo;
    document.getElementById("customername-field-modelo").value = item.values().modelo;
    setMarcaValue(item.values().marca_id, item.values().marca);
    setStatusValue(extractStatus(item.values().status));

    addBtn.innerText = "Atualizar";
    addBtn.setAttribute("data-mode", "edit");
    window.resetPatrimonioValidation?.(form);
  });

  let deleteModeloId = null;

  document.addEventListener("click", function (e) {
    const removeBtn = e.target.closest(".remove-item-btn");
    if (!removeBtn) return;

    const row = removeBtn.closest("tr");
    deleteModeloId = row?.querySelector(".id_modelo")?.textContent?.trim() || null;
  });

  document.getElementById("deleteRecordModal")?.addEventListener("hidden.bs.modal", function () {
    deleteModeloId = null;
  });

  document.getElementById("delete-record")?.addEventListener("click", async function () {
    if (!deleteModeloId) return;

    const deleteBtn = this;
    deleteBtn.disabled = true;

    try {
      const res = await fetch(`/modelos/${deleteModeloId}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      const response = await res.json().catch(() => ({}));
      if (!res.ok) {
        throw new Error(getErrorMessage(response, "Falha ao remover modelo"));
      }

      modeloList.remove("id_modelo", deleteModeloId);
      updateOrderNumbers();
      document.getElementById("btn-close")?.click();
      deleteModeloId = null;

      Swal.fire({
        icon: "success",
        title: "Removido!",
        text: response.message || "Modelo removido com sucesso",
        timer: 1500,
        showConfirmButton: false,
      });
    } catch (error) {
      Swal.fire("Erro ao remover", error.message || "Falha ao remover modelo", "error");
    } finally {
      deleteBtn.disabled = false;
    }
  });

  loadModelos();
});
