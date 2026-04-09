document.addEventListener("DOMContentLoaded", () => {

    const configNode = document.getElementById("ativo-form-config");
    const categoriaSelect = document.getElementById("categoria_id");
    const marcaSelect = document.getElementById("marca_id");
    const modeloSelect = document.getElementById("modelo_id");
    const card = document.getElementById("cardDadosEspecificos");
    const cardTitle = document.getElementById("cardDadosEspecificosTitulo");
    const fieldsContainer = document.getElementById("dadosEspecificosFields");
    const resumo = document.getElementById("dadosEspecificosResumo");

    if (!configNode || !categoriaSelect || !marcaSelect || !card || !fieldsContainer) {
        return;
    }

    let config = {};

    try {
        config = JSON.parse(configNode.textContent || "{}");
    } catch (error) {
        config = {};
    }

    const perfis = config.perfis || {};
    const todasMarcas = Array.isArray(config.marcas) ? config.marcas : [];
    const dadosIniciais = config.dadosEspecificos || {};
    const perfilState = {
        initialCategoryId: categoriaSelect.value || "",
    };

    function normalize(value) {
        return String(value || "")
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, "_")
            .replace(/^_+|_+$/g, "")
            .replace(/s$/, "");
    }

    function currentCategoryOption() {
        return categoriaSelect.options[categoriaSelect.selectedIndex] || null;
    }

    function currentCategoryName() {
        const option = currentCategoryOption();
        return option ? option.textContent.trim() : "";
    }

    function resolveProfile() {
        const categoryOption = currentCategoryOption();
        const explicitProfileKey = categoryOption?.dataset?.profileKey;

        if (explicitProfileKey && perfis[explicitProfileKey]) {
            return [explicitProfileKey, perfis[explicitProfileKey]];
        }

        const categoryName = currentCategoryName();
        const normalized = normalize(categoryName);

        return Object.entries(perfis).find(([key, profile]) => {
            if (normalize(key) === normalized) {
                return true;
            }

            return (profile.aliases || []).some((alias) => normalize(alias) === normalized);
        }) || null;
    }

    function collectCurrentSpecificValues() {
        const values = {};

        fieldsContainer.querySelectorAll("[name^='dados_especificos']").forEach((input) => {
            const match = input.name.match(/dados_especificos\[(.+)\]/);
            if (!match) return;
            values[match[1]] = input.value;
        });

        return values;
    }

    function resetModeloSelect() {
        if (!modeloSelect) return;
        modeloSelect.innerHTML = '<option value="">Selecione primeiro uma marca</option>';
        modeloSelect.disabled = true;
    }

    function createInputElement(field, value) {
        const inputName = `dados_especificos[${field.name}]`;
        const baseClass = field.type === "textarea" ? "form-control" : "form-control";
        let control;

        if (field.type === "select") {
            control = document.createElement("select");
            control.className = "form-select";
            control.name = inputName;
            if (field.required) control.required = true;

            const placeholder = document.createElement("option");
            placeholder.value = "";
            placeholder.textContent = "Selecione";
            control.appendChild(placeholder);

            (field.options || []).forEach((option) => {
                const opt = document.createElement("option");
                if (typeof option === "object") {
                    opt.value = option.value;
                    opt.textContent = option.label || option.value;
                } else {
                    opt.value = option;
                    opt.textContent = option;
                }

                if (String(opt.value) === String(value ?? "")) {
                    opt.selected = true;
                }

                control.appendChild(opt);
            });

            return control;
        }

        if (field.type === "textarea") {
            control = document.createElement("textarea");
            control.className = baseClass;
            control.name = inputName;
            control.rows = field.rows || 2;
            if (field.required) control.required = true;
            if (field.placeholder) control.placeholder = field.placeholder;
            control.value = value ?? "";
            return control;
        }

        control = document.createElement("input");
        control.className = baseClass;
        control.type = field.type || "text";
        control.name = inputName;
        if (field.required) control.required = true;
        if (field.placeholder) control.placeholder = field.placeholder;
        if (field.min !== undefined) control.min = field.min;
        if (field.max !== undefined) control.max = field.max;
        if (field.step !== undefined) control.step = field.step;
        control.value = value ?? "";

        return control;
    }
    
    function renderSpecificFields() {
        const resolved = resolveProfile();
        const currentValues = collectCurrentSpecificValues();
        const currentCategoryId = categoriaSelect.value || "";
        const sameCategory = currentCategoryId && currentCategoryId === perfilState.initialCategoryId;
        const values = sameCategory
            ? { ...dadosIniciais, ...currentValues }
            : currentValues;

        fieldsContainer.innerHTML = "";

        if (!resolved) {
            card.classList.add("d-none");
            resumo.classList.add("d-none");
            return;
        }

        const [, profile] = resolved;
        card.classList.remove("d-none");
        cardTitle.textContent = profile.title || "Dados adicionais do ativo";
        resumo.textContent = `Campos específicos carregados para a categoria ${currentCategoryName()}.`;
        resumo.classList.remove("d-none");

        (profile.fields || []).forEach((field) => {
            const wrapper = document.createElement("div");
            wrapper.className = field.col || "col-md-4";

            const label = document.createElement("label");
            label.className = "form-label";
            label.textContent = field.label || field.name;
            if (field.required) {
                label.innerHTML += " <span class=\"text-danger\">*</span>";
            }
            wrapper.appendChild(label);

            const control = createInputElement(field, values[field.name]);

            if (field.suffix) {
                const group = document.createElement("div");
                group.className = "input-group";
                group.appendChild(control);

                const suffix = document.createElement("span");
                suffix.className = "input-group-text";
                suffix.textContent = field.suffix;
                group.appendChild(suffix);
                wrapper.appendChild(group);
            } else {
                wrapper.appendChild(control);
            }

            if (field.help_text) {
                const help = document.createElement("div");
                help.className = "form-text";
                help.textContent = field.help_text;
                wrapper.appendChild(help);
            }

            fieldsContainer.appendChild(wrapper);
        });
    }

    function populateBrandOptions() {
        const selectedCategoryId = categoriaSelect.value;
        const previousBrandId = marcaSelect.value;
        const marcasFiltradas = selectedCategoryId
            ? todasMarcas.filter((marca) => String(marca.categoria_id) === String(selectedCategoryId))
            : [];

        marcaSelect.innerHTML = "";

        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = selectedCategoryId ? "Selecione uma marca" : "Selecione primeiro uma categoria";
        marcaSelect.appendChild(placeholder);

        marcasFiltradas.forEach((marca) => {
            const option = document.createElement("option");
            option.value = marca.id;
            option.textContent = marca.name;
            if (String(previousBrandId) === String(marca.id)) {
                option.selected = true;
            }
            marcaSelect.appendChild(option);
        });

        marcaSelect.disabled = !selectedCategoryId || marcasFiltradas.length === 0;

        const selectedBrandStillValid = marcasFiltradas.some((marca) => String(marca.id) === String(previousBrandId));
        if (!selectedBrandStillValid) {
            marcaSelect.value = "";
            resetModeloSelect();
        }
    }

    categoriaSelect.addEventListener("change", () => {
        populateBrandOptions();
        renderSpecificFields();
    });

    window.AtivoDynamicForm = {
        addBrand(brand) {
            if (!brand || !brand.id) return;
            const exists = todasMarcas.some((item) => String(item.id) === String(brand.id));
            if (!exists) {
                todasMarcas.push({
                    id: brand.id,
                    name: brand.name,
                    categoria_id: brand.categoria_id,
                });
            }
            populateBrandOptions();
        },
        rerenderSpecificFields: renderSpecificFields,
    };

    populateBrandOptions();
    renderSpecificFields();

});
