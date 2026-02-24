var $ = require('jquery');
global.$ = global.jQuery = $;

require('datatables.net');

$(document).ready(function() {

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
        var maxExpeditionNbrBags = parseInt($('#maxExpeditionNbrBags').text());
        $('#codeCount').text(totalRows);
        if (totalRows == 0) {
            $('#sacsDisplay').hide();
        }
        if (maxExpeditionNbrBags !== 0 && totalRows >= maxExpeditionNbrBags) {
            $('#parcelErrorMessage').show();
            $('#inputCode').prop('disabled', true);
        } else {
            $('#parcelErrorMessage').hide();
            $('#inputCode').prop('disabled', false);
        }
    }
    
    $('#inputCode').on('keypress', function(e) {
        if (e.which == 13) { // Enter key pressed
            var inputValue = $(this).val().trim();

            //VALIDATIONS : INPUT NOT EMPTY
            if (!inputValue) {
                $('#emptyInputModal').modal('show');
            } else {
            //VALIDATIONS : INPUT LENGTH BAR CODE 13 
                if (inputValue.length != 13) {
                    $('#invalidFormatModal').modal('show');
                } else {
            //VALIDATIONS : NOT DUPLICATED INPUT
                    var exists = false;
                    table.rows().every(function() {
                        var data = this.data();
                        if (data[0] === inputValue) {
                            exists = true;
                            return;
                        }
                    });
                    if (exists) {
                        $('#duplicateInputModal').modal('show');
                    } else {
            // VALIDATIONS : VERIFY CODE EXIT AND CODE NOT ALREADY EXPEDIATED
                        fetch('/verify-code-for-expedition', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({exitBagCode: inputValue})
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                $('#ErrorExitBagCode').modal('show');
                            } else {
            // INSERT NEW ROW INTO EXIT BAGS TABLE
                                var checkboxId = "checkbox" + inputValue; // Unique ID for each checkbox
                                var checkboxHtml = '<div class="custom-control custom-checkbox">' +
                                                '<input type="checkbox" class="custom-control-input" id="' + checkboxId + '">' +
                                                '<label class="custom-control-label" for="' + checkboxId + '"></label>' +
                                                '</div>';
                                table.row.add([
                                    data.lotCode,
                                    data.destination.recipientCode,
                                    data.createdAt,
                                    checkboxHtml
                                ]).draw();
                                updateRowCount();
                                $('#inputCode').val('');
                                $('#sacsDisplay').show();
                            }
                        })
                        .catch(error => console.error('Error:', error));
                    }
                }    
            }
        }
    });

    $(document).on('click', '#deleteBtn', function() {
        // Check if any checkboxes are selected
        var anyChecked = table.$('input[type="checkbox"]:checked').length > 0;

        if (anyChecked) {
            // If at least one checkbox is checked, show the confirmation modal
            $('#deleteConfirmationModal').modal('show');
        } else {
            $('#deleteNoSelectedRowsModal').modal('show'); // Show the modal for no selected rows 
        }
    });

    $(document).on('click', '#confirmDelete', function() {
        table.rows().every(function() {
            var row = this.node();
            if ($(row).find('input[type="checkbox"]').prop('checked')) {
                table.row(this).remove();
            }
        });
        table.draw();
        updateRowCount();

        // Hide the confirmation modal after deletion
        $('#deleteConfirmationModal').modal('hide');
    });

    function sendExigBagsData(exitBags) {
        $.ajax({
            url: '/create-expedition-bag',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ exitBags: exitBags }),
            success: function(response) {
                if(response.success) {
                    window.location.href = '/expedition/bag/' + response.expeditionBagId;
                } else {
                    //TODO Handle error
                    console.log("Error creating expedition bag");
                }
            },
            error: function(xhr, status, error) {
                console.error("An error occurred: " + error);
            }
        });
    }

    $(document).on('click', '#saveExpeditionBag', function() {
        var exitBags = [];
        table.rows().every(function() {
            var data = this.data();
            exitBags.push({
                exitBagBarCode: data[0]
            });
        });
        sendExigBagsData(exitBags);
    });

});