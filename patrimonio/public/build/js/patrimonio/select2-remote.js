(function (window, document) {
    "use strict";

    let dependencySequence = 0;

    function getJQuery() {
        const jq = window.jQuery;
        return jq && jq.fn && jq.fn.select2 ? jq : null;
    }

    function resolveElement(target) {
        if (!target) return null;
        if (typeof target === "string") return document.querySelector(target);
        if (target.jquery) return target[0] || null;
        return target;
    }

    function optionLabel(item) {
        return String(item?.text ?? item?.name ?? item?.label ?? item?.id ?? "");
    }

    function storeSelectedData(select, item) {
        select._patrimonioSelectedData = item || null;

        const option = select.options[select.selectedIndex];
        if (!option || !item) return;

        if (item.profile_key) option.dataset.profileKey = item.profile_key;
        if (item.area_id != null) option.dataset.areaId = item.area_id;
        if (item.user_id != null) option.dataset.userId = item.user_id;
        if (item.foto_url) option.dataset.fotoUrl = item.foto_url;
    }

    function clear(target, triggerChange = true) {
        const select = resolveElement(target);
        const jq = getJQuery();
        if (!select) return;

        select._patrimonioSelectedData = null;
        select.innerHTML = "";
        select.appendChild(new Option("", "", false, false));

        if (triggerChange && jq) jq(select).val(null).trigger("change");
    }

    function setValue(target, item, triggerChange = true) {
        const select = resolveElement(target);
        const jq = getJQuery();
        if (!select) return;

        if (!item || item.id == null || item.id === "") {
            clear(select, triggerChange);
            return;
        }

        const id = String(item.id);
        let option = Array.from(select.options).find((candidate) => String(candidate.value) === id);

        if (!option) {
            option = new Option(optionLabel(item), id, true, true);
            select.appendChild(option);
        } else {
            option.textContent = optionLabel(item);
            option.selected = true;
        }

        select.disabled = false;
        select.value = id;
        storeSelectedData(select, { ...item, id, text: optionLabel(item) });

        if (triggerChange && jq) jq(select).trigger("change");
    }

    function selectedData(target) {
        const select = resolveElement(target);
        const jq = getJQuery();
        if (!select) return null;

        if (select._patrimonioSelectedData) return select._patrimonioSelectedData;

        if (jq && jq(select).hasClass("select2-hidden-accessible")) {
            return jq(select).select2("data")?.[0] || null;
        }

        const option = select.options[select.selectedIndex];
        if (!option || !option.value) return null;

        return { id: option.value, text: option.textContent?.trim() || "" };
    }

    function init(target, overrides = {}) {
        const select = resolveElement(target);
        const jq = getJQuery();
        if (!select || !jq) return;

        const $select = jq(select);
        const resource = overrides.resource || select.dataset.select2Resource;
        const url = overrides.url || select.dataset.select2Url || (resource ? `/select2/${encodeURIComponent(resource)}` : "");
        if (!url) return;

        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2("destroy");
        }

        const parentSelector = overrides.dependsOn || select.dataset.dependsOn;
        const parentParam = overrides.dependsParam || select.dataset.dependsParam;
        const parent = parentSelector ? document.querySelector(parentSelector) : null;
        const modal = select.closest(".modal");
        const placeholder = overrides.placeholder
            || select.dataset.placeholder
            || select.querySelector('option[value=""]')?.textContent?.trim()
            || "-- Selecione --";
        const manualValue = select.dataset.manualOptionValue;
        const manualText = select.dataset.manualOptionText;

        if (!select.querySelector('option[value=""]')) {
            select.insertBefore(new Option("", "", false, false), select.firstChild);
        }

        $select.select2({
            width: "100%",
            placeholder,
            allowClear: select.dataset.allowClear !== "false",
            dropdownParent: modal ? jq(modal) : undefined,
            minimumInputLength: 0,
            ajax: {
                url,
                dataType: "json",
                delay: 250,
                cache: true,
                data(params) {
                    const query = {
                        q: params.term || "",
                        page: params.page || 1,
                    };

                    if (parent && parentParam) query[parentParam] = parent.value || "";
                    return query;
                },
                processResults(response) {
                    const results = Array.isArray(response?.results) ? [...response.results] : [];
                    if (manualValue && manualText) {
                        results.unshift({ id: manualValue, text: manualText, manual: true });
                    }
                    return {
                        results,
                        pagination: { more: Boolean(response?.pagination?.more) },
                    };
                },
            },
            language: {
                searching: () => "Pesquisando na base de dados...",
                loadingMore: () => "Carregando mais resultados...",
                noResults: () => "Nenhum resultado encontrado",
                errorLoading: () => "N\u00e3o foi poss\u00edvel carregar os resultados",
            },
        });

        $select
            .off("change.patrimonioRemote select2:select.patrimonioRemote select2:clear.patrimonioRemote")
            .on("change.patrimonioRemote", () => {
                const data = $select.select2("data")?.[0];
                storeSelectedData(select, data?.id ? data : null);
            })
            .on("select2:select.patrimonioRemote", (event) => storeSelectedData(select, event.params.data))
            .on("select2:clear.patrimonioRemote", () => {
                select._patrimonioSelectedData = null;
            });

        if (parent) {
            if (select._patrimonioDependencyParent && select._patrimonioDependencyNamespace) {
                jq(select._patrimonioDependencyParent).off(`change${select._patrimonioDependencyNamespace}`);
            }

            const namespace = `.patrimonioDependency${++dependencySequence}`;
            select._patrimonioDependencyParent = parent;
            select._patrimonioDependencyNamespace = namespace;
            jq(parent).off(`change${namespace}`).on(`change${namespace}`, function () {
                clear(select);
                select.disabled = !this.value;
            });

            if (!parent.value && !select.value) select.disabled = true;
        }

        select.dataset.remoteSelect2Initialized = "true";
    }

    function initAll(root = document) {
        root.querySelectorAll(".js-remote-select2").forEach((select) => init(select));
    }

    window.PatrimonioSelect2 = {
        init,
        initAll,
        setValue,
        clear,
        selectedData,
    };

    document.addEventListener("DOMContentLoaded", () => initAll());
})(window, document);
