let tipoAtual = null;

function abrirModal(tipo) {
    tipoAtual = tipo;

    const modalTitle = document.getElementById("modalTitle");
    const campoCategoria = document.getElementById("campoCategoria");
    const campoMarca = document.getElementById("campoMarca");

    campoCategoria?.classList.add("d-none");
    campoMarca?.classList.add("d-none");

    switch (tipo) {

        case "categoria":
            if (modalTitle) modalTitle.textContent = "Adicionar Categoria";
            break;
        case "subcategoria":
            if (modalTitle) modalTitle.textContent = "Adicionar Subcategoria";
            campoCategoria?.classList.remove("d-none");
            break;
        case "marca":
            if (modalTitle) modalTitle.textContent = "Adicionar Marca";
            campoCategoria?.classList.remove("d-none");
            break;
        case "modelo":
            if (modalTitle) modalTitle.textContent = "Adicionar Modelo";
            campoMarca?.classList.remove("d-none");
            break;
    }
}


document.addEventListener("DOMContentLoaded", () => {

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");
    const categoriaSelect = document.getElementById("categoria_id");
    const subcategoriaSelect = document.getElementById("subcategoria_id");
    const marcaSelect = document.getElementById("marca_id");
    const modeloSelect = document.getElementById("modelo_id");
    const loadingSub = document.getElementById("loadingSubcategorias");
    const loadingModelo = document.getElementById("loadingModelos");
    const form = document.getElementById("formInventario");
    const btnSalvar = document.getElementById("btnSalvar");
    const loadingSave = document.getElementById("loadingSave");
    const alertBox = document.getElementById("alertMessage");
    const genericForm = document.getElementById("formGenerico");
    const alertaLoading = document.querySelector(".alerta-pai");

    const inputImagem = document.getElementById("arquivo_fotografico");
    const previewImagem = document.getElementById("previewImagem");
    const inputDocs = document.getElementById("documentos_relacionados");
    const previewDocs = document.getElementById("previewDocumentos");

    const valorAquisicaoInput = document.querySelector('input[name="valor_aquisicao"]');
    const dataAquisicaoInput = document.getElementById("data_aquisicao");
    const vidaUtilAnosInput = document.getElementById("vida_util_anos");
    const valorResidualInput = document.getElementById("valor_residual");
    const regimeAmortizacaoSelect = document.getElementById("regime_amortizacao");
    const taxaNormalPreview = document.getElementById("taxa_normal_preview");
    const taxaPreview = document.getElementById("taxa_amortizacao_preview");
    const quotaAnualPreview = document.getElementById("quota_anual_preview");
    const valorAtualPreview = document.getElementById("valor_atual_preview");


    if (window.jQuery && jQuery.fn.select2) {
        jQuery(".js-example-basic-single").select2({ width: "100%", placeholder: "-- Selecione --", allowClear: true });
    }

    function formatMoney(v) {
        const n = Number.isFinite(v) ? v : 0;
        return n.toLocaleString("pt-PT", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }


    async function parseJsonResponse(response) {

        const responseText = await response.text();
        const contentType = response.headers.get("content-type") || "";

        if (contentType.includes("application/json")) {
            try {
                return responseText ? JSON.parse(responseText) : {};
            } catch (error) {
                throw new Error("O servidor devolveu uma resposta JSON inválida.");
            }
        }

        if (response.status === 413) {
            throw new Error("Os ficheiros seleccionados excedem o limite permitido de 100 MB por envio.");
        }

        if (response.status === 419) {
            throw new Error("A sessão expirou. Actualize a página e tente novamente.");
        }

        if (response.status === 401 || response.status === 403) {
            throw new Error("A sua sessão terminou ou não tem permissão para efectuar este registo.");
        }

        throw new Error(response.ok
            ? "O servidor devolveu uma resposta inesperada."
            : `Não foi possível concluir o pedido (erro ${response.status}).`);
    }

    function getRegimeFactor() {
        const regime = regimeAmortizacaoSelect?.value || "normal";
        if (regime === "2_turnos") return 1.25;
        if (regime === "laboracao_continua") return 1.50;
        return 1.0;
    }

    function calcAmortizacaoPreview() {
        if (!valorAquisicaoInput || !vidaUtilAnosInput || !taxaPreview) return;

        const valor = parseFloat(valorAquisicaoInput.value || "0");
        const residual = parseFloat(valorResidualInput?.value || "0");
        const vida = parseInt(vidaUtilAnosInput.value || "0", 10);
        const fatorRegime = getRegimeFactor();

        if (!vida || vida <= 0 || valor <= 0) {
            if (taxaNormalPreview) taxaNormalPreview.value = "";
            taxaPreview.value = "";
            if (quotaAnualPreview) quotaAnualPreview.value = "";
            if (valorAtualPreview) valorAtualPreview.value = "";
            return;
        }

        const taxaNormal = 100 / vida;
        const taxaAplicada = taxaNormal * fatorRegime;
        const base = Math.max(valor - residual, 0);
        const quotaAnual = Math.min(base * (taxaAplicada / 100), base);
        const today = new Date();
        const da = dataAquisicaoInput?.value ? new Date(dataAquisicaoInput.value) : null;

        let mesesUso = 0;
        if (da && !isNaN(da.getTime())) {
            mesesUso = (today.getFullYear() - da.getFullYear()) * 12 + (today.getMonth() - da.getMonth());
            mesesUso = Math.max(0, mesesUso);
        }

        const quotaMensal = (base * (taxaAplicada / 100)) / 12;
        const depreciacao = Math.min(quotaMensal * mesesUso, base);
        let valorAtual = valor - depreciacao;
        valorAtual = Math.max(valorAtual, residual);

        if (taxaNormalPreview) taxaNormalPreview.value = taxaNormal.toFixed(2);
        taxaPreview.value = taxaAplicada.toFixed(2);
        if (quotaAnualPreview) quotaAnualPreview.value = formatMoney(quotaAnual);
        if (valorAtualPreview) valorAtualPreview.value = formatMoney(valorAtual);
    }

    [valorAquisicaoInput, dataAquisicaoInput, vidaUtilAnosInput, valorResidualInput, regimeAmortizacaoSelect].forEach((el) => {
        el?.addEventListener("input", calcAmortizacaoPreview);
        el?.addEventListener("change", calcAmortizacaoPreview);
    });
    calcAmortizacaoPreview();

    async function carregarSelect(url, selectElement, loadingElement, placeholder, selectedId = "") {
        if (selectElement?.classList.contains("js-remote-select2")) return;
        if (!selectElement) return;
        selectElement.innerHTML = `<option value="">Carregando...</option>`;
        selectElement.disabled = true;
        loadingElement?.classList.remove("d-none");

        try {
            const response = await fetch(url, { headers: { Accept: "application/json", "X-CSRF-TOKEN": csrfToken } });
            if (!response.ok) throw new Error("Erro na requisição");
            const data = await parseJsonResponse(response);
            selectElement.innerHTML = `<option value="">${placeholder}</option>`;
            data.forEach((item) => {
                const option = document.createElement("option");
                option.value = item.id;
                option.textContent = item.name;
                if (String(selectedId) === String(item.id)) option.selected = true;
                selectElement.appendChild(option);
            });
            selectElement.disabled = false;

        } catch (error) {
            selectElement.innerHTML = `<option value="">Erro ao carregar</option>`;
        } finally {
            loadingElement?.classList.add("d-none");
        }
    }

    categoriaSelect?.addEventListener("change", function () {
        if (this.value) {
            carregarSelect(`/subcategorias/${this.value}`, subcategoriaSelect, loadingSub, "Selecione uma subcategoria");
        } else if (subcategoriaSelect) {

            subcategoriaSelect.innerHTML = `<option value="">Selecione primeiro uma categoria</option>`;
            subcategoriaSelect.disabled = true;
        }
    });

    marcaSelect?.addEventListener("change", function () {

        if (this.value) {
            carregarSelect(`/modelos/${this.value}`, modeloSelect, loadingModelo, "Selecione um modelo");
        } else if (modeloSelect) {
            modeloSelect.innerHTML = `<option value="">Selecione primeiro uma marca</option>`;
            modeloSelect.disabled = true;
        }

    });

    inputImagem?.addEventListener("change", function () {
        if (!previewImagem) return;
        previewImagem.innerHTML = "";
        const file = this.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.createElement("img");
            img.src = e.target.result;
            img.style.maxWidth = "220px";
            img.classList.add("img-thumbnail", "mt-2");
            previewImagem.appendChild(img);
        };
        reader.readAsDataURL(file);
    });

    inputDocs?.addEventListener("change", function () {

        if (!previewDocs) return;
        previewDocs.innerHTML = "";
        Array.from(this.files || []).forEach((file) => {

            const item = document.createElement("div");
            item.classList.add("border", "p-2", "rounded", "mb-2", "d-flex", "justify-content-between", "align-items-center");
            item.innerHTML = `<span>📄${file.name}</span><button type="button" class="btn btn-sm btn-danger">Remover</button>`;
            item.querySelector("button")?.addEventListener("click", () => item.remove());
            previewDocs.appendChild(item);
            
        });

    });

    function appendOption(selectId, item, selected = false) {
        const select = document.getElementById(selectId);
        if (!select || !item?.id) return;
        if (select.classList.contains("js-remote-select2") && window.PatrimonioSelect2) {
            window.PatrimonioSelect2.setValue(select, {
                ...item,
                text: item.text || item.name,
            }, selected);
            return;
        }
        let option = Array.from(select.options).find((opt) => String(opt.value) === String(item.id));
        if (!option) {
            option = document.createElement("option");
            option.value = item.id;
            option.textContent = item.name || "-";
            select.appendChild(option);
        }
        if (item?.profile_key) {
            option.dataset.profileKey = item.profile_key;
        }
        if (selected) select.value = String(item.id);
        if (window.jQuery && jQuery.fn.select2) jQuery(select).trigger("change.select2");
    }

    genericForm?.addEventListener("submit", async function (e) {
        e.preventDefault();
        if (!this.checkValidity()) {
            this.classList.add("was-validated");
            return;
        }

        let rota = "";
        switch (tipoAtual) {
            case "categoria": rota = "/categorias"; break;
            case "subcategoria": rota = "/subcategorias"; break;
            case "marca": rota = "/marcas"; break;
            case "modelo": rota = "/modelos"; break;
            default: return;
        }

        const formData = new FormData(this);
        try {
            const response = await fetch(rota, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
                body: formData,
            });
            const data = await parseJsonResponse(response);
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(" | ") || "Erro ao salvar.");
            if (tipoAtual === "categoria") appendOption("categoria_id", data.data, true);
            if (tipoAtual === "subcategoria") appendOption("subcategoria_id", data.data, true);
            if (tipoAtual === "marca") { appendOption("marca_id", data.data, true); window.AtivoDynamicForm?.addBrand?.(data.data); }
            if (tipoAtual === "modelo") appendOption("modelo_id", data.data, true);
            bootstrap.Modal.getInstance(document.getElementById("showModal"))?.hide();
            this.reset();
            this.classList.remove("was-validated");

            Swal.fire({ icon: "success", title: "Sucesso!", text: data.message || "Registro criado com sucesso.", timer: 1800, showConfirmButton: false });
        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao salvar", "error");
        }
    });


    form?.addEventListener("submit", async function (e) {

        e.preventDefault();
        if (!this.checkValidity()) {
            this.classList.add("was-validated");
            return;
        }


        if (subcategoriaSelect) subcategoriaSelect.disabled = false;
        if (modeloSelect) modeloSelect.disabled = false;

        btnSalvar && (btnSalvar.disabled = true);
        loadingSave?.classList.remove("d-none");
        if (alertaLoading) alertaLoading.style.display = "block";
        const formData = new FormData(this);
        try {
            const response = await fetch(this.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
                body: formData,
            });
            const data = await parseJsonResponse(response);
            if (!response.ok) throw new Error(data.message || Object.values(data.errors || {}).flat().join(" | ") || "Erro ao salvar.");
            window.location.href = "/ativos";
        } catch (error) {
            alertBox?.classList.remove("d-none", "alert-success");
            alertBox?.classList.add("alert-danger");
            if (alertBox) alertBox.textContent = `Erro! ${error.message}`;
        } finally {
            if (alertaLoading) alertaLoading.style.display = "none";
            btnSalvar && (btnSalvar.disabled = false);
            loadingSave?.classList.add("d-none");
        }
    });




});
