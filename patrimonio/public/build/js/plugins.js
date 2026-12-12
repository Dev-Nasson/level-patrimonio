/*
Template Name: Velzon - Admin & Dashboard Template
Author: Themesbrand
Version: 4.3.0
Website: https://Themesbrand.com/
Contact: Themesbrand@gmail.com
File: Common Plugins Js File
*/

(function () {
    "use strict";

    var needsToast = document.querySelector("[toast-list], [data-toast]");
    var needsChoices = document.querySelector("[data-choices]");
    var needsFlatpickr = document.querySelector("[data-provider]");

    if (!(needsToast || needsChoices || needsFlatpickr)) {
        return;
    }

    function writeStyle(href) {
        document.writeln("<link rel='stylesheet' href='" + href + "' />");
    }

    function writeScript(src) {
        document.writeln("<script type='text/javascript' src='" + src + "'><\/script>");
    }

    if (needsToast) {
        writeStyle("/build/libs/toastify-js/src/toastify.css");
        writeScript("/build/libs/toastify-js/src/toastify.js");
    }

    if (needsChoices) {
        writeStyle("/build/libs/choices.js/public/assets/styles/choices.min.css");
        writeScript("/build/libs/choices.js/public/assets/scripts/choices.min.js");
    }

    if (needsFlatpickr) {
        writeStyle("/build/libs/flatpickr/flatpickr.min.css");
        writeScript("/build/libs/flatpickr/flatpickr.min.js");
    }
})();
