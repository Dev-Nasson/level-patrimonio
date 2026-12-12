document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;
    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const options = {
        valueNames: ["id", "imagem", "etiqueta", "descricao", "categoria", "marca", "area", "responsavel", "estado", "action"],
        page: perPage,
        pagination: true,
    };

    const ativoList = new List("ativoList", options);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    function $(id) { return document.getElementById(id); }
    function setText(id, value) { const el = $(id); if (el) el.innerText = value; }
    function formatKz(value) {
        return Number(value || 0).toLocaleString("pt-AO", { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + " Kz";
    }
    function getStatusBadge(status) {
        const statusClass = status === "Operacional" ? "bg-success" : status === "Inativo" ? "bg-danger" : status === "Em Manutenção" ? "bg-warning text-dark" : "bg-secondary";
        return `<span class="badge ${statusClass}">${status || "N/A"}</span>`;
    }
    function getImagemCell(ativo) {
        const src = ativo.arquivo_fotografico ? `/storage/${ativo.arquivo_fotografico}` : null;
        if (!src) {
            return `<div class="d-flex align-items-center justify-content-center rounded bg-light border" style="width:48px;height:48px;">📷</div>`;
        }
        return `<img src="${src}" alt="${ativo.etiqueta || 'Activo'}" class="rounded border" style="width:48px;height:48px;object-fit:cover;">`;
    }

    function loadAtivos() {
        const params = new URLSearchParams({
            categoria: $("filterCategoria")?.value || "",
            area: $("filterArea")?.value || "",
            marca: $("filterMarca")?.value || "",
            responsavel: $("filterResponsavel")?.value || "",
            estado: $("filterEstado")?.value || "",
            search: $("filterSearch")?.value || "",
        });

        fetch(`/ativos?${params.toString()}`, { headers: { Accept: "application/json" } })
            .then((res) => {
                if (!res.ok) throw new Error("Erro ao carregar activos");
                return res.json();
            })
            .then((response) => {
                ativoList.clear();
                response.ativos.forEach((ativo) => {
                    const routeKey = ativo.route_key || ativo.id;
                    const actions = [];
                    if (window.PatrimonioAcl?.can("ativo.edit")) {
                        actions.push(`<button class="btn btn-sm btn-primary edit-item-btn" data-id="${ativo.id}" data-key="${routeKey}" title="Editar"><i class="bx bx-edit-alt"></i></button>`);
                    }
                    if (window.PatrimonioAcl?.can("ativo.delete")) {
                        actions.push(`<button class="btn btn-sm btn-danger remove-item-btn" data-id="${ativo.id}" data-key="${routeKey}" data-bs-toggle="modal" data-bs-target="#deleteRecordModal" title="Remover"><i class="bx bx-trash"></i></button>`);
                    }
                    if (window.PatrimonioAcl?.can("ativo.view")) {
                        actions.push(`<button class="btn btn-sm btn-success view-item-btn" data-id="${ativo.id}" data-key="${routeKey}" title="Visualizar"><i class="ri-eye-line"></i></button>`);
                    }
                    ativoList.add({
                        id: String(ativo.id),
                        imagem: getImagemCell(ativo),
                        etiqueta: ativo.etiqueta || "-",
                        descricao: ativo.descricao || "-",
                        categoria: ativo.categoria?.name || "-",
                        marca: ativo.marca?.name || "-",
                        area: ativo.area?.name || "-",
                        responsavel: ativo.responsavel?.name || "-",
                        estado: getStatusBadge(ativo.estado),
                        action: actions.join(" "),
                    });
                });
                ativoList.sort("id", { order: "desc" });
                setText("totalAtivos", Number(response.stats.total || 0).toLocaleString());
                setText("valorTotal", formatKz(response.stats.valor_total_atual));
                setText("operacionais", Number(response.stats.operacionais || 0).toLocaleString());
                setText("inativos", Number(response.stats.inativos || 0).toLocaleString());
                setText("valorTotalAtual", formatKz(response.stats.valor_total_atual));
                setText("valorAquisicaoTotal", formatKz(response.stats.valor_total));
                setText("depreciacaoTotal", formatKz(response.stats.depreciacao_total));
                setText("percentDepreciado", Number(response.stats.percent_depreciado || 0).toFixed(2) + "%");
                setText("ativosAmortizados", Number(response.stats.ativos_amortizados || 0).toLocaleString());
            })
            .catch(() => Swal.fire("Erro", "Não foi possível carregar os activos", "error"));
    }

    document.addEventListener("click", function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (editBtn?.dataset.key) window.location.href = `/ativos/${encodeURIComponent(editBtn.dataset.key)}/edit`;
    });
    document.addEventListener("click", function (e) {
        const viewBtn = e.target.closest(".view-item-btn");
        if (viewBtn?.dataset.key) window.location.href = `/ativos/${encodeURIComponent(viewBtn.dataset.key)}`;
    });

    let deleteAtivoId = null;
    let deleteAtivoKey = null;
    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (removeBtn) {
            deleteAtivoId = removeBtn.dataset.id;
            deleteAtivoKey = removeBtn.dataset.key || removeBtn.dataset.id;
        }
    });

    $("delete-record")?.addEventListener("click", async function () {
        if (!deleteAtivoKey) return;
        try {
            const response = await fetch(`/ativos/${encodeURIComponent(deleteAtivoKey)}`, {
                method: "DELETE",
                headers: { "X-CSRF-TOKEN": csrfToken, Accept: "application/json" },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || "Falha ao remover activo");
            ativoList.remove("id", deleteAtivoId);
            bootstrap.Modal.getInstance($("deleteRecordModal"))?.hide();
            deleteAtivoId = null;
            deleteAtivoKey = null;
            Swal.fire({ icon: "success", title: "Removido!", text: data.message, timer: 1500, showConfirmButton: false });
            loadAtivos();
        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao remover activo", "error");
        }
    });

    ["filterCategoria", "filterArea", "filterMarca", "filterResponsavel", "filterEstado"].forEach((id) => $(id)?.addEventListener("change", loadAtivos));
    const searchInput = $("filterSearch");
    if (searchInput) {
        let timeout = null;
        searchInput.addEventListener("keyup", function () {
            clearTimeout(timeout);
            timeout = setTimeout(loadAtivos, 400);
        });
    }

    loadAtivos();
});
