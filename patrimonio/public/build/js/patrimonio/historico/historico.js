document.addEventListener("DOMContentLoaded", function () {
    if (typeof List === "undefined") return;

    const historicoList = new List("historicoList", {
        valueNames: [
            "ordem-col",
            "id",
            "ativo",
            "tipo",
            "tecnico",
            "data_conclusao",
            "custo",
            "status",
            "action",
        ],
        page: 10,
        pagination: true,
    });

    const modalElement = document.getElementById("showModalHistorico");
    const modalInstance = modalElement && window.bootstrap ? new bootstrap.Modal(modalElement) : null;

    function escapeHtml(value = "") {
        return String(value)
            .replaceAll("&", "&amp;")
            .replaceAll("<", "&lt;")
            .replaceAll(">", "&gt;")
            .replaceAll('"', "&quot;")
            .replaceAll("'", "&#039;");
    }

    function kz(value) {
        return Number(value || 0).toLocaleString("pt-AO", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }) + " Kz";
    }

    function dateFmt(value) {
        if (!value) return "-";

        if (typeof value === "string" && value.includes("-")) {
            const parts = value.split("T")[0].split("-");
            if (parts.length === 3) {
                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
        }

        const date = new Date(value);
        return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString("pt-PT");
    }

    function setText(id, value, fallback = "-") {
        const el = document.getElementById(id);
        if (!el) return;
        const finalValue = value && String(value).trim() !== "" ? value : fallback;
        el.textContent = finalValue;
    }

    function setHTML(id, html) {
        const el = document.getElementById(id);
        if (!el) return;
        el.innerHTML = html;
    }

    function resolveAssetImage(path) {
        if (!path) return "/build/images/placeholder.png";
        if (/^https?:\/\//i.test(path) || path.startsWith("/")) return path;
        return `/storage/${path}`;
    }

    function getStatusBadge(status, large = false) {
        const config = {
            Concluida: { className: "success", label: "Concluída" },
            Pendente: { className: "warning", label: "Pendente" },
            "Em Andamento": { className: "info", label: "Em Andamento" },
            Vencida: { className: "danger", label: "Vencida" },
        };

        const item = config[status] || {
            className: "secondary",
            label: status || "N/A",
        };

        return `<span class="badge bg-${item.className} ${large ? "fs-6 px-3 py-2" : ""}">${escapeHtml(item.label)}</span>`;
    }

    function renumber() {
        historicoList.visibleItems.forEach((item) => {
            const cell = item.elm?.querySelector(".ordem-col");
            if (!cell) return;
            cell.textContent = historicoList.matchingItems.indexOf(item) + 1;
        });
    }

    function populateViewPanel(data) {
        const ativoLabel = data?.ativo
            ? `${data.ativo.etiqueta ?? ""} - ${data.ativo.descricao ?? ""}`.trim()
            : "-";

        const imageEl = document.getElementById("view-historico-image");
        if (imageEl) {
            imageEl.src = resolveAssetImage(data?.ativo?.arquivo_fotografico);
            imageEl.alt = ativoLabel || "Imagem do activo";
        }

        setText("view-historico-codigo", `HIST-${String(data?.id ?? 0).padStart(4, "0")}`, "HIST-0000");
        setText("view-historico-ativo-resumo", ativoLabel, "Activo não informado");
        setHTML("view-historico-status-badge", getStatusBadge(data?.status, true));
        setText("view-historico-etiqueta", data?.ativo?.etiqueta || "-");
        setText("view-historico-descricao-ativo", data?.ativo?.descricao || "-");
        setText("view-historico-id", `#${data?.id ?? "-"}`);
        setText("view-historico-ativo", ativoLabel);
        setText("view-historico-area", data?.area?.name || "-");
        setText("view-historico-tecnico", data?.tecnico?.name || "-");
        setText("view-historico-tipo", data?.tipo_manutencao || "-");
        setText("view-historico-frequencia", data?.frequencia || "Não definida");
        setText("view-historico-data-programada", dateFmt(data?.data_programada));
        setText("view-historico-data-proxima", dateFmt(data?.data_proxima));
        setText("view-historico-data-conclusao", dateFmt(data?.data_conclusao));
        setText("view-historico-custo", kz(data?.custo || 0));
        setText("view-historico-descricao", data?.descricao || "Sem descrição informada.");
    }

    async function openHistorico(id) {
        const response = await fetch(`/historicos/${id}`, {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
        });

        const json = await response.json();
        if (!response.ok) {
            throw new Error(json?.message || `HTTP ${response.status}`);
        }

        populateViewPanel(json?.data || {});
        modalInstance?.show();
    }

    fetch("/historicos", { headers: { Accept: "application/json" }, credentials: "same-origin" })
        .then((res) => res.json())
        .then((response) => {
            historicoList.clear();

            (response.historicos || []).forEach((item, index) => {
                historicoList.add({
                    "ordem-col": String(index + 1),
                    id: String(item.id),
                    ativo: item.ativo
                        ? `${item.ativo.etiqueta || ""} - ${item.ativo.descricao || ""}`.trim()
                        : "-",
                    tipo: item.tipo_manutencao || "-",
                    tecnico: item.tecnico?.name || "-",
                    data_conclusao: dateFmt(item.data_conclusao),
                    custo: kz(item.custo),
                    status: getStatusBadge(item.status || "Concluida"),
                    action: `
                        <div class="historico-actions">
                            <button class="btn btn-sm btn-success view-item-btn" type="button" title="Visualizar" data-id="${escapeHtml(String(item.id))}">
                                <i class="bx bx-show"></i>
                            </button>
                        </div>
                    `,
                });
            });

            document.getElementById("totalManutencoes").innerText = response.stats?.total_manutencoes || 0;
            document.getElementById("preventivas").innerText = response.stats?.preventivas || 0;
            document.getElementById("corretivas").innerText = response.stats?.corretivas || 0;
            document.getElementById("custosTotais").innerText = kz(response.stats?.custos_totais || 0);
            renumber();
        })
        .catch(() => Swal.fire("Erro", "Não foi possível carregar os históricos", "error"));

    historicoList.on("updated", renumber);

    document.getElementById("historicoTable")?.addEventListener("click", function (event) {
        const button = event.target.closest(".view-item-btn");
        if (!button) return;

        openHistorico(button.dataset.id).catch(() => {
            Swal.fire("Erro", "Não foi possível carregar os detalhes do histórico", "error");
        });
    });
});
