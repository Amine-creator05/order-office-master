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
        $('#codeCount').text(totalRows);
        if (totalRows == 0) {
            document.getElementById('deleteBtn').disabled = true;
            document.getElementById('submitBtn').disabled = true;
        } else {
            document.getElementById('deleteBtn').disabled = false;
            document.getElementById('submitBtn').disabled = false;
        }
    }

    function extractSenderCodeAndRecipientAndLotNumber(inputValue) {
        let senderCode = inputValue.substring(0, 2); // Extract the first 2 letters
        let lotNumber = inputValue.substring(7, 11); // Extract the 4 digits before "MA"
        let recipientCode = inputValue.substring(2, 7); // Extract the 5 after 2 letters

        return { senderCode, lotNumber, recipientCode };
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
            //TODO VALIDATIONS : CODE DOESN'T ALREADY EXIST IN DATABASE            
            // VALIDATIONS : VALID DESTINATION
                        let { senderCode, lotNumber, recipientCode } = extractSenderCodeAndRecipientAndLotNumber(inputValue);
                        fetch('/verify-recipient', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({recipientCode: recipientCode})
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.exists) {
                                $('#ErrorInvalidDestinationModal').modal('show');
                            } else {
            // VALIDATIONS : IF LOT NUMBER AND SENDOR ARE INDETICAL TO PREVIOUS ROW
                                if (table.data().count() > 0) {
                                    var firstRowData = table.row(0).data();
                                    let { senderCode: previousSenderCode, lotNumber: previousLotNumber,  recipientCode: previousRecipientCode } = extractSenderCodeAndRecipientAndLotNumber(firstRowData[0]);
                                    if (previousSenderCode !== senderCode) {
                                        $('#ErrordifferentSendorCodeModal').modal('show');
                                        return;
                                    }
                                    if(previousLotNumber !== lotNumber) {
                                        $('#ErrordifferentLotNumberModal').modal('show');
                                        return;
                                    }
                                } else {
                                    // Update the sendor dropdown (select) and input field for the first insertion
                                    $('#entry_bag_sendor').val(senderCode).trigger('change');
                                    $('#entry_bag_lotNumber').val(lotNumber);
                                }
            // INSERT NEW ROW INTO PARCEL TABLE
                                var now = new Date();
                                var currentDate = now.toISOString().slice(0, 10) + ' ' + now.toTimeString().slice(0, 8); // Format YYYY-MM-DD HH:MM:SS

                                // Generate checkbox HTML
                                var checkboxId = "checkbox" + inputValue; // Unique ID for each checkbox
                                var checkboxHtml = '<div class="custom-control custom-checkbox">' +
                                                '<input type="checkbox" class="custom-control-input" id="' + checkboxId + '">' +
                                                '<label class="custom-control-label" for="' + checkboxId + '"></label>' +
                                                '</div>';

                                table.row.add([
                                    inputValue,
                                    recipientCode,
                                    currentDate,
                                    checkboxHtml
                                ]).draw(false); // false keeps the current paging position
                                updateRowCount(); // Update the row count
                                $('#inputCode').val(''); // Clear the input field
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

    // Listen for confirmation of deletion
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

    //FORM SUBMIT
    document.getElementById('entryBagForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var parcels = [];
        table.rows().every(function() {
            var data = this.data();
            parcels.push({
                parcelBarCode: data[0],
                recipient: data[1],
                scanDate: data[2]
            });
        });
    
        // Convert parcels data to a JSON string
        var parcelsJson = JSON.stringify(parcels);
    
        // Create a new hidden input to store the JSON data
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'parcels';
        input.value = parcelsJson;
    
        this.appendChild(input);
        this.submit();
        
    });

});





