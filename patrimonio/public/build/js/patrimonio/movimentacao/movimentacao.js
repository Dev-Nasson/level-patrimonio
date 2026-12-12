
document.addEventListener("DOMContentLoaded", function () {

    const perPage = 5;

  if (typeof List === "undefined") {
    console.error("List.js não está carregado!");
    return;
  }

  const $ = (id) => document.getElementById(id);
  let CACHE_ATIVOS = [];
  let CACHE_AREAS = [];
  let CACHE_RESPONSAVEIS = [];
  let deleteMovimentacaoId = null;
  let currentMovimentacaoData = null;

  const options = {

    valueNames: [
      "ordem",
      "id",
      "ativo", "ativo_id", "user_id",
      "area_origem", "area_origen_id",
      "area_destino", "area_destino_id",
      "data_movimentacao",
      "motivo",
      "status"
    ],

    page: perPage,
    pagination: true,
  };

  const movimentacaoList = new List("movimentacaoList", options);

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
  if (!csrfToken) {
    console.error("CSRF token não encontrado!");
    return;
  }

  function updateOrderNumbers() {
    movimentacaoList.visibleItems.forEach((item) => {
      const ordemCell = item.elm?.querySelector(".ordem");
      if (!ordemCell) return;
      ordemCell.textContent = movimentacaoList.matchingItems.indexOf(item) + 1;
    });
  }

  function escapeHtml(value = "") {

    return String(value)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");

  }


  function formatDateBR(dateString) {

    if (!dateString) return "-";

    if (dateString.includes("-")) {

      const parts = dateString.split("-");
      if (parts.length === 3) {
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
      }

    }

    return dateString;

  }

  function getStatusBadge(status, large = false) {
    const config = {
      Active: {
        className: "success",
        label: "Activo"
      },
      Block: {
        className: "danger",
        label: "Inativo"
      }
    };

    const item = config[status] || {
      className: "secondary",
      label: status || "N/A"
    };

    return `
      <span class="badge bg-${item.className} ${large ? "fs-6 px-3 py-2" : ""}">
        ${escapeHtml(item.label)}
      </span>
    `;
  }

  function getErrorMessage(payload, fallback) {
    if (payload?.message) return payload.message;
    const firstError = payload?.errors && Object.values(payload.errors)[0]?.[0];
    return firstError || fallback;
  }

  function refreshSelect2(selector) {
    if (window.jQuery && jQuery.fn && jQuery.fn.select2) {
      try {
        jQuery(selector).trigger("change");
      } catch (e) {}
    }
  }

  function fillSelect(selectId, items, labelFn, selectedValue = "", emptyLabel = "-- Selecione --") {
    const sel = $(selectId);
    if (!sel) return;

    sel.innerHTML = `<option value="">${emptyLabel}</option>`;

    items.forEach((it) => {
      const opt = document.createElement("option");
      opt.value = it.id;
      opt.textContent = labelFn(it);
      sel.appendChild(opt);
    });

    if (selectedValue !== "" && selectedValue != null) {
      sel.value = String(selectedValue);
    }

    refreshSelect2(`#${selectId}`);
  }

  function clearValidation() {
    window.resetPatrimonioValidation?.($("movimentacaoForm"));
    $("movimentacaoForm")?.classList.remove("was-validated");
  }

  function validateForm() {
    if (window.validatePatrimonioForm) {
      return window.validatePatrimonioForm($("movimentacaoForm"));
    }

    const form = $("movimentacaoForm");
    const valid = form.checkValidity();
    form.classList.add("was-validated");
    return valid;
  }

  function setFieldsDisabled(disabled) {
    [
      "ativo-field",
      "data-movimentacao-field",
      "area-origem-field",
      "area-destino-field",
      "responsavel-field",
      "status-field",
      "motivo-field"
    ].forEach((fieldId) => {
      const field = $(fieldId);
      if (field) field.disabled = disabled;
      refreshSelect2(`#${fieldId}`);
    });
  }

  function setText(id, value, fallback = "-") {
    const el = $(id);
    if (!el) return;
    const finalValue = value && String(value).trim() !== "" ? value : fallback;
    el.textContent = finalValue;
  }

  function setHTML(id, html) {
    const el = $(id);
    if (!el) return;
    el.innerHTML = html;
  }

  function getAtivoLabel(data) {
    if (data?.ativo) {
      return `${data.ativo.etiqueta ?? ""} - ${data.ativo.descricao ?? ""}`.trim();
    }
    return String(data?.ativo_id || "-");
  }

  function getOrigemLabel(data) {
    return data?.area_origem?.name || (data?.area_origen_id ? `#${data.area_origen_id}` : "Sem origem");
  }

  function getDestinoLabel(data) {
    return data?.area_destino?.name || (data?.area_destino_id ? `#${data.area_destino_id}` : "Sem destino");
  }

  function getResponsavelLabel(data) {
    return data?.responsavel?.name
      || data?.ativo?.responsavel?.name
      || (data?.user_id ? `#${data.user_id}` : "Sem responsável");
  }

  function setSelectValue(selectId, value, text = "") {
    const field = $(selectId);
    if (!field) return;
    if (field.classList.contains("js-remote-select2") && window.PatrimonioSelect2) {
      window.PatrimonioSelect2.setValue(field, value ? { id: value, text } : null);
      return;
    }
    field.value = value == null ? "" : String(value);
    refreshSelect2(`#${selectId}`);
  }

  function syncFieldsFromAtivo() {
    const ativo = window.PatrimonioSelect2?.selectedData($("ativo-field"));

    if (!ativo) {
      setSelectValue("area-origem-field", "");
      setSelectValue("area-destino-field", "");
      setSelectValue("responsavel-field", "");
      return;
    }

    setSelectValue("area-origem-field", ativo.area_id, ativo.area_text || "");
    setSelectValue("area-destino-field", "");
    setSelectValue("responsavel-field", ativo.user_id, ativo.user_text || "");
  }

  function populateViewPanel(data) {
    const ativoLabel = getAtivoLabel(data);
    const origemLabel = getOrigemLabel(data);
    const destinoLabel = getDestinoLabel(data);

    setText("view-codigo", `MOV-${String(data?.id ?? "").padStart(4, "0")}`);
    setText("view-id", `#${data?.id ?? "-"}`);
    setText("view-data", formatDateBR(data?.data_movimentacao));
    setText("view-ativo", ativoLabel);
    setText("view-ativo-resumo", ativoLabel);
    setText("view-origem", origemLabel);
    setText("view-destino", destinoLabel);
    setText("view-responsavel", getResponsavelLabel(data));
    setText("view-motivo", data?.motivo || "Sem motivo informado");
    setHTML("view-status-badge", getStatusBadge(data?.status, true));
  }

  function togglePanels(mode) {
    const isView = mode === "view";

    $("movimentacao-view-panel")?.classList.toggle("d-none", !isView);
    $("movimentacao-form-panel")?.classList.toggle("d-none", isView);
    $("edit-from-view-btn")?.classList.toggle("d-none", !isView);
    $("add-btn")?.classList.toggle("d-none", isView);
  }

  function setModalMode(mode) {
    const isView = mode === "view";
    const btn = $("add-btn");

    setFieldsDisabled(isView);
    togglePanels(mode);

    if (btn && !isView) {
      btn.disabled = false;
      btn.innerText = mode === "edit" ? "Atualizar" : "Adicionar";
      btn.setAttribute("data-mode", mode === "edit" ? "edit" : "add");
    }

    $("exampleModalLabel").innerText =
      mode === "view"
        ? "Detalhes da movimentação"
        : mode === "edit"
        ? "Editar movimentação"
        : "Adicionar movimentação";

    $("modal-subtitle").innerText =
      mode === "view"
        ? "Visualização detalhada da movimentação do activo"
        : mode === "edit"
        ? "Atualize os dados da movimentação selecionada"
        : "Preencha os dados para registrar a movimentação do activo";
  }

  function populateForm(data) {
    $("id-field").value = data?.id ?? "";

    setSelectValue("ativo-field", data?.ativo_id, getAtivoLabel(data));
    setSelectValue("area-origem-field", data?.area_origen_id, getOrigemLabel(data));
    setSelectValue("area-destino-field", data?.area_destino_id, getDestinoLabel(data));
    setSelectValue("responsavel-field", data?.user_id, getResponsavelLabel(data));

    $("data-movimentacao-field").value = data?.data_movimentacao || "";
    $("motivo-field").value = data?.motivo || "";
    $("status-field").value = data?.status === "Block" ? "Block" : "Active";
    refreshSelect2("#status-field");
  }

  function resetForm() {
    currentMovimentacaoData = null;

    $("movimentacaoForm")?.reset();
    $("id-field").value = "";

    setSelectValue("ativo-field", "");
    setSelectValue("area-origem-field", "");
    setSelectValue("area-destino-field", "");
    setSelectValue("responsavel-field", "");

    $("status-field").value = "Active";
    refreshSelect2("#status-field");

    clearValidation();
    setModalMode("add");
  }

  async function loadMovimentacoes() {
    try {
      const res = await fetch("/movimentacaos", {
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const response = await res.json();

      movimentacaoList.clear();

      if (!Array.isArray(response.movimentacoes)) return;

      response.movimentacoes.forEach((m) => {
        const ativoLabel = m.ativo
          ? `${m.ativo.etiqueta ?? ""} - ${m.ativo.descricao ?? ""}`.trim()
          : String(m.ativo_id || "-");

        const origemLabel = m.area_origem?.name || (m.area_origen_id ? `#${m.area_origen_id}` : "-");
        const destinoLabel = m.area_destino?.name || (m.area_destino_id ? `#${m.area_destino_id}` : "-");

        movimentacaoList.add({
          ordem: "",
          id: String(m.id),
          ativo: ativoLabel,
          ativo_id: String(m.ativo_id ?? ""),
          user_id: String(m.user_id ?? ""),
          area_origem: origemLabel,
          area_origen_id: String(m.area_origen_id ?? ""),
          area_destino: destinoLabel,
          area_destino_id: String(m.area_destino_id ?? ""),
          data_movimentacao: m.data_movimentacao || "-",
          motivo: m.motivo || "-",
          status: getStatusBadge(m.status),
        });
      });

      movimentacaoList.sort("id", {
        order: "desc",
        sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
      });
      updateOrderNumbers();
    } catch (err) {
      console.error("Erro ao carregar movimentações:", err);
      Swal.fire("Erro", "Não foi possível carregar as movimentações", "error");
    }
  }

  async function openMovimentacaoInModal(id, mode) {
    const res = await fetch(`/movimentacaos/${id}`, {
      headers: { Accept: "application/json" },
      credentials: "same-origin",
    });

    const json = await res.json();
    if (!res.ok) throw new Error(getErrorMessage(json, `HTTP ${res.status}`));

    const movimentacao = json.data;

    currentMovimentacaoData = movimentacao;

    populateForm(movimentacao);
    populateViewPanel(movimentacao);
    clearValidation();
    setModalMode(mode);
  }

  movimentacaoList.on("updated", function (list) {
    updateOrderNumbers();
    const noResult = document.querySelector(".noresult");
    if (noResult) {
      noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
    }
  });

  loadMovimentacoes();

  $("create-btn")?.addEventListener("click", function () {
    resetForm();
  });

  $("ativo-field")?.addEventListener("change", syncFieldsFromAtivo);

  $("edit-from-view-btn")?.addEventListener("click", function () {
    if (!currentMovimentacaoData) return;

    populateForm(currentMovimentacaoData);
    clearValidation();
    setModalMode("edit");
  });

  $("add-btn")?.addEventListener("click", async function (e) {
    e.preventDefault();

    const btn = this;
    const mode = btn.getAttribute("data-mode");
    const id = $("id-field").value;

    if (!validateForm()) {
      return;
    }

    const payload = {
      ativo_id: Number($("ativo-field").value),
      user_id: Number($("responsavel-field").value),
      area_origen_id: $("area-origem-field").value ? Number($("area-origem-field").value) : null,
      area_destino_id: $("area-destino-field").value ? Number($("area-destino-field").value) : null,
      data_movimentacao: $("data-movimentacao-field").value.trim(),
      motivo: $("motivo-field").value.trim() || null,
      status: $("status-field").value,
    };

    const url = mode === "edit" ? `/movimentacaos/${id}` : "/movimentacaos";
    const method = mode === "edit" ? "PUT" : "POST";

    const originalText = btn.innerText;
    btn.innerText = "Processando...";
    btn.disabled = true;

    try {
      const response = await fetch(url, {
        method,
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest",
        },
        body: JSON.stringify(payload),
      });

      const data = await response.json();
      if (!response.ok) throw new Error(getErrorMessage(data, `Erro ${response.status}`));

      await loadMovimentacoes();

      const modalEl = $("showModal");
      const modalInstance = window.bootstrap?.Modal.getInstance(modalEl);
      modalInstance?.hide();

      resetForm();

      Swal.fire({
        icon: "success",
        title: "Sucesso!",
        text: data.message,
        timer: 1500,
        showConfirmButton: false,
      });
    } catch (error) {
      Swal.fire("Erro", error.message || "Operação falhou", "error");
    } finally {
      btn.innerText = originalText;
      btn.disabled = false;
    }
  });

  document.addEventListener("click", async function (e) {
    const editBtn = e.target.closest(".edit-item-btn");
    if (!editBtn) return;

    const row = editBtn.closest("tr");
    const id = row?.querySelector(".id")?.textContent?.trim();
    if (!id) return;

    try {
      await openMovimentacaoInModal(id, "edit");
    } catch (err) {
      console.error(err);
      Swal.fire("Erro", err.message || "Não foi possível carregar a movimentação", "error");
    }
  });

  document.addEventListener("click", async function (e) {
    const viewBtn = e.target.closest(".view-item-btn");
    if (!viewBtn) return;

    const row = viewBtn.closest("tr");
    const id = row?.querySelector(".id")?.textContent?.trim();
    if (!id) return;

    try {
      await openMovimentacaoInModal(id, "view");
    } catch (err) {
      console.error(err);
      Swal.fire("Erro", err.message || "Não foi possível visualizar a movimentação", "error");
    }
  });

  document.addEventListener("click", function (e) {
    const removeBtn = e.target.closest(".remove-item-btn");
    if (!removeBtn) return;

    const row = removeBtn.closest("tr");
    deleteMovimentacaoId = row?.querySelector(".id")?.textContent?.trim() || null;
  });

  $("delete-record")?.addEventListener("click", async function (e) {
    e.preventDefault();

    if (!deleteMovimentacaoId) {
      Swal.fire("Erro", "ID não encontrado!", "error");
      return;
    }

    const btn = this;
    btn.disabled = true;

    try {
      const response = await fetch(`/movimentacaos/${deleteMovimentacaoId}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest"
        }
      });

      const data = await response.json();
      if (!response.ok) throw new Error(getErrorMessage(data, "Erro ao remover"));

      movimentacaoList.remove("id", deleteMovimentacaoId);
      $("btn-close")?.click();
      deleteMovimentacaoId = null;
      await loadMovimentacoes();

      Swal.fire({
        icon: "success",
        title: "Removido!",
        text: data.message,
        timer: 1500,
        showConfirmButton: false,
      });
    } catch (error) {
      Swal.fire("Erro", error.message || "Falha ao remover", "error");
    } finally {
      btn.disabled = false;
    }
  });

  $("showModal")?.addEventListener("hidden.bs.modal", function () {
    resetForm();
  });
});
