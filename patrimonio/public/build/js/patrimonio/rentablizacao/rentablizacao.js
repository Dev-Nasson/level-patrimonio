document.addEventListener("DOMContentLoaded", function () {
  const perPage = 5;

  if (typeof List === "undefined") {
    console.error("List.js não está carregado!");
    return;
  }

  const $ = (id) => document.getElementById(id);
  let CACHE_ATIVOS = [];
  let deleteRentabilizacaoId = null;
  let currentRentabilizacaoData = null;

  const options = {
    valueNames: [
      "id",
      "ativo",
      "ativo_id",
      "tipo_rentabilizacao",
      "receita_estimada",
      "custos_associados",
      "resultado_liquido",
      "roi_calculado",
      "periodo",
      "status"
    ],
    page: perPage,
    pagination: true,
  };

  const rentList = new List("rentabilizacaoList", options);
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
  const STATUS_RENTAVEL = "Rentável";
  const STATUS_NAO_RENTAVEL = "Não rentável";
  const STATUS_AUXILIAR = "Auxiliar";

  if (!csrfToken) {
    console.error("CSRF token não encontrado!");
    return;
  }

  function escapeHtml(value = "") {
    return String(value)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function stripHtml(value = "") {
    const element = document.createElement("div");
    element.innerHTML = String(value);
    return element.textContent?.trim() || "";
  }

  function normalizeStatus(status) {
    const value = String(status || "").trim();

    if (!value) return STATUS_NAO_RENTAVEL;

    const key = value
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .replace(/[_-]/g, " ")
      .replace(/\s+/g, " ")
      .trim()
      .toLowerCase();

    if (["rentavel", "active", "activo", "concluido"].includes(key)) {
      return STATUS_RENTAVEL;
    }

    if (["nao rentavel", "block", "em analise", "inativo", "inactivo"].includes(key)) {
      return STATUS_NAO_RENTAVEL;
    }

    if (key === "auxiliar") {
      return STATUS_AUXILIAR;
    }

    return value;
  }

  function isRentavelStatus(status) {
    return normalizeStatus(status) === STATUS_RENTAVEL;
  }

  function getStatusBadge(status, large = false) {
    const normalizedStatus = normalizeStatus(status);

    const config = {
      [STATUS_RENTAVEL]: { className: "success", label: STATUS_RENTAVEL },
      [STATUS_NAO_RENTAVEL]: { className: "danger", label: STATUS_NAO_RENTAVEL },
      [STATUS_AUXILIAR]: { className: "info", label: STATUS_AUXILIAR }
    };

    const item = config[normalizedStatus] || {
      className: "secondary",
      label: normalizedStatus || "N/A"
    };

    return `
      <span class="badge bg-${item.className} ${large ? "fs-6 px-3 py-2" : ""}">
        ${escapeHtml(item.label)}
      </span>
    `;
  }

  function refreshSelect2(selector) {
    if (window.jQuery && jQuery.fn && jQuery.fn.select2) {
      try {
        jQuery(selector).trigger("change.select2");
      } catch (e) {}
    }
  }

  function fillSelect(selectId, items, labelFn, selectedValue = "") {
    const sel = $(selectId);
    if (!sel) return;

    sel.innerHTML = `<option value="">-- Selecione --</option>`;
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

  function setCardValue(id, value) {
    const el = $(id);
    if (el) el.textContent = value;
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

  function toNumber(value) {
    if (value == null || value === "") return 0;
    if (typeof value === "number") return value;

    let v = String(value).toLowerCase();
    v = v.replace(/kwzs|kwz|kz/g, "").replace(/\s/g, "");
    v = v.replace(/[^0-9\.,-]/g, "");

    if (v.includes(".") && v.includes(",")) {
      v = v.replace(/\./g, "").replace(",", ".");
    } else if (v.includes(",")) {
      v = v.replace(",", ".");
    }

    const num = Number(v);
    return Number.isFinite(num) ? num : 0;
  }

  function formatKz(value) {
    const num = toNumber(value);
    return `${new Intl.NumberFormat("pt-PT", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(num)} Kz`;
  }

  function formatPercent(value) {
    const num = toNumber(value);
    return `${new Intl.NumberFormat("pt-PT", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(num)}%`;
  }

  function calculateRentabilidade(receita, custos) {
    const receitaNum = toNumber(receita);
    const custosNum = toNumber(custos);
    const resultadoLiquido = receitaNum - custosNum;
    const roi = custosNum > 0 ? (resultadoLiquido / custosNum) * 100 : 0;

    return {
      receita: receitaNum,
      custos: custosNum,
      resultadoLiquido,
      roi,
    };
  }

  function updateCalculatedFields() {
    const { resultadoLiquido, roi } = calculateRentabilidade(
      $("receita-field")?.value,
      $("custos-field")?.value
    );

    if ($("resultado-field")) {
      $("resultado-field").value = formatKz(resultadoLiquido);
    }

    if ($("roi-field")) {
      $("roi-field").value = formatPercent(roi);
    }
  }

  function updateCardsFromResponse(response) {
    const stats = response?.stats || null;

    if (stats) {
      setCardValue("totalceteitas", formatKz(stats.receita_mensal_total));
      setCardValue("custototal", formatKz(stats.custos_total));
      setCardValue("operacionais", formatKz(stats.resultado_liquido_total));
      setText("roiMedio", `ROI Médio: ${formatPercent(stats.roi_medio)}`);
      return;
    }

    if (Array.isArray(response?.rentabilizacoes)) {
      const base = response.rentabilizacoes.filter((r) => isRentavelStatus(r?.status));
      const receita = base.reduce((acc, r) => acc + toNumber(r?.receita_estimada), 0);
      const custos = base.reduce((acc, r) => acc + toNumber(r?.custos_associados), 0);
      const resultado = base.reduce((acc, r) => acc + toNumber(r?.resultado_liquido), 0);
      const roiMedio = base.length
        ? base.reduce((acc, r) => acc + toNumber(r?.roi_calculado), 0) / base.length
        : 0;

      setCardValue("totalceteitas", formatKz(receita));
      setCardValue("custototal", formatKz(custos));
      setCardValue("operacionais", formatKz(resultado));
      setText("roiMedio", `ROI Médio: ${formatPercent(roiMedio)}`);
    }
  }

  function clearValidation() {
    $("rentabilizacaoForm")?.classList.remove("was-validated");
  }

  function setFieldsDisabled(disabled) {
    [
      "ativo-field",
      "tipo-field",
      "receita-field",
      "custos-field",
      "resultado-field",
      "roi-field",
      "periodo-field",
      "status-field",
      "observacoes-field"
    ].forEach((fieldId) => {
      const field = $(fieldId);
      if (field) field.disabled = disabled;
      refreshSelect2(`#${fieldId}`);
    });
  }

  function getAtivoLabel(data) {
    if (data?.ativo) {
      return `${data.ativo.etiqueta ?? ""} - ${data.ativo.descricao ?? ""}`.trim();
    }
    return String(data?.ativo_id || "-");
  }

  function populateViewPanel(data) {
    const ativoLabel = getAtivoLabel(data);

    setText("view-codigo", `RENT-${String(data?.id ?? "").padStart(4, "0")}`);
    setText("view-id", `#${data?.id ?? "-"}`);
    setText("view-tipo", data?.tipo_rentabilizacao || "-");
    setText("view-periodo", data?.periodo || "-");
    setText("view-ativo-resumo", ativoLabel);
    setText("view-receita", formatKz(data?.receita_estimada));
    setText("view-custos", formatKz(data?.custos_associados));
    setText("view-resultado", formatKz(data?.resultado_liquido));
    setText("view-roi", formatPercent(data?.roi_calculado));
    setText("view-observacoes", data?.observacoes || "Sem observações informadas");
    setHTML("view-status-badge", getStatusBadge(data?.status, true));
  }

  function togglePanels(mode) {
    const isView = mode === "view";

    $("rentabilizacao-view-panel")?.classList.toggle("d-none", !isView);
    $("rentabilizacao-form-panel")?.classList.toggle("d-none", isView);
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
        ? "Detalhes da rentabilização"
        : mode === "edit"
        ? "Editar rentabilização"
        : "Adicionar rentabilização";

    $("modal-subtitle").innerText =
      mode === "view"
        ? "Visualização executiva com resultado líquido e ROI do activo"
        : mode === "edit"
        ? "Atualize os dados e deixe o sistema recalcular o resultado líquido e o ROI"
        : "Preencha os dados para registrar a rentabilização e calcular automaticamente o ROI";
  }

  function populateForm(data) {
    $("id-field").value = data?.id ?? "";

    window.PatrimonioSelect2?.setValue($("ativo-field"), data?.ativo_id ? {
      id: data.ativo_id,
      text: getAtivoLabel(data),
    } : null);

    $("tipo-field").value = data?.tipo_rentabilizacao || "";
    $("receita-field").value = toNumber(data?.receita_estimada).toFixed(2);
    $("custos-field").value = toNumber(data?.custos_associados).toFixed(2);
    $("periodo-field").value = data?.periodo || "";
    $("status-field").value = normalizeStatus(data?.status);
    $("observacoes-field").value = data?.observacoes || "";

    updateCalculatedFields();
  }

  function resetForm() {
    currentRentabilizacaoData = null;
    $("rentabilizacaoForm")?.reset();
    $("id-field").value = "";

    window.PatrimonioSelect2?.clear($("ativo-field"));

    if ($("status-field")) {
      $("status-field").value = STATUS_RENTAVEL;
    }

    clearValidation();
    setModalMode("add");
    updateCalculatedFields();
  }

  async function loadRentabilizacoes() {
    try {
      const res = await fetch("/rentabilizacaos", {
        headers: { Accept: "application/json" },
        credentials: "same-origin",
      });

      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const response = await res.json();

      updateCardsFromResponse(response);
      rentList.clear();

      if (!Array.isArray(response.rentabilizacoes)) return;

      response.rentabilizacoes.forEach((r) => {
        const ativoLabel = r.ativo
          ? `${r.ativo.etiqueta ?? ""} - ${r.ativo.descricao ?? ""}`.trim()
          : String(r.ativo_id || "-");

        rentList.add({
          id: String(r.id),
          ativo: ativoLabel,
          ativo_id: String(r.ativo_id ?? ""),
          tipo_rentabilizacao: r.tipo_rentabilizacao || "-",
          receita_estimada: formatKz(r.receita_estimada),
          custos_associados: formatKz(r.custos_associados),
          resultado_liquido: formatKz(r.resultado_liquido),
          roi_calculado: formatPercent(r.roi_calculado),
          periodo: r.periodo || "-",
          status: getStatusBadge(r.status),
        });
      });

      rentList.sort("id", {
        order: "desc",
        sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
      });
      applyFilters();
    } catch (err) {
      console.error("Erro ao carregar rentabilizações:", err);
      Swal.fire("Erro", "Não foi possível carregar as rentabilizações", "error");
    }
  }

  function applyFilters() {
    const tipo = $("filterTipo")?.value || "";
    const periodo = $("filterPeriodo")?.value || "";
    const status = $("filterStatus")?.value || "";

    rentList.filter((item) => {
      const values = item.values();
      const itemStatus = normalizeStatus(stripHtml(values.status));

      return (!tipo || values.tipo_rentabilizacao === tipo)
        && (!periodo || values.periodo === periodo)
        && (!status || itemStatus === status);
    });
  }

  async function openRentabilizacaoInModal(id, mode) {
    const res = await fetch(`/rentabilizacaos/${id}`, {
      headers: { Accept: "application/json" },
      credentials: "same-origin",
    });

    if (!res.ok) throw new Error(`HTTP ${res.status}`);

    const json = await res.json();
    const rentabilizacao = json.data;

    currentRentabilizacaoData = rentabilizacao;

    populateForm(rentabilizacao);
    populateViewPanel(rentabilizacao);
    clearValidation();
    setModalMode(mode);
  }

  $("receita-field")?.addEventListener("input", updateCalculatedFields);
  $("custos-field")?.addEventListener("input", updateCalculatedFields);

  loadRentabilizacoes();

  ["filterTipo", "filterPeriodo", "filterStatus"].forEach((id) => {
    $(id)?.addEventListener("change", applyFilters);
  });

  $("create-btn")?.addEventListener("click", function () {
    resetForm();
  });

  $("edit-from-view-btn")?.addEventListener("click", function () {
    if (!currentRentabilizacaoData) return;

    populateForm(currentRentabilizacaoData);
    clearValidation();
    setModalMode("edit");
  });

  $("add-btn")?.addEventListener("click", async function (e) {
    e.preventDefault();

    const formEl = $("rentabilizacaoForm");
    if (formEl && !formEl.checkValidity()) {
      formEl.classList.add("was-validated");
      return;
    }

    const btn = this;
    const mode = btn.getAttribute("data-mode");
    const id = $("id-field")?.value;

    const payload = {
      ativo_id: Number($("ativo-field")?.value),
      tipo_rentabilizacao: $("tipo-field")?.value.trim(),
      receita_estimada: $("receita-field")?.value.trim(),
      custos_associados: $("custos-field")?.value.trim(),
      periodo: $("periodo-field")?.value.trim(),
      observacoes: $("observacoes-field")?.value.trim() || null,
      status: $("status-field")?.value,
    };

    const url = mode === "edit" ? `/rentabilizacaos/${id}` : "/rentabilizacaos";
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
      if (!response.ok) {
        const errorMessage = data?.message || Object.values(data?.errors || {}).flat().join("\n") || `Erro ${response.status}`;
        throw new Error(errorMessage);
      }

      await loadRentabilizacoes();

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
      await openRentabilizacaoInModal(id, "edit");
    } catch (err) {
      console.error(err);
      Swal.fire("Erro", "Não foi possível carregar a rentabilização", "error");
    }
  });

  document.addEventListener("click", async function (e) {
    const viewBtn = e.target.closest(".view-item-btn");
    if (!viewBtn) return;

    const row = viewBtn.closest("tr");
    const id = row?.querySelector(".id")?.textContent?.trim();
    if (!id) return;

    try {
      await openRentabilizacaoInModal(id, "view");
    } catch (err) {
      console.error(err);
      Swal.fire("Erro", "Não foi possível visualizar a rentabilização", "error");
    }
  });

  document.addEventListener("click", function (e) {
    const removeBtn = e.target.closest(".remove-item-btn");
    if (!removeBtn) return;

    const row = removeBtn.closest("tr");
    deleteRentabilizacaoId = row?.querySelector(".id")?.textContent?.trim() || null;
  });

  $("delete-record")?.addEventListener("click", async function (e) {
    e.preventDefault();

    if (!deleteRentabilizacaoId) {
      Swal.fire("Erro", "ID não encontrado!", "error");
      return;
    }

    const btn = this;
    btn.disabled = true;

    try {
      const response = await fetch(`/rentabilizacaos/${deleteRentabilizacaoId}`, {
        method: "DELETE",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
          "X-Requested-With": "XMLHttpRequest"
        }
      });

      const data = await response.json();
      if (!response.ok) throw new Error(data.message || "Erro ao remover");

      rentList.remove("id", deleteRentabilizacaoId);
      $("btn-close")?.click();
      deleteRentabilizacaoId = null;
      await loadRentabilizacoes();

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
