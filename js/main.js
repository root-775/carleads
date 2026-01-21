document.addEventListener("DOMContentLoaded", function () {


    $('#inputPhoneNumber').on('keydown', function (e) {
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13]) !== -1 || (e.keyCode === 65 && e.ctrlKey === true) || (e.keyCode >= 35 && e.keyCode <= 39)) {
            return;
        }

        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) &&
            (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });

    $("#carForm").submit(function (e) {

        e.preventDefault();

        var form = $(this);
        var actionUrl = site_url + form.attr('action');


        $.ajax({
            url: actionUrl,
            type: "POST",
            data: form.serialize(),
            dataType: 'json',
            success: function (data) {
                $("#validation-error").removeClass("d-none");
                $("#validation-error div")
                    .removeClass("alert-danger alert-success")
                    .addClass(data.ok ? "alert-success" : "alert-danger")
                    .html(data.message);

                if (data.ok) {
                    $('#carForm')[0].reset();
                }
            },
            error: function(){
               $("#validation-error").removeClass("d-none");
                $("#validation-error div").addClass("alert-danger").html("Server error. Please try again.");
            },
            complete: function () {
                setTimeout(() => {
                    $("#validation-error").addClass("d-none");
                }, 10000);
            }
        });

    });

});