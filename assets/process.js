var $ = require('jquery');
global.$ = global.jQuery = $;

require('datatables.net');

$(document).ready(function() {
    
    $('#destinationInput').on('keyup', debounce(function() {
        var inputValue = $(this).val();
        if (inputValue.trim() !== '') {
            fetch('/search-destinations', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({term: inputValue})
            })
            .then(response => response.json())
            .then(data => {
                //$('#destination').empty().append('<option value="">Veuillez Selectionner une déstination...</option>');
                $('#destination').empty();
                    $.each(data, function(index, item) {
                        $('#destination').append(new Option(item.text, item.id));
                    });
            });
        } else {
            $('#destination').empty();
        }    
    }, 250));

    //Sacs Table 
    var table = $('#dataTable').DataTable({
        paging: false,
        searching: false,
        info: false,
        language: {
            emptyTable: "Aucune donnée disponible"
        }
    });

    updateRowCount();
    function updateRowCount() {
        var totalRows = table.rows().count();
        $('#codeCount').text(totalRows);
    }

    const $destination = $('#destination');
    const $inputCode = $('#inputCode');
    const fetchParcels = () => {
        const destination = $destination.val();
        const code = $inputCode.val();

        fetch('/get-parcels', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({destination: destination, code: code})
        })
        .then(response => response.json())
        .then(data => {
            if (data.errorMessage) {
                const codeElement = $('<code>').text(data.errorMessage);
                $('#parcelErrorMessage').empty().append(codeElement);
                $('#sacsDisplay').hide();
            } else {
                $('#parcelErrorMessage').empty();
                fillDataTable(data.parcels);
                $('#sacsDisplay').show();
            }
        })
        .catch(error => console.error('Error:', error));
    };

    function fillDataTable(parcels) {
        table.clear();
        parcels.forEach(parcel => {
            table.row.add([
                parcel.parcelBarCode, 
                parcel.recipient,
                parcel.scanDate,
            ]).draw(false);
            updateRowCount();
        });
    }

    $(document).on('click', '#btnSearchByDestination', function() {
        $('#sacsDisplay').hide();
        $('#inputCode').val('');
        fetchParcels();
    });
    $(document).on('click', '#btnSearchBySacCode', function() {
        $('#sacsDisplay').hide();
        $('#destinationInput').val('');
        $('#destination').empty();
        fetchParcels();
    });

    function sendParcelsData(parcels) {
        $.ajax({
            url: '/create-exit-bag',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ parcels: parcels }),
            success: function(response) {
                if(response.success) {
                    window.location.href = '/exit/bag/' + response.exitBagId;
                } else {
                    //TODO Handle error
                    console.log("Error creating exit bag");
                }
            },
            error: function(xhr, status, error) {
                console.error("An error occurred: " + error);
            }
        });
    }

    $(document).on('click', '#saveExitBag', function() {
        var parcels = [];
        table.rows().every(function() {
            var data = this.data();
            parcels.push({
                parcelBarCode: data[0]
            });
        });
        sendParcelsData(parcels);
    });
});

// Debounce function to limit how often a function can run
function debounce(func, wait, immediate) {
    var timeout;
    return function() {
        var context = this, args = arguments;
        var later = function() {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };
        var callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func.apply(context, args);
    };
}