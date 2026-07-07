console.log("assistant.js loaded");

let autoTimer = null;

$(document).on("keyup", "#msg", function () {

    clearTimeout(autoTimer);

    let q = $(this).val().trim();
   
    console.log("Typing:", q);

    if (q.length < 2) {

        $("#autocomplete-box").hide().empty();

        return;

    }

    autoTimer = setTimeout(function () {

        console.log("Calling autocomplete API...");

        $.ajax({

            url: "../api/autocomplete-api.php",

            type: "GET",

            data: {
                q: q
            },

            dataType: "json",

            success: function (data) {

                console.log("API Response:", data);

                let html = "";

                if (Array.isArray(data)) {

                    data.forEach(function (item) {

                        html += `
                            <div class="autocomplete-item">
                                ${item}
                            </div>
                        `;

                    });

                }

                if (html === "") {

                    $("#autocomplete-box")
                        .hide()
                        .empty();

                } else {

                    $("#autocomplete-box")
                        .html(html)
                        .show();

                }

            },

            error: function (xhr, status, error) {

                console.log("Autocomplete AJAX Failed");

                console.log("Status:", status);

                console.log("Error:", error);

                console.log(xhr.responseText);

                $("#autocomplete-box")
                    .hide()
                    .empty();

            }

        });

    }, 250);

});


$(document).on("click", ".autocomplete-item", function () {

    $("#msg").val($(this).text().trim());

    $("#autocomplete-box").hide();

    $("#msg").focus();

    let input = $("#msg")[0];

    input.setSelectionRange(
        input.value.length,
        input.value.length
    );

});


$("#send").on("click", function () {

    $("#autocomplete-box").hide();

});


$("#msg").on("keydown", function (e) {

    if (e.key === "Enter") {

        $("#autocomplete-box").hide();

    }

});


$(document).on("click", function (e) {

    if (!$(e.target).closest("#msg,#autocomplete-box").length) {

        $("#autocomplete-box").hide();

    }

});