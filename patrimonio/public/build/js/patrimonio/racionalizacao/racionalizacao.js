document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const $ = (id) => document.getElementById(id);
    let CACHE_ATIVOS = [];
    let CACHE_AREAS = [];
    let deleteRacionalizacaoId = null;
    let currentRacionalizacaoData = null;
    const PROPOSTA_MOTIVO_LABEL = {
        Transferir: "Motivo da transferência",
        Substituir: "Motivo da substituição",
        Desativar: "Motivo da desativação",
        Redistribuir: "Motivo da redistribuição",
        "Avaliar a troca": "Motivo da avaliação da troca",
        Disativar: "Motivo da desativação",
        Redistruibuir: "Motivo da redistribuição",
    };

    const options = {

        valueNames: [
            "id",
            "ativo",
            "ativo_id",
            "area",
            "area_id",
            "proposta",
            "estado",
        ],

        page: perPage,
        pagination: true,
    };

    const raciList = new List("racionalizacaoList", options);

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");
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

    function getEstadoBadge(estado, large = false) {
        const config = {
            Aprovada: {
                className: "success",
                label: "Aprovada",
            },
            Rejeitada: {
                className: "danger",
                label: "Rejeitada",
            },
            Pendente: {
                className: "warning text-dark",
                label: "Pendente",
            },
        };

        const item = config[estado] || {
            className: "secondary",
            label: estado || "N/A",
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
        if (el) el.textContent = String(value ?? 0);
    }

    function updateCardsFromResponse(response) {
        if (response?.stats) {
            setCardValue("totalpendentes", response.stats.pendentes ?? 0);
            setCardValue("totalaprovados", response.stats.aprovadas ?? 0);
            setCardValue("totalrejeitados", response.stats.rejeitadas ?? 0);
            return;
        }

        if (Array.isArray(response?.racionalizacoes)) {
            const list = response.racionalizacoes;
            setCardValue(
                "totalpendentes",
                list.filter((r) => r?.estado === "Pendente").length,
            );
            setCardValue(
                "totalaprovados",
                list.filter((r) => r?.estado === "Aprovada").length,
            );
            setCardValue(
                "totalrejeitados",
                list.filter((r) => r?.estado === "Rejeitada").length,
            );
        }
    }

    function clearValidation() {
        $("racionalizacaoForm")?.classList.remove("was-validated");
    }

    function setFieldsDisabled(disabled) {
        [
            "ativo-field",
            "area-field",
            "proposta-field",
            "motivo-field",
            "estado-field",
        ].forEach((fieldId) => {
            const field = $(fieldId);
            if (field) field.disabled = disabled;
            refreshSelect2(`#${fieldId}`);
        });
    }

    function setText(id, value, fallback = "-") {
        const el = $(id);
        if (!el) return;
        const finalValue =
            value && String(value).trim() !== "" ? value : fallback;
        el.textContent = finalValue;
    }

    function syncMotivoField() {
        const proposta = $("proposta-field")?.value?.trim() || "";
        const wrapper = $("motivo-field-wrapper");
        const label = $("motivo-label");
        const field = $("motivo-field");
        if (!wrapper || !label || !field) return;

        const labelText = PROPOSTA_MOTIVO_LABEL[proposta] || "";
        const showField = labelText !== "";

        wrapper.classList.toggle("d-none", !showField);
        label.textContent = showField
            ? `${labelText} *`
            : "Motivo da racionalização *";
        field.required = showField;

        if (!showField) {
            field.value = "";
        }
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

    function getAreaLabel(data) {
        if (data?.area) {
            return `${data.area.name ?? ""}`.trim();
        }
        return String(data?.area_id || "-");
    }

    function buildResumoEstrategico(data) {
        
        const ativo = getAtivoLabel(data);
        const area = getAreaLabel(data);
        const proposta = data?.proposta || "proposta não informada";
        const motivo = data?.motivo || "motivo não informado";
        const estado = data?.estado || "estado não informado";
        return `O activo ${ativo} está associado à área ${area}, com proposta de ${proposta.toLowerCase()}, motivo "${motivo}" e estado atual ${estado.toLowerCase()}.`;
    }

    function populateViewPanel(data) {
        const ativoLabel = getAtivoLabel(data);
        const areaLabel = getAreaLabel(data);
        setText("view-id", `#${data?.id ?? "-"}`);
        setText("view-estado-texto", data?.estado || "-");
        setText("view-ativo-resumo", ativoLabel);
        setText("view-ativo", ativoLabel);
        setText("view-area", areaLabel);
        setText("view-proposta", data?.proposta || "-");
        setText("view-motivo", data?.motivo || "-");
        setText("view-resumo-estrategico", buildResumoEstrategico(data));
        setHTML("view-estado-badge", getEstadoBadge(data?.estado, true));
    }

    function togglePanels(mode) {
        const isView = mode === "view";
        $("racionalizacao-view-panel")?.classList.toggle("d-none", !isView);
        $("racionalizacao-form-panel")?.classList.toggle("d-none", isView);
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
                ? "Detalhes da racionalização"
                : mode === "edit"
                  ? "Editar racionalização"
                  : "Adicionar racionalização";

        $("modal-subtitle").innerText =
            mode === "view"
                ? "Visualização executiva da racionalização do activo"
                : mode === "edit"
                  ? "Atualize os dados da racionalização selecionada"
                  : "Preencha os dados para registrar a racionalização do activo";
    }

    function populateForm(data) {
        $("id-field").value = data?.id ?? "";

        window.PatrimonioSelect2?.setValue($("ativo-field"), data?.ativo_id ? {
            id: data.ativo_id,
            text: data.ativo
                ? `${data.ativo.etiqueta ?? ""} - ${data.ativo.descricao ?? ""}`.trim()
                : String(data.ativo_id),
        } : null);
        window.PatrimonioSelect2?.setValue($("area-field"), data?.area_id ? {
            id: data.area_id,
            text: data.area?.name || String(data.area_id),
        } : null);
        $("proposta-field").value = data?.proposta || "";
        $("motivo-field").value = data?.motivo || "";
        $("estado-field").value = data?.estado || "Pendente";
        syncMotivoField();
    }

    function resetForm() {
        currentRacionalizacaoData = null;

        $("racionalizacaoForm")?.reset();
        $("id-field").value = "";

        window.PatrimonioSelect2?.clear($("ativo-field"));
        window.PatrimonioSelect2?.clear($("area-field"));
        $("motivo-field").value = "";
        $("estado-field").value = "Pendente";
        syncMotivoField();

        clearValidation();
        setModalMode("add");
    }

    async function loadRacionalizacoes() {
        try {
            const res = await fetch("/racionalizacaos", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const response = await res.json();

            updateCardsFromResponse(response);
            raciList.clear();

            if (!Array.isArray(response.racionalizacoes)) return;

            response.racionalizacoes.forEach((r) => {
                const ativoLabel = r.ativo
                    ? `${r.ativo.etiqueta ?? ""} - ${r.ativo.descricao ?? ""}`.trim()
                    : String(r.ativo_id || "-");

                const areaLabel = r.area
                    ? `${r.area.name ?? ""}`.trim()
                    : String(r.area_id || "-");

                raciList.add({
                    id: String(r.id),
                    ativo: ativoLabel,
                    ativo_id: String(r.ativo_id ?? ""),
                    area: areaLabel,
                    area_id: String(r.area_id ?? ""),
                    proposta: r.proposta || "-",
                    estado: getEstadoBadge(r.estado),
                });
            });

            raciList.sort("id", {
                order: "desc",
                sortFunction: (a, b) =>
                    Number(b.values().id) - Number(a.values().id),
            });
        } catch (err) {
            console.error("Erro ao carregar racionalizações:", err);
            Swal.fire(
                "Erro",
                "Não foi possível carregar as racionalizações",
                "error",
            );
        }
    }

    async function openRacionalizacaoInModal(id, mode) {
        const res = await fetch(`/racionalizacaos/${id}`, {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const json = await res.json();
        const racionalizacao = json.data;

        currentRacionalizacaoData = racionalizacao;

        populateForm(racionalizacao);
        populateViewPanel(racionalizacao);
        clearValidation();
        setModalMode(mode);
    }

    loadRacionalizacoes();

    $("create-btn")?.addEventListener("click", function () {
        resetForm();
    });

    $("proposta-field")?.addEventListener("change", function () {
        syncMotivoField();
    });

    $("edit-from-view-btn")?.addEventListener("click", function () {
        if (!currentRacionalizacaoData) return;

        populateForm(currentRacionalizacaoData);
        clearValidation();
        setModalMode("edit");
    });

    $("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const formEl = $("racionalizacaoForm");
        if (formEl && !formEl.checkValidity()) {
            formEl.classList.add("was-validated");
            return;
        }

        const btn = this;
        const mode = btn.getAttribute("data-mode");
        const id = $("id-field")?.value;

        const payload = {
            ativo_id: Number($("ativo-field")?.value),
            area_id: Number($("area-field")?.value),
            proposta: $("proposta-field")?.value?.trim() || "",
            motivo: $("motivo-field")?.value?.trim() || "",
            estado: $("estado-field")?.value,
        };

        const url =
            mode === "edit" ? `/racionalizacaos/${id}` : "/racionalizacaos";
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
            if (!response.ok)
                throw new Error(data.message || `Erro ${response.status}`);

            await loadRacionalizacoes();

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
            await openRacionalizacaoInModal(id, "edit");
        } catch (err) {
            console.error(err);
            Swal.fire(
                "Erro",
                "Não foi possível carregar a racionalização",
                "error",
            );
        }
    });

    document.addEventListener("click", async function (e) {
        const viewBtn = e.target.closest(".view-item-btn");
        if (!viewBtn) return;

        const row = viewBtn.closest("tr");
        const id = row?.querySelector(".id")?.textContent?.trim();
        if (!id) return;

        try {
            await openRacionalizacaoInModal(id, "view");
        } catch (err) {
            console.error(err);
            Swal.fire(
                "Erro",
                "Não foi possível visualizar a racionalização",
                "error",
            );
        }
    });

    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (!removeBtn) return;

        const row = removeBtn.closest("tr");
        deleteRacionalizacaoId =
            row?.querySelector(".id")?.textContent?.trim() || null;
    });

    $("delete-record")?.addEventListener("click", async function (e) {
        e.preventDefault();

        if (!deleteRacionalizacaoId) {
            Swal.fire("Erro", "ID não encontrado!", "error");
            return;
        }

        const btn = this;
        btn.disabled = true;

        try {
            const response = await fetch(
                `/racionalizacaos/${deleteRacionalizacaoId}`,
                {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                },
            );

            const data = await response.json();
            if (!response.ok)
                throw new Error(data.message || "Erro ao remover");

            raciList.remove("id", deleteRacionalizacaoId);
            $("btn-close")?.click();
            deleteRacionalizacaoId = null;
            await loadRacionalizacoes();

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
