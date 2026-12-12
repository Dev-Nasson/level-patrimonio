document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;

    const options = {
        valueNames: ["id", "funcao_nome", "descricao", "status"],
        page: perPage,
        pagination: true,
    };

    function statusBadge(status) {
        const value = window.patrimonioStatusValue(status);
        const badgeClass = value === "Active" ? "bg-success" : value === "Block" ? "bg-danger" : "bg-secondary";
        return `<span class="badge ${badgeClass}">${window.patrimonioStatusLabel(value)}</span>`;
    }

    function statusValue(statusHtml) {
        const wrapper = document.createElement("div");
        wrapper.innerHTML = statusHtml || "";
        return window.patrimonioStatusValue(wrapper.textContent || "");
    }



    // CLICK EM ADICIONAR
    document.getElementById("create-btn")?.addEventListener("click", function () {
        document.getElementById("funcaoForm").reset();
        document.getElementById("id-field").value = "";

        const btn = document.getElementById("add-btn");
        btn.innerText = "Adicionar";
        btn.setAttribute("data-mode", "add");

        document.getElementById("exampleModalLabel").innerText = "Adicionar função";
    });

    // LISTAR
    const funcaoList = new List("funcaoList", options);
    fetch("/funcaos", { headers: { Accept: "application/json" } })
        .then((res) => res.json())
        .then((response) => {
            funcaoList.clear();

            (response.funcaos || []).forEach((funcao) => {
                funcaoList.add({
                    id: funcao.id,
                    funcao_nome: funcao.name,
                    descricao: funcao.descricao ?? "",
                    status: statusBadge(funcao.status),
                });
            });
        });

    // SUBMIT (ADD/EDIT)
    document.getElementById("add-btn").addEventListener("click", function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.getAttribute("data-mode");

        const id = document.getElementById("id-field").value;
        const name = document.getElementById("name-field").value;
        const descricao = document.getElementById("descricao-field").value;
        const status = document.getElementById("status-field").value;

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

        let url = "/funcaos";
        let method = "POST";

        if (mode === "edit") {
            url = `/funcaos/${id}`;
            method = "PUT";
        }

        fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token,
                Accept: "application/json",
            },
            body: JSON.stringify({ name, descricao, status }),
        })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) throw data;
                return data;
            })
            .then((response) => {
                if (mode === "edit") {
                    const item = funcaoList.get("id", id)[0];
                    if (!item) return;

                    item.values({
                        id: response.data.id,
                        funcao_nome: response.data.name,
                        descricao: response.data.descricao ?? "",
                        status: statusBadge(response.data.status),
                    });
                } else {
                    funcaoList.add({
                        id: response.data.id,
                        funcao_nome: response.data.name,
                        descricao: response.data.descricao ?? "",
                        status: statusBadge(response.data.status),
                    });

                    funcaoList.sort("id", { order: "desc" });
                }

                document.getElementById("close-modal").click();

                document.getElementById("funcaoForm").reset();
                document.getElementById("id-field").value = "";

                btn.innerText = "Adicionar";
                btn.setAttribute("data-mode", "add");
                document.getElementById("exampleModalLabel").innerText = "Adicionar função";

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                });
            })
            .catch((err) => {
                const msg =
                    err?.message ||
                    (err?.errors ? Object.values(err.errors).flat().join("\n") : null) ||
                    "Operação falhou";
                Swal.fire("Erro", msg, "error");
            });
    });

    // SEM RESULTADOS
    funcaoList.on("updated", function (list) {
        const noResult = document.querySelector(".noresult");
        if (!noResult) return;
        noResult.style.display = list.matchingItems.length === 0 ? "block" : "none";
    });

    // EDITAR
    document.addEventListener("click", function (e) {
        const btnEdit = e.target.closest(".edit-item-btn");
        if (!btnEdit) return;

        const row = btnEdit.closest("tr");
        const id = row.querySelector(".id").innerText.trim();

        const item = funcaoList.get("id", id)[0];
        if (!item) return;

        document.getElementById("exampleModalLabel").innerText = "Editar função";

        document.getElementById("id-field").value = item.values().id;
        document.getElementById("name-field").value = item.values().funcao_nome;
        document.getElementById("descricao-field").value = item.values().descricao || "";
        document.getElementById("status-field").value = statusValue(item.values().status);

        const btn = document.getElementById("add-btn");
        btn.innerText = "Atualizar";
        btn.setAttribute("data-mode", "edit");
    });

    // REMOVER
    let deleteFuncaoId = null;

    document.addEventListener("click", function (e) {
        const btnRemove = e.target.closest(".remove-item-btn");
        if (!btnRemove) return;

        const row = btnRemove.closest("tr");
        deleteFuncaoId = row.querySelector(".id").innerText.trim();
    });

    document.getElementById("delete-record").addEventListener("click", function () {
        if (!deleteFuncaoId) return;

        fetch(`/funcaos/${deleteFuncaoId}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                Accept: "application/json",
            },
        })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) throw data;
                return data;
            })
            .then((response) => {
                funcaoList.remove("id", deleteFuncaoId);
                document.getElementById("btn-close").click();
                deleteFuncaoId = null;

                Swal.fire({
                    icon: "success",
                    title: "Removido!",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                });
            })
            .catch(() => {
                Swal.fire("Erro", "Falha ao remover função", "error");
            });
    });

    
});
