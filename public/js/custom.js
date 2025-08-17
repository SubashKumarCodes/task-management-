
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content'),
    }
}); 

function deleteRow(aTag,id){
    event.preventDefault();

    tag = $(aTag);
    url = tag.attr("href");


    if(confirm('Are you sure want to delete')){
        $.ajax({
            type: "DELETE",
            url: url,
            dataType: "json",
            success: function (response) {
                if(response.success){
                    table.ajax.reload();
                }
            },
        });
    }
}



$(document).ready(function(){
    $(".datepickr").flatpickr();

    //init tomselect
    var settings = {
        placeholder : "Select an option",
        plugins : {
            clear_button:true,
            remove_button:true
        }
        
    };

    new TomSelect('.tomselect',settings);
});
