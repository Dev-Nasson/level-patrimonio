document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const $ = (id) => document.getElementById(id);
    let CACHE_ATIVOS = [];
    let CACHE_AREAS = [];
    let CACHE_USERS = [];
    let deleteProgramaId = null;
    let currentProgramaData = null;

    const options = {
        valueNames: [
            "ordem",
            "id",
            "ativo",
            "ativo_id",
            "area",
            "area_id",
            "tecnico",
            "user_id",
            "tipo_manutencao",
            "prioridade",
            "data_programada",
            "data_proxima",
            "data_conclusao",
            "data_conclusao_display",
            "custo",
            "custo_display",
            "frequencia",
            "descricao",
            "status",
        ],
        page: perPage,
        pagination: true,
    };

    const programaList = new List("programaList", options);

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");
    if (!csrfToken) {
        console.error("CSRF token não encontrado!");
        return;
    }

    function updateOrderNumbers() {
        programaList.visibleItems.forEach((item) => {
            const ordemCell = item.elm?.querySelector(".ordem");
            if (!ordemCell) return;
            ordemCell.textContent = programaList.matchingItems.indexOf(item) + 1;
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

    function stripHtml(html) {
        return String(html || "")
            .replace(/<[^>]*>/g, "")
            .trim();
    }

    function formatDateBR(dateString) {
        if (!dateString || dateString === "-") return "-";

        if (dateString.includes("-")) {
            const parts = dateString.split("-");
            if (parts.length >= 3) {
                return `${parts[2].slice(0, 2)}/${parts[1]}/${parts[0]}`;
            }
        }

        return dateString;
    }

    function formatCurrency(value) {
        const number = Number(value || 0);
        return `${number.toLocaleString("pt-PT", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        })} Kz`;
    }

    function getStatusBadge(status, large = false) {
        const config = {
            Pendente: { className: "warning", label: "Pendente" },
            "Em Andamento": { className: "info", label: "Em Andamento" },
            Concluida: { className: "success", label: "Concluida" },
            Vencida: { className: "danger", label: "Vencida" },
        };

        const item = config[status] || {
            className: "secondary",
            label: status || "N/A",
        };

        return `<span class="badge bg-${item.className} ${large ? "fs-6 px-3 py-2" : ""}">${escapeHtml(item.label)}</span>`;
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
        window.resetPatrimonioValidation?.($("programaForm"));
        $("programaForm")?.classList.remove("was-validated");
    }

    function validateForm() {
        if (window.validatePatrimonioForm) {
            return window.validatePatrimonioForm($("programaForm"));
        }

        const form = $("programaForm");
        const valid = form.checkValidity();
        form.classList.add("was-validated");
        return valid;
    }

    function setFieldsDisabled(disabled) {
        [
            "ativo-field",
            "area-field",
            "user-field",
            "data_programada-field",
            "data_conclusao-field",
            "data_proxima-field",
            "custo-field",
            "prioridade-field",
            "frequencia-field",
            "tipo-field",
            "status-field",
            "descricao-field",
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

    function resolveAssetImage(path) {
        if (!path) return "/build/images/placeholder.png";
        if (/^https?:\/\//i.test(path) || path.startsWith("/")) return path;
        return `/storage/${path}`;
    }

    function populateViewPanel(data) {
        const ativoLabel = getAtivoLabel(data);
        const areaLabel = data?.area?.name || (data?.area_id ? `#${data.area_id}` : "-");
        const userLabel = data?.tecnico?.name || (data?.user_id ? `#${data.user_id}` : "-");
        const imageEl = $("view-ativo-image");

        if (imageEl) {
            imageEl.src = resolveAssetImage(data?.ativo?.arquivo_fotografico);
            imageEl.alt = ativoLabel || "Imagem do activo";
        }

        setText("view-codigo", `PROG-${String(data?.id ?? 0).padStart(4, "0")}`, "PROG-0000");
        setText("view-ativo-resumo", ativoLabel, "Activo não informado");
        setHTML("view-status-badge", getStatusBadge(data?.status, true));
        setText("view-ativo-etiqueta", data?.ativo?.etiqueta || "-");
        setText("view-ativo-descricao", data?.ativo?.descricao || "-");
        setText("view-ativo", ativoLabel);
        setText("view-area", areaLabel);
        setText("view-responsavel", userLabel);
        setText("view-tipo", data?.tipo_manutencao || "-");
        setText("view-prioridade", data?.prioridade || "-");
        setText("view-frequencia", data?.frequencia || "Não definida");
        setText("view-data-programada", formatDateBR(data?.data_programada));
        setText("view-data-proxima", formatDateBR(data?.data_proxima));
        setText("view-data-conclusao", formatDateBR(data?.data_conclusao));
        setText("view-custo", formatCurrency(data?.custo || 0));
        setText("view-descricao", data?.descricao || "Sem descrição informada.");
    }

    function togglePanels(mode) {
        const isView = mode === "view";

        $("programa-view-panel")?.classList.toggle("d-none", !isView);
        $("programa-form-panel")?.classList.toggle("d-none", isView);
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
                ? "Detalhes do programa"
                : mode === "edit"
                  ? "Editar programa"
                  : "Adicionar programa";

        $("modal-subtitle").innerText =
            mode === "view"
                ? "Visualização detalhada da manutenção programada do activo."
                : mode === "edit"
                  ? "Atualize os dados da manutenção programada selecionada."
                  : "Preencha os dados para registrar a manutenção programada do activo.";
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
        window.PatrimonioSelect2?.setValue($("user-field"), data?.user_id ? {
            id: data.user_id,
            text: data.tecnico?.name || String(data.user_id),
        } : null);

        $("tipo-field").value = data?.tipo_manutencao || "Preventiva";
        $("prioridade-field").value = data?.prioridade || "Media";
        $("data_programada-field").value = data?.data_programada && data.data_programada !== "-" ? data.data_programada : "";
        $("data_proxima-field").value = data?.data_proxima && data.data_proxima !== "-" ? data.data_proxima : "";
        $("data_conclusao-field").value = data?.data_conclusao && data.data_conclusao !== "-" ? data.data_conclusao : "";
        $("custo-field").value = data?.custo ? Number(data.custo) : "";
        $("frequencia-field").value = data?.frequencia && data.frequencia !== "-" ? data.frequencia : "";
        $("descricao-field").value = data?.descricao || "";
        $("status-field").value = data?.status || "Pendente";

        ["tipo-field", "prioridade-field", "frequencia-field", "status-field"].forEach((id) => refreshSelect2(`#${id}`));
    }

    function resetForm() {
        currentProgramaData = null;

        $("programaForm")?.reset();
        $("id-field").value = "";

        window.PatrimonioSelect2?.clear($("ativo-field"));
        window.PatrimonioSelect2?.clear($("area-field"));
        window.PatrimonioSelect2?.clear($("user-field"));

        $("tipo-field").value = "Preventiva";
        $("prioridade-field").value = "Media";
        $("status-field").value = "Pendente";
        ["tipo-field", "prioridade-field", "status-field", "frequencia-field"].forEach((id) => refreshSelect2(`#${id}`));

        clearValidation();
        setModalMode("add");
    }

    function setKpi(id, val) {
        const el = $(id);
        if (el) el.textContent = String(val ?? 0);
    }

    function updateKpis(stats) {
        if (!stats) return;
        setKpi("totalProgramadas", stats.total_programadas);
        setKpi("pendentes", stats.pendentes);
        setKpi("emAndamento", stats.em_andamento);
        setKpi("concluidas", stats.concluidas);
        setKpi("vencidas", stats.vencidas);
    }

    async function loadProgramas() {
        try {
            const res = await fetch("/programas", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const response = await res.json();

            updateKpis(response.stats);

            CACHE_ATIVOS = Array.isArray(response.ativos) ? response.ativos : [];
            CACHE_AREAS = Array.isArray(response.areas) ? response.areas : [];
            CACHE_USERS = Array.isArray(response.users) ? response.users : [];

            fillSelect("filterAtivo", CACHE_ATIVOS, (a) => `${a.etiqueta ?? ""} - ${a.descricao ?? ""}`.trim(), "", "Todos");
            fillSelect("filterArea", CACHE_AREAS, (a) => `${a.name ?? ""}`.trim(), "", "Todas");
            fillSelect("filterResponsavel", CACHE_USERS, (u) => `${u.name ?? ""}`.trim(), "", "Todos");

            programaList.clear();

            if (!Array.isArray(response.programas)) return;

            response.programas.forEach((p) => {
                const ativoLabel = p.ativo
                    ? `${p.ativo.etiqueta ?? ""} - ${p.ativo.descricao ?? ""}`.trim()
                    : String(p.ativo_id || "-");
                const areaLabel = p.area ? String(p.area.name || "-") : String(p.area_id || "-");
                const userLabel = p.tecnico ? String(p.tecnico.name || "-") : String(p.user_id || "-");

                programaList.add({
                    ordem: "",
                    id: String(p.id),
                    ativo: ativoLabel,
                    ativo_id: String(p.ativo_id ?? ""),
                    area: areaLabel,
                    area_id: String(p.area_id ?? ""),
                    tecnico: userLabel,
                    user_id: String(p.user_id ?? ""),
                    tipo_manutencao: p.tipo_manutencao || "-",
                    prioridade: p.prioridade || "-",
                    data_programada: p.data_programada || "-",
                    data_proxima: p.data_proxima || "-",
                    data_conclusao: p.data_conclusao || "-",
                    data_conclusao_display: formatDateBR(p.data_conclusao),
                    custo: p.custo ? String(p.custo) : "0",
                    custo_display: formatCurrency(p.custo || 0),
                    frequencia: p.frequencia || "-",
                    descricao: p.descricao || "",
                    status: getStatusBadge(p.status),
                });
            });

            programaList.sort("id", {
                order: "desc",
                sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
            });
            applyFilters();
        } catch (err) {
            console.error("Erro ao carregar programas:", err);
            Swal.fire("Erro", "Não foi possível carregar os programas", "error");
        }
    }

    function applyFilters() {
        const fAtivo = $("filterAtivo")?.value || "";
        const fArea = $("filterArea")?.value || "";
        const fPrioridade = $("filterPrioridade")?.value || "";
        const fStatus = $("filterStatus")?.value || "";
        const fResp = $("filterResponsavel")?.value || "";

        programaList.filter((item) => {
            const v = item.values();

            const okAtivo = !fAtivo || String(v.ativo_id) === String(fAtivo);
            const okArea = !fArea || String(v.area_id) === String(fArea);
            const okPrio = !fPrioridade || String(v.prioridade) === String(fPrioridade);
            const okResp = !fResp || String(v.user_id) === String(fResp);
            const st = stripHtml(v.status);
            const okStatus = !fStatus || st === fStatus;

            return okAtivo && okArea && okPrio && okStatus && okResp;
        });
    }

    async function openProgramaInModal(id, mode) {
        const res = await fetch(`/programas/${id}`, {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
        });

        const json = await res.json();
        if (!res.ok) throw new Error(getErrorMessage(json, `HTTP ${res.status}`));

        const programa = json.data;
        currentProgramaData = programa;

        populateForm(programa);
        populateViewPanel(programa);
        clearValidation();
        setModalMode(mode);
    }

    programaList.on("updated", function (list) {
        updateOrderNumbers();
        const noResult = document.querySelector(".noresult");
        if (noResult) {
            noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
        }
    });

    loadProgramas();

    ["filterAtivo", "filterArea", "filterPrioridade", "filterStatus", "filterResponsavel"].forEach((id) => {
        $(id)?.addEventListener("change", applyFilters);
    });

    $("create-btn")?.addEventListener("click", function () {
        resetForm();
    });

    $("edit-from-view-btn")?.addEventListener("click", function () {
        if (!currentProgramaData) return;
        populateForm(currentProgramaData);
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
            ativo_id: $("ativo-field").value ? Number($("ativo-field").value) : null,
            area_id: $("area-field").value ? Number($("area-field").value) : null,
            user_id: $("user-field").value ? Number($("user-field").value) : null,
            tipo_manutencao: $("tipo-field").value.trim(),
            prioridade: $("prioridade-field").value,
            data_programada: $("data_programada-field").value.trim(),
            data_proxima: $("data_proxima-field").value || null,
            data_conclusao: $("data_conclusao-field").value || null,
            custo: $("custo-field").value || 0,
            frequencia: $("frequencia-field").value || null,
            descricao: $("descricao-field").value.trim() || null,
            status: $("status-field").value,
        };

        const url = mode === "edit" ? `/programas/${id}` : "/programas";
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

            await loadProgramas();

            const modalEl = $("showModalprograma");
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
        const viewBtn = e.target.closest(".view-item-btn");
        if (!viewBtn) return;

        const row = viewBtn.closest("tr");
        const id = row?.querySelector(".id")?.textContent?.trim();
        if (!id) return;

        try {
            await openProgramaInModal(id, "view");
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível visualizar o programa", "error");
        }
    });

    document.addEventListener("click", async function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        const id = row?.querySelector(".id")?.textContent?.trim();
        if (!id) return;

        try {
            await openProgramaInModal(id, "edit");
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", err.message || "Não foi possível carregar o programa", "error");
        }
    });

    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (!removeBtn) return;

        const row = removeBtn.closest("tr");
        deleteProgramaId = row?.querySelector(".id")?.textContent?.trim() || null;
    });

    $("delete-record")?.addEventListener("click", async function (e) {
        e.preventDefault();

        if (!deleteProgramaId) {
            Swal.fire("Erro", "ID não encontrado!", "error");
            return;
        }

        const btn = this;
        btn.disabled = true;

        try {
            const response = await fetch(`/programas/${deleteProgramaId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
            });

            const data = await response.json();
            if (!response.ok) throw new Error(getErrorMessage(data, "Erro ao remover"));

            $("btn-close")?.click();
            deleteProgramaId = null;

            await loadProgramas();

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
});
