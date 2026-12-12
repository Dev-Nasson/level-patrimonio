document.addEventListener("DOMContentLoaded", function () {
    const perPage = 5;

    const options = {
        valueNames: ["id", "customer_name", "status"],
        page: perPage,
        pagination: true,
    };

    // CLICK EM ADICIONAR
    document
        .getElementById("create-btn")
        .addEventListener("click", function () {
            document.getElementById("exampleModalLabel").innerText =
                "Adicionar categoria";
        });

    // 🔹 Listar categoria
    const customerList = new List("customerList", options);
    fetch("/categorias", {
        headers: { Accept: "application/json" },
    })
        .then((res) => res.json())
        .then((data) => {
            customerList.clear();

            data.forEach((categoria) => {
                customerList.add({
                    id: categoria.id,
                    customer_name: categoria.name,
                    status: categoria.status,
                });
            });
        });

    /* Código para inserir a categoria */
    // 🔹 SUBMIT DO FORM (ADD)
    const form = document.getElementById("categoriaForm");

    document.getElementById("add-btn").addEventListener("click", function (e) {
        e.preventDefault();

        const btn = this;
        const mode = btn.getAttribute("data-mode");

        const id = document.getElementById("id-field").value;
        const name = document.getElementById("customername-field").value;
        const status = document.getElementById("status-field").value;

        const token = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        let url = "/categorias";
        let method = "POST";

        // 🔹 SE FOR EDITAR
        if (mode === "edit") {
            url = `/categorias/${id}`;
            method = "PUT";
        }

        fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token,
                Accept: "application/json",
            },
            body: JSON.stringify({ name, status }),
        })
            .then((res) => res.json())
            .then((response) => {
                if (mode === "edit") {
                    // 🔹 Atualiza item existente na lista
                    const item = customerList.get("id", id)[0];
                    item.values({
                        id: response.data.id,
                        customer_name: response.data.name,
                        status: response.data.status,
                    });
                } else {
                    // 🔹 Adiciona novo
                    customerList.add({
                        id: response.data.id,
                        customer_name: response.data.name,
                        status: response.data.status,
                    });

                    customerList.sort("id", { order: "desc" });
                }

                // 🔹 Fecha modal
                document.getElementById("close-modal").click();

                // 🔹 Reset form
                document.getElementById("categoriaForm").reset();

                // 🔹 Volta para modo ADD
                // btn.innerText = "Adicionar";
                // btn.setAttribute("data-mode", "add");
                btn.innerText = "Adicionar";
                btn.setAttribute("data-mode", "add");
                document.getElementById("exampleModalLabel").innerText =
                    "Adicionar categoria";

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                });
            })
            .catch(() => {
                Swal.fire("Erro", "Operação falhou", "error");
            });
    });

    // 🔹 Mensagem de sem resultados
    customerList.on("updated", function (list) {
        const noResult = document.querySelector(".noresult");
        if (!noResult) return;

        noResult.style.display =
            list.matchingItems.length === 0 ? "block" : "none";
    });

    /* Editar o artigo */
    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("edit-item-btn")) {
            /* Este código é do header do modal */
            document.getElementById("exampleModalLabel").innerText =
                "Editar categoria";

            const row = e.target.closest("tr");

            const id = row.querySelector(".id").innerText;
            const name = row.querySelector(".customer_name").innerText;
            const status = row.querySelector(".status").innerText;

            // Preenche formulário
            document.getElementById("id-field").value = id;
            document.getElementById("customername-field").value = name;
            document.getElementById("status-field").value = status;

            // Muda para modo EDIT
            const btn = document.getElementById("add-btn");
            btn.innerText = "Atualizar";
            btn.setAttribute("data-mode", "edit");
        }
    });

    /* Remover a categoria */
    let deleteCategoriaId = null;

    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-item-btn")) {
            const row = e.target.closest("tr");
            deleteCategoriaId = row.querySelector(".id").innerText;
        }
    });

    document
        .getElementById("delete-record")
        .addEventListener("click", function () {
            if (!deleteCategoriaId) return;

            fetch(`/categorias/${deleteCategoriaId}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    Accept: "application/json",
                },
            })
                .then((res) => res.json())
                .then((response) => {
                    // 🔹 Remove do List.js
                    customerList.remove("id", deleteCategoriaId);

                    // 🔹 Fecha modal
                    document.getElementById("btn-close").click();

                    // 🔹 Limpa ID
                    deleteCategoriaId = null;

                    Swal.fire({
                        icon: "success",
                        title: "Removido!",
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false,
                    });
                })
                .catch(() => {
                    Swal.fire("Erro", "Falha ao remover categoria", "error");
                });
        });
});
