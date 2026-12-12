<script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ URL::asset('build/js/plugins.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
<script src="{{ URL::asset('build/js/patrimonio/select2-remote.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;

        const initStandaloneSelects = function () {
            jQuery('.js-example-basic-single').not('.js-remote-select2').each(function () {
                const $select = jQuery(this);
                if ($select.closest('.modal').length) return;

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    width: '100%'
                });
            });
        };

        initStandaloneSelects();

        jQuery(document).on('shown.bs.modal', '.modal', function () {
            const $modal = jQuery(this);
            const $selects = $modal.find('.js-example-basic-single').not('.js-remote-select2');

            if (!$selects.length) return;

            $selects.each(function () {
                const $select = jQuery(this);

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    dropdownParent: $modal,
                    width: '100%'
                });
            });
        });
    });
</script>

@yield('script')
@yield('script-bottom')
