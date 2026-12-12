document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;
    const jq = window.jQuery;

    if (typeof List === "undefined") {
        console.error("List.js não está carregado!");
        return;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");
    if (!csrfToken) {
        console.error("CSRF token não encontrado!");
        return;
    }

    
    const $ = (id) => document.getElementById(id);
    const can = (permission) => Boolean(window.PatrimonioAcl?.can(permission));

    const compraEditButton = can("compra.edit")
        ? `<button class="btn btn-sm btn-primary edit-item-btn" data-bs-toggle="modal" data-bs-target="#showModal"><i class="bx bx-edit-alt"></i></button>`
        : "";
    const compraDeleteButton = can("compra.delete")
        ? `<button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteRecordModal"><i class="bx bx-trash"></i></button>`
        : "";
    const compraViewButton = can("compra.view")
        ? `<button class="btn btn-sm btn-success view-item-btn" data-bs-toggle="modal" data-bs-target="#showModal"><i class="bx bx-show"></i></button>`
        : "";

    function escapeHTML(value = "") {
        return String(value).replace(
            /[&<>"']/g,
            (m) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                })[m],
        );
    }

    function formatDateToPT(yyyy_mm_dd) {
        if (!yyyy_mm_dd) return "-";
        const [y, m, d] = String(yyyy_mm_dd).split("-");
        if (!y || !m || !d) return yyyy_mm_dd;
        return `${d}/${m}/${y}`;
    }

    function formatMoney(value) {
        const num = Number(value ?? 0);
        return new Intl.NumberFormat("pt-PT", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(isNaN(num) ? 0 : num);
    }

    function getStatusBadge(status) {
        const map = {
            Pendente: "bg-warning",
            "Em Processo": "bg-info",
            Entregue: "bg-success",
            Cancelada: "bg-danger",
        };
        const cls = map[status] || "bg-secondary";
        return `<span class="badge ${cls}">${escapeHTML(status || "N/A")}</span>`;
    }

    function initItemSelect2(selectElement) {
        if (!selectElement || !jq || !jq.fn || !jq.fn.select2) return;

        if (window.PatrimonioSelect2) {
            window.PatrimonioSelect2.init(selectElement, {
                resource: "ativos",
                placeholder: "Selecione um produto ou activo",
            });
            return;
        }

        const $select = jq(selectElement);

        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2("destroy");
        }

        $select.select2({
            width: "100%",
            placeholder: "Selecione um produto ou activo",
            dropdownParent: jq("#showModal"),
            allowClear: false,
        });
    }

    function destroyItemSelect2(selectElement) {
        if (!selectElement || !jq || !jq.fn || !jq.fn.select2) return;

        const $select = jq(selectElement);

        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2("destroy");
        }
    }

    // =========================
    // LISTAGEM (List.js)
    // =========================
    const options = {
        valueNames: [
            "id",
            "fornecedor_nome",
            "data_compra_display",
            "data_compra_raw",
            "total_compra_display",
            "total_compra_raw",
            "itens_count",
            "ativos_lista",
            "status",
        ],
        // valueNames: [
        //   "id",
        //   "fornecedor_nome",
        //   "data_compra_display",
        //   "data_compra_raw",
        //   "total_compra_display",
        //   "total_compra_raw",
        //   "itens_count",
        //   "ativos_lista",
        //   "status",
        //   "obs",
        // ],
        page: perPage,
        pagination: true,
        item: `
  <tr class="list-item">

    <td class="id"></td>
    <td class="fornecedor_nome"></td>
    <td class="data_compra_display"></td>
    <td class="total_compra_display"></td>
    <td class="itens_count"></td>
    <td class="ativos_lista"></td>
    <td><span class="status"></span></td>
    <td style="display:none" class="data_compra_raw"></td>
    <td style="display:none" class="total_compra_raw"></td>
    <td class="action">
      ${compraEditButton}
      ${compraDeleteButton}
      ${compraViewButton}
    </td>
  </tr>
`,
    };

    const compraList = new List("compraList", options);

    //   function buildAtivosLabelFromDetalhes(detalhes = []) {
    //     const uniq = new Set();

    //     for (const d of detalhes) {
    //       if (d?.ativo) {
    //         const label = `${d.ativo.etiqueta ?? ""} - ${d.ativo.descricao ?? ""}`.trim();
    //         if (label) uniq.add(label);
    //       } else if (d?.descricao) {
    //         uniq.add(String(d.descricao).trim());
    //       }
    //     }

    //     const all = Array.from(uniq).filter(Boolean);
    //     const short = all.slice(0, 3).join(", ");

    //     if (!all.length) return "-";
    //     if (all.length > 3) return `${short} (+${all.length - 3})`;

    //     return short;
    //   }

    function buildAtivosLabelFromDetalhes(detalhes = []) {
        const uniq = new Set();

        for (const d of detalhes) {
            if (d?.ativo?.etiqueta) {
                uniq.add(String(d.ativo.etiqueta).trim());
            } else if (d?.descricao) {
                uniq.add(String(d.descricao).trim());
            }
        }

        const all = Array.from(uniq).filter(Boolean);
        const short = all.slice(0, 3).join(", ");

        if (!all.length) return "-";
        if (all.length > 3) return `${short} (+${all.length - 3})`;

        return short;
    }

    async function loadCompras() {
        try {
            const res = await fetch("/compras", {
                headers: { Accept: "application/json" },
                credentials: "same-origin",
            });

            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const response = await res.json();

            compraList.clear();

            (response.compras || []).forEach((c) => {
                const itensCount =
                    c.detalhes_count ?? (c.detalhes ? c.detalhes.length : 0);

                // let ativosLista = c.ativos_lista || "";
                // if (!ativosLista) {
                //   ativosLista = buildAtivosLabelFromDetalhes(c.detalhes || []);
                // }

                const ativosLista = buildAtivosLabelFromDetalhes(
                    c.detalhes || [],
                );

                // compraList.add({
                //   id: String(c.id),
                //   fornecedor_nome: escapeHTML(c.fornecedor?.nome || "-"),
                //   data_compra_display: formatDateToPT(c.data_compra),
                //   data_compra_raw: String(c.data_compra || ""),
                //   total_compra_display: `Kz ${formatMoney(c.total_compra)}`,
                //   total_compra_raw: String(c.total_compra ?? 0),
                //   itens_count: String(itensCount ?? 0),
                //   ativos_lista: escapeHTML(ativosLista || "-"),
                //   status: getStatusBadge(c.status),
                //   obs: escapeHTML(c.obs || "-"),
                // });

                compraList.add({
                    id: String(c.id),
                    fornecedor_nome: escapeHTML(c.fornecedor?.nome || "-"),
                    data_compra_display: formatDateToPT(c.data_compra),
                    data_compra_raw: String(c.data_compra || ""),
                    total_compra_display: `Kz ${formatMoney(c.total_compra)}`,
                    total_compra_raw: String(c.total_compra ?? 0),
                    itens_count: String(itensCount ?? 0),
                    ativos_lista: escapeHTML(ativosLista || "-"),
                    status: getStatusBadge(c.status),
                });
            });

            compraList.sort("id", {
                order: "desc",
                sortFunction: (a, b) =>
                    Number(b.values().id) - Number(a.values().id),
            });
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", "Não foi possível carregar compras", "error");
        }
    }

    // =========================
    // FORM DATA (fornecedores + ativos)
    // =========================
    let cachedFormData = null;

    async function loadFormData() {
        return {};
        if (cachedFormData) return cachedFormData;

        const res = await fetch("/compras/form-data", {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
        });

        const contentType = res.headers.get("content-type") || "";
        const text = await res.text();

        if (!res.ok) {
            console.error("form-data HTTP:", res.status, text);
            throw new Error(`Erro ao carregar form-data (HTTP ${res.status})`);
        }

        if (!contentType.includes("application/json")) {
            console.error(
                "form-data NÃO é JSON. Provável rota errada/redirect.",
                text,
            );
            throw new Error("form-data não retornou JSON");
        }

        cachedFormData = JSON.parse(text);
        return cachedFormData;
    }

    async function fillFornecedorSelect() {
        return;
        const data = await loadFormData();
        const select = $("fornecedor-field");

        if (!select) return;

        select.innerHTML = `<option value="">Selecione o fornecedor</option>`;

        (data.fornecedores || []).forEach((f) => {
            const opt = document.createElement("option");
            opt.value = f.id;
            opt.textContent = f.nome;
            select.appendChild(opt);
        });
    }

    function buildAtivoOptionsHTML() {
        const ativos = cachedFormData?.ativos || [];

        const base = `
      <option value="">Selecione um produto ou activo</option>
      <option value="__manual__">Outro (descrição manual)</option>
    `;

        const list = ativos
            .map((a) => {
                const label =
                    `${a.etiqueta ?? ""} - ${a.descricao ?? ""}`.trim();
                return `<option value="${a.id}">${escapeHTML(label || "Activo #" + a.id)}</option>`;
            })
            .join("");

        return base + list;
    }

    function findAtivoById(ativoId) {
        return (cachedFormData?.ativos || []).find(
            (a) => String(a.id) === String(ativoId),
        );
    }

    function clearValidation() {
        ["fornecedor-field", "data_compra-field", "status-field"].forEach(
            (id) => $(id)?.classList.remove("is-invalid"),
        );

        document
            .querySelectorAll(".item-desc-err")
            .forEach((el) => (el.style.display = "none"));

        document
            .querySelectorAll(".item-desc, .item-qtd, .item-preco")
            .forEach((el) => el.classList.remove("is-invalid"));
    }

    // =========================
    // MODO DO MODAL (ADD/EDIT/VIEW)
    // =========================
    function toggleModalUI(mode) {
        const isView = mode === "view";

        $("view-summary")?.classList.toggle("d-none", !isView);
        $("form-fields")?.classList.toggle("d-none", isView);

        $("view-items")?.classList.toggle("d-none", !isView);
        $("edit-items-area")?.classList.toggle("d-none", isView);

        if ($("add-btn")) $("add-btn").style.display = isView ? "none" : "";
        if ($("add-item-btn"))
            $("add-item-btn").style.display = isView ? "none" : "";
    }

    function renderView(compra) {
        $("view-fornecedor").innerText = compra?.fornecedor?.nome || "-";
        $("view-data").innerText = formatDateToPT(compra?.data_compra);
        $("view-status").innerHTML = getStatusBadge(compra?.status);
        $("view-total").innerText = `Kz ${formatMoney(compra?.total_compra)}`;
        $("view-obs").innerText = compra?.obs?.trim() ? compra.obs : "—";
        $("total-compra-label").innerText =
            `Kz ${formatMoney(compra?.total_compra)}`;

        const itens = compra?.detalhes || [];
        const wrap = $("view-items");

        if (!wrap) return;

        if (!itens.length) {
            wrap.innerHTML = `<div class="text-muted">Sem itens nesta compra.</div>`;
            return;
        }

        wrap.innerHTML = itens
            .map((d) => {
                const ativo = d?.ativo || null;
                const foto = ativo?.foto_url || "";
                const nome = ativo
                    ? `${ativo.etiqueta ?? ""} - ${ativo.descricao ?? ""}`.trim()
                    : d?.descricao || "Item";

                const qtd = Number(d?.quantidade ?? 0);
                const pu = Number(d?.preco_unitario ?? 0);
                const tot = Number(d?.total ?? qtd * pu);

                const imgHTML = foto
                    ? `<img src="${escapeHTML(foto)}" alt="Imagem do activo" onerror="this.style.display='none'">`
                    : `<img src="" alt="" style="display:none">`;

                return `
          <div class="purchase-item">
            ${imgHTML}
            <div class="flex-grow-1">
              <div class="purchase-item-title">${escapeHTML(nome)}</div>
              ${d?.descricao ? `<div class="purchase-item-sub">${escapeHTML(d.descricao)}</div>` : ``}
              <div class="purchase-meta">
                <span class="purchase-pill">Qtd: <strong>${escapeHTML(qtd)}</strong></span>
                <span class="purchase-pill">P. Unit: <strong>Kz ${formatMoney(pu)}</strong></span>
                <span class="purchase-pill">Total: <strong>Kz ${formatMoney(tot)}</strong></span>
              </div>
            </div>
          </div>
        `;
            })
            .join("");
    }

    // =========================
    // ITENS (ADD/EDIT) - UI tabela
    // =========================
    function parseNumber(v) {
        const n = Number(String(v).replace(",", "."));
        return isNaN(n) ? 0 : n;
    }

    function recalcTotals() {
        const rows = [...document.querySelectorAll("#itens-body tr")];
        let total = 0;

        rows.forEach((tr) => {
            const qtd = parseNumber(tr.querySelector(".item-qtd")?.value);
            const pu = parseNumber(tr.querySelector(".item-preco")?.value);
            const line = Math.max(0, qtd) * Math.max(0, pu);

            total += line;

            const totalInput = tr.querySelector(".item-total");
            if (totalInput) totalInput.value = `Kz ${formatMoney(line)}`;
        });

        $("total-compra-label").innerText = `Kz ${formatMoney(total)}`;
        return total;
    }

    function resolveAtivoImageUrl(ativo, fotoUrlFromServer = null) {
        if (!ativo && !fotoUrlFromServer) return null;

        return (
            ativo?.foto_url ||
            ativo?.imagem_url ||
            ativo?.foto ||
            fotoUrlFromServer ||
            (ativo?.arquivo_fotografico
                ? `/storage/${ativo.arquivo_fotografico}`
                : null) ||
            null
        );
    }

    function setItemImage(tr, ativoId, fotoUrlFromServer = null) {
        const img = tr.querySelector(".item-img");
        if (!img) return;

        if (!ativoId) {
            img.src = "";
            img.classList.add("d-none");
            return;
        }

        const ativo = window.PatrimonioSelect2?.selectedData(tr.querySelector(".item-ativo"))
            || findAtivoById(ativoId);
        const url = resolveAtivoImageUrl(ativo, fotoUrlFromServer);

        if (!url) {
            img.src = "";
            img.classList.add("d-none");
            return;
        }

        img.onload = function () {
            this.classList.remove("d-none");
        };

        img.onerror = function () {
            this.src = "";
            this.classList.add("d-none");
        };

        img.src = url;
    }

    function createItemRow(item = {}) {
        const tr = document.createElement("tr");

        tr.innerHTML = `
      <td>
        <select class="form-select item-ativo js-remote-select2"
                data-select2-resource="ativos"
                data-manual-option-value="__manual__"
                data-manual-option-text="Outro (descriÃ§Ã£o manual)">
          ${buildAtivoOptionsHTML()}
        </select>

        <img class="item-img mt-2 rounded border d-none"
             style="width:70px;height:70px;object-fit:cover;display:block;"
             alt="Imagem do activo" />

        <input type="text" class="form-control mt-2 item-desc d-none" placeholder="Descrição do item" />
        <div class="invalid-feedback item-desc-err" style="display:none;">Informe a descrição.</div>
      </td>

      <td>
        <input type="number" min="1" step="1" class="form-control item-qtd" value="1" />
      </td>

      <td>
        <input type="number" min="0" step="0.01" class="form-control item-preco" value="0" />
      </td>

      <td>
        <input type="text" class="form-control item-total" readonly value="Kz 0,00" />
      </td>

      <td>
        <button type="button" class="btn btn-sm btn-light border item-remove">
          <i class="ri-delete-bin-6-line text-danger"></i>
        </button>
      </td>
    `;

        const sel = tr.querySelector(".item-ativo");
        const desc = tr.querySelector(".item-desc");
        const qtd = tr.querySelector(".item-qtd");
        const preco = tr.querySelector(".item-preco");

        if (item.ativo_id) {
            desc.classList.add("d-none");
        } else if (item.descricao) {
            sel.value = "__manual__";
            desc.classList.remove("d-none");
            desc.value = item.descricao;
            setItemImage(tr, null);
        }

        if (item.quantidade) qtd.value = item.quantidade;
        if (item.preco_unitario) preco.value = item.preco_unitario;

        initItemSelect2(sel);

        if (item.ativo_id && window.PatrimonioSelect2) {
            window.PatrimonioSelect2.setValue(sel, {
                id: item.ativo_id,
                text: item.ativo_text || item.descricao || `Activo #${item.ativo_id}`,
                foto_url: item.foto_url || item.ativo_foto_url || null,
            });
        }

        function handleAtivoChange() {
            const selectedValue = sel.value;

            if (selectedValue === "__manual__") {
                desc.classList.remove("d-none");
                desc.focus();
                setItemImage(tr, null);
            } else if (selectedValue) {
                desc.classList.add("d-none");
                desc.value = "";
                setItemImage(
                    tr,
                    selectedValue,
                    item.foto_url || item.ativo_foto_url || null,
                );
            } else {
                desc.classList.add("d-none");
                desc.value = "";
                setItemImage(tr, null);
            }

            recalcTotals();
        }

        sel.addEventListener("change", handleAtivoChange);

        if (jq && jq.fn && jq.fn.select2) {
            jq(sel).on("select2:select", handleAtivoChange);
            jq(sel).on("select2:clear", handleAtivoChange);
            jq(sel).on("change.select2image", handleAtivoChange);
        }

        qtd.addEventListener("input", recalcTotals);
        preco.addEventListener("input", recalcTotals);

        if (item.ativo_id) {
            setTimeout(() => {
                setItemImage(
                    tr,
                    item.ativo_id,
                    item.foto_url || item.ativo_foto_url || null,
                );
            }, 50);
        }

        tr.querySelector(".item-remove").addEventListener("click", () => {
            if (jq && jq.fn && jq.fn.select2) {
                jq(sel).off("select2:select", handleAtivoChange);
                jq(sel).off("select2:clear", handleAtivoChange);
                jq(sel).off("change.select2image", handleAtivoChange);
            }

            destroyItemSelect2(sel);
            tr.remove();

            if (document.querySelectorAll("#itens-body tr").length === 0) {
                addEmptyItem();
            }

            recalcTotals();
        });

        return tr;
    }

    function clearItens() {
        document
            .querySelectorAll("#itens-body .item-ativo")
            .forEach((select) => {
                destroyItemSelect2(select);
            });

        $("itens-body").innerHTML = "";
        recalcTotals();
    }

    function addEmptyItem() {
        const tr = createItemRow();
        $("itens-body").appendChild(tr);
        recalcTotals();
    }

    $("add-item-btn")?.addEventListener("click", addEmptyItem);

    // =========================
    // RESET (ADD)
    // =========================

    function resetForm() {
        $("compraForm")?.reset();
        window.PatrimonioSelect2?.clear($("fornecedor-field"));
        $("id-field").value = "";

        $("exampleModalLabel").innerText = "Adicionar Compra";

        const btn = $("add-btn");
        btn.innerText = "Adicionar";
        btn.setAttribute("data-mode", "add");
        btn.style.display = "";

        toggleModalUI("add");
        clearValidation();

        clearItens();
        addEmptyItem();
    }

    $("create-btn")?.addEventListener("click", async () => {
        resetForm();
        try {
            await loadFormData();
            await fillFornecedorSelect();
            resetForm();
        } catch (e) {
            console.error(e);
            Swal.fire(
                "Erro",
                "Não foi possível preparar o formulário",
                "error",
            );
        }
    });

    // =========================
    // SUBMIT (ADD/EDIT)
    // =========================
    function collectItensPayload() {
        const rows = [...document.querySelectorAll("#itens-body tr")];
        const itens = [];

        for (const tr of rows) {
            const sel = tr.querySelector(".item-ativo");
            const descInput = tr.querySelector(".item-desc");
            const qtd = parseInt(
                tr.querySelector(".item-qtd")?.value || "0",
                10,
            );
            const preco = parseNumber(tr.querySelector(".item-preco")?.value);

            let ativo_id = null;
            let descricao = "";

            if (sel.value === "__manual__") {
                descricao = (descInput.value || "").trim();
            } else if (sel.value) {
                ativo_id = sel.value;
                descricao = sel.options[sel.selectedIndex]?.text?.trim() || "";
            } else {
                descricao = (descInput.value || "").trim();
            }

            itens.push({
                ativo_id,
                descricao,
                quantidade: qtd,
                preco_unitario: preco,
                obs: null,
            });
        }

        return itens;
    }

    function validateItensUI(itens) {
        let ok = true;

        const rows = [...document.querySelectorAll("#itens-body tr")];

        rows.forEach((tr) => {
            const sel = tr.querySelector(".item-ativo");
            const desc = tr.querySelector(".item-desc");
            const qtd = parseInt(
                tr.querySelector(".item-qtd")?.value || "0",
                10,
            );
            const preco = parseNumber(tr.querySelector(".item-preco")?.value);

            tr.querySelector(".item-desc-err").style.display = "none";
            desc.classList.remove("is-invalid");
            tr.querySelector(".item-qtd").classList.remove("is-invalid");
            tr.querySelector(".item-preco").classList.remove("is-invalid");

            const isManual = sel.value === "__manual__" || !sel.value;
            const descricao = (
                isManual ? desc.value : sel.options[sel.selectedIndex]?.text
            )?.trim();

            if (!descricao) {
                ok = false;

                if (isManual) {
                    desc.classList.remove("d-none");
                    desc.classList.add("is-invalid");
                    tr.querySelector(".item-desc-err").style.display = "block";
                }
            }

            if (!qtd || qtd < 1) {
                ok = false;
                tr.querySelector(".item-qtd").classList.add("is-invalid");
            }

            if (!preco || preco <= 0) {
                ok = false;
                tr.querySelector(".item-preco").classList.add("is-invalid");
            }
        });

        if (!itens.length) ok = false;

        return ok;
    }

    $("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.getAttribute("data-mode");
        const id = $("id-field").value;

        clearValidation();

        let validHeader = true;

        ["fornecedor-field", "data_compra-field", "status-field"].forEach(
            (fid) => {
                const el = $(fid);
                if (!el.value?.toString().trim()) {
                    el.classList.add("is-invalid");
                    validHeader = false;
                }
            },
        );

        const itens = collectItensPayload();
        const validItens = validateItensUI(itens);

        if (!validHeader || !validItens) {
            Swal.fire(
                "Atenção",
                "Preencha corretamente a compra e os itens.",
                "warning",
            );
            return;
        }

        const payload = {
            fornecedor_id: $("fornecedor-field").value,
            data_compra: $("data_compra-field").value,
            status: $("status-field").value,
            obs: ($("obs-field").value || "").trim() || null,
            itens,
        };

        const url = mode === "edit" ? `/compras/${id}` : "/compras";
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
                credentials: "same-origin",
                body: JSON.stringify(payload),
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors) {
                    const k = Object.keys(data.errors)[0];
                    throw new Error(data.errors[k]?.[0] || "Validação falhou");
                }
                throw new Error(data.message || `Erro ${response.status}`);
            }

            await loadCompras();
            $("close-modal")?.click();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: data.message || "Operação concluída",
                timer: 1500,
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

    // =========================
    // OPEN COMPRA (EDIT / VIEW)
    // =========================
    async function openCompraInModal(id, mode) {
        const res = await fetch(`/compras/${id}`, {
            headers: { Accept: "application/json" },
            credentials: "same-origin",
        });

        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const json = await res.json();
        const compra = json.data;

        clearValidation();

        $("exampleModalLabel").innerText =
            mode === "edit"
                ? "Editar Compra"
                : mode === "view"
                  ? "Visualizar Compra"
                  : "Adicionar Compra";

        toggleModalUI(mode);

        if (mode === "view") {
            renderView(compra);
            return;
        }

        const btn = $("add-btn");
        btn.innerText = "Atualizar";
        btn.setAttribute("data-mode", "edit");
        btn.style.display = "";

        $("id-field").value = compra.id;
        window.PatrimonioSelect2?.setValue($("fornecedor-field"), compra.fornecedor_id ? {
            id: compra.fornecedor_id,
            text: compra.fornecedor?.nome || String(compra.fornecedor_id),
        } : null);
        $("data_compra-field").value = compra.data_compra || "";
        $("status-field").value = compra.status || "";
        $("obs-field").value = compra.obs || "";

        clearItens();

        (compra.detalhes || []).forEach((d) => {
            const tr = createItemRow({
                ativo_id: d.ativo_id,
                descricao: d.descricao,
                quantidade: d.quantidade,
                preco_unitario: d.preco_unitario,
                foto_url: d?.ativo?.foto_url || null,
                ativo_text: d?.ativo
                    ? `${d.ativo.etiqueta ?? ""} - ${d.ativo.descricao ?? ""}`.trim()
                    : d.descricao,
            });

            $("itens-body").appendChild(tr);
        });

        if (!compra.detalhes || compra.detalhes.length === 0) {
            addEmptyItem();
        }

        recalcTotals();
    }

    // EDIT button
    document.addEventListener("click", async function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            await openCompraInModal(id, "edit");
        } catch (err) {
            console.error(err);
            Swal.fire(
                "Erro",
                "Não foi possível carregar os detalhes da compra",
                "error",
            );
        }
    });

    // VIEW button
    document.addEventListener("click", async function (e) {
        const viewBtn = e.target.closest(".view-item-btn");
        if (!viewBtn) return;

        const row = viewBtn.closest("tr");
        const id = row?.querySelector(".id")?.innerText?.trim();
        if (!id) return;

        try {
            await openCompraInModal(id, "view");
        } catch (err) {
            console.error(err);
            Swal.fire("Erro", "Não foi possível visualizar a compra", "error");
        }
    });

    // =========================
    // DELETE
    // =========================
    let deleteCompraId = null;

    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (!removeBtn) return;

        const row = removeBtn.closest("tr");
        deleteCompraId = row?.querySelector(".id")?.innerText?.trim() || null;
    });

    $("delete-record")?.addEventListener("click", async function () {
        if (!deleteCompraId) return;

        try {
            const response = await fetch(`/compras/${deleteCompraId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                credentials: "same-origin",
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || "Falha ao remover");
            }

            await loadCompras();
            $("btn-close")?.click();
            deleteCompraId = null;

            Swal.fire({
                icon: "success",
                title: "Removido!",
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });
        } catch (error) {
            Swal.fire(
                "Erro",
                error.message || "Falha ao remover compra",
                "error",
            );
        }
    });

    // INIT
    loadCompras();
});
