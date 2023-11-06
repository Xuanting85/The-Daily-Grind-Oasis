// For Edit/Update Product Modal
$(document).ready(function () {
    $('.editBtn').click(function () {
        // Show the edit form
        $('#modalEditForm').modal('show');

        // Get the row data
        $tr = $(this).closest('tr');
        var data = $tr.find("td").map(function () {
            return $(this).text();
        }).get();

        // Populate the edit form with existing data retrieved from row
        $('#uid').val(data[0]);
        $('#uname').val(data[1]);
        $('#uimg').attr('src', data[2]);
        $('#udescription').val(data[3]);
        $('#uprice').val(data[4]);
        $('#ubean_species').val(data[5]);
        $('#ucountry').val(data[6]);

        var acidityValue = data[7];
        $('input[name="acidity_rating"]').each(function () {
            if ($(this).val() == acidityValue) {
                $(this).prop('checked', true);
            } else {
                $(this).prop('checked', false);
            }
        });

        $('#uroast').val(data[8]);

        var strengthValue = data[9];
        $('input[name="strength_rating"]').each(function () {
            if ($(this).val() == strengthValue) {
                $(this).prop('checked', true);
            } else {
                $(this).prop('checked', false);
            }
        });

        $('#ucid').val(data[10]);
    });
});


// For Delete Product Modal
$(document).ready(function () {
    $('.delBtn').click(function () {
        // Show the delete form
        $('#modalDeleteForm').modal('show');

        // Get the row data
        $tr = $(this).closest('tr');
        var data = $tr.children("td").map(function () {
            return $(this).text();
        }).get();

        // Populate the delete form with existing data retrieved from the row
        $('#delId').val(data[0]);
        $('#delName').text(data[1]);
    });
});
