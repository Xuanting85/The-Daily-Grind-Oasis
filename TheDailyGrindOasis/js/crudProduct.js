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
        $('#uid').val(data[0]); // product_id
        $('#uname').val(data[1]); // pname
        $('#uimg').attr('src', data[2]); // pimage
        $('#udescription').val(data[3]); // pdescription
        $('#uprice').val(data[4]); // pprice
        $('#ubean_species').val(data[5]); // bean_species
        $('#ucountry').val(data[6]); // country_origin
        $('#uacidity').val(data[7]); // acidity
        $('#uroast').val(data[8]); // roast
        $('#ustrength').val(data[9]); // strength
        $('#ucid').val(data[10]); // category_id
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
