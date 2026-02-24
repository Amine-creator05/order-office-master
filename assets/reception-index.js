var $ = require('jquery');
global.$ = global.jQuery = $;

require('datatables.net-bs4');
require('datatables.net-bs4/css/dataTables.bootstrap4.min.css');


$(document).ready(function() {

    $('#dataTableBags').DataTable({
        dom: "<'row'<'col-sm-4'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        language: {
            emptyTable: "Aucune donnée disponible",
            info: "Page _PAGE_ de _PAGES_",
            search: "Recherche"
        }
    });
});





