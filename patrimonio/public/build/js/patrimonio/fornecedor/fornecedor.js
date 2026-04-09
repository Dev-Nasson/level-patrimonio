document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;

    // Verificação se List.js está carregado
    if (typeof List === 'undefined') {
        console.error('List.js não está carregado!');
        return;
    }

    const options = {
        valueNames: ["ordem", "id", "fornecedor_nome", "contacto", "email", "endereco", "ponto_focal", "status"],
        page: perPage,
        pagination: true,
    };

    const fornecedorList = new List("fornecedorList", options);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");

    if (!csrfToken) {
        console.error('CSRF token não encontrado!');
        return;
    }

    function updateOrderNumbers() {
        fornecedorList.visibleItems.forEach((item) => {
            const ordemCell = item.elm?.querySelector(".ordem");
            if (!ordemCell) return;
            ordemCell.textContent = fornecedorList.matchingItems.indexOf(item) + 1;
        });
    }

    function sortByIdDesc() {
        fornecedorList.sort("id", {
            order: "desc",
            sortFunction: (a, b) => Number(b.values().id) - Number(a.values().id),
        });
    }

    // Carregar dados iniciais
    function loadFornecedores() {
        fetch("/fornecedores", {
            headers: { Accept: "application/json" },
            credentials: 'same-origin'
        })
        .then((res) => {
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            return res.json();
        })
        .then((response) => {
            fornecedorList.clear();

            if (!response.fornecedores || !Array.isArray(response.fornecedores)) {
                console.error('Resposta inválida:', response);
                return;
            }

            response.fornecedores.forEach((fornecedor) => {
                fornecedorList.add({
                    ordem: "",
                    id: String(fornecedor.id),
                    fornecedor_nome: fornecedor.nome || '-',
                    contacto: fornecedor.contacto || '-',
                    email: fornecedor.email || '-',
                    endereco: fornecedor.endereco || '-',
                    ponto_focal: fornecedor.ponto_focal || '-',
                    status: getStatusBadge(fornecedor.status),
                });
            });

            sortByIdDesc();
            updateOrderNumbers();
        })
        .catch(err => {
            console.error('Erro ao carregar fornecedores:', err);
            Swal.fire("Erro", "Não foi possível carregar os fornecedores", "error");
        });
    }

    // Helper para badge de status
    function getStatusBadge(status) {
        const statusClass = status === "Active" ? "bg-success" :
                           status === "Block" ? "bg-danger" : "bg-secondary";
        return `<span class="badge ${statusClass}">${status || 'N/A'}</span>`;
    }

    // Inicializa
    fornecedorList.on("updated", function (list) {
        updateOrderNumbers();

        const noResult = document.querySelector(".noresult");
        if (noResult) {
            noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
        }
    });

    loadFornecedores();

    // Modal Create
    document.getElementById("create-btn")?.addEventListener("click", function () {
        resetForm();
    });

    function resetForm() {
        document.getElementById("fornecedorForm")?.reset();
        document.getElementById("id-field").value = "";

        const btn = document.getElementById("add-btn");
        if (btn) {
            btn.innerText = "Adicionar";
            btn.setAttribute("data-mode", "add");
        }

        const modalLabel = document.getElementById("exampleModalLabel");
        if (modalLabel) modalLabel.innerText = "Adicionar fornecedor";
    }

    // Submit (Create/Update)
    document.getElementById("add-btn")?.addEventListener("click", async function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.getAttribute("data-mode");
        const id = document.getElementById("id-field").value;

        // Validação visual básica
        const requiredFields = ['nome-field', 'contacto-field', 'email-field', 'endereco-field', 'ponto_focal-field', 'status-field'];
        let isValid = true;

        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field?.value.trim()) {
                field?.classList.add('is-invalid');
                isValid = false;
            } else {
                field?.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            Swal.fire("Atenção", "Preencha todos os campos obrigatórios", "warning");
            return;
        }

        const payload = {
            nome: document.getElementById("nome-field").value.trim(),
            contacto: document.getElementById("contacto-field").value.trim(),
            email: document.getElementById("email-field").value.trim(),
            endereco: document.getElementById("endereco-field").value.trim(),
            ponto_focal: document.getElementById("ponto_focal-field").value.trim(),
            status: document.getElementById("status-field").value,
        };

        const url = mode === "edit" ? `/fornecedores/${id}` : "/fornecedores";
        const method = mode === "edit" ? "PUT" : "POST";

        // Loading state
        const originalText = btn.innerText;
        btn.innerText = "Processando...";
        btn.disabled = true;

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify(payload),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || `Erro ${response.status}`);
            }

            // Valida dados de retorno
            if (!data.data || !data.data.id) {
                throw new Error('Dados de retorno inválidos do servidor');
            }

            const itemData = {
                ordem: "",
                id: String(data.data.id),
                fornecedor_nome: data.data.nome || '-',
                contacto: data.data.contacto || '-',
                email: data.data.email || '-',
                endereco: data.data.endereco || '-',
                ponto_focal: data.data.ponto_focal || '-',
                status: getStatusBadge(data.data.status),
            };

            if (mode === "edit") {
                // Remove e reinsere para garantir atualização completa
                fornecedorList.remove("id", String(id));
                fornecedorList.add(itemData);
                // Mantém ordenação por ID descendente
                sortByIdDesc();
            } else {
                fornecedorList.add(itemData);
                sortByIdDesc();
            }

            // Fecha modal
            const closeBtn = document.getElementById("close-modal");
            if (closeBtn) closeBtn.click();

            // Reset completo
            resetForm();

            Swal.fire({
                icon: "success",
                title: "Sucesso!",
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

        } catch (error) {
            console.error('Erro detalhado:', error);
            Swal.fire("Erro", error.message || "Operação falhou", "error");
        } finally {
            btn.innerText = originalText;
            btn.disabled = false;
        }
    });

    // Editar
    document.addEventListener("click", function (e) {
        const editBtn = e.target.closest(".edit-item-btn");
        if (!editBtn) return;

        const row = editBtn.closest("tr");
        if (!row) return;

        const idElement = row.querySelector(".id");
        if (!idElement) return;

        const id = idElement.innerText.trim();
        const items = fornecedorList.get("id", id);

        if (!items || items.length === 0) {
            console.error('Item não encontrado na lista. ID:', id);
            Swal.fire("Erro", "Item não encontrado na tabela", "error");
            return;
        }

        const item = items[0];
        const values = item.values();

        // Preenche formulário
        document.getElementById("exampleModalLabel").innerText = "Editar fornecedor";
        document.getElementById("id-field").value = values.id;
        document.getElementById("nome-field").value = values.fornecedor_nome;
        document.getElementById("contacto-field").value = values.contacto;
        document.getElementById("email-field").value = values.email;
        document.getElementById("endereco-field").value = values.endereco;
        document.getElementById("ponto_focal-field").value = values.ponto_focal;

        // Extrai status do HTML (remove tags)
        const statusText = values.status?.replace(/<[^>]*>/g, '').trim() || '';
        document.getElementById("status-field").value = statusText === "Active" ? "Active" :
                                                        statusText === "Block" ? "Block" : "";

        const btn = document.getElementById("add-btn");
        btn.innerText = "Atualizar";
        btn.setAttribute("data-mode", "edit");
    });

    // Deletar
    let deleteFornecedorId = null;

    document.addEventListener("click", function (e) {
        const removeBtn = e.target.closest(".remove-item-btn");
        if (removeBtn) {
            const row = removeBtn.closest("tr");
            deleteFornecedorId = row?.querySelector(".id")?.innerText?.trim();
        }
    });

    document.getElementById("delete-record")?.addEventListener("click", async function () {
        if (!deleteFornecedorId) return;

        try {
            const response = await fetch(`/fornecedores/${deleteFornecedorId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
            });

            const data = await response.json();

            if (!response.ok) throw new Error(data.message);

            fornecedorList.remove("id", deleteFornecedorId);

            const closeBtn = document.getElementById("btn-close");
            if (closeBtn) closeBtn.click();

            deleteFornecedorId = null;

            Swal.fire({
                icon: "success",
                title: "Removido!",
                text: data.message,
                timer: 1500,
                showConfirmButton: false,
            });

        } catch (error) {
            Swal.fire("Erro", error.message || "Falha ao remover fornecedor", "error");
        }
    });
});
