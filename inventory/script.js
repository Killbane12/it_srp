// // Set current month
// document.getElementById("request_month").value = new Date().getMonth() + 1;
//
// // Display current date
// const dateTime = new Date().toDateString();
// document.getElementById("current_date").innerHTML = 'Today is : ' + dateTime;


// Button for testing purposes to disable input fields on director's view
function directorView() {
    for (i = 1; i < 25; i++) {
        if (document.getElementById("item_name_" + i)) {
            const itemName = document.getElementById("item_name_" + i);
            itemName.disabled = true;
            itemName.style.outline = "none";
            itemName.style.border = "1px solid #ccc";
            itemName.style.backgroundColor = "#80808036";
            itemName.classList.add('disabled');

            const avlAmount = document.getElementById("avl_amt_" + i);
            avlAmount.disabled = true;
            avlAmount.style.outline = "none";
            avlAmount.style.border = "1px solid #ccc";
            avlAmount.style.backgroundColor = "#80808036";
            avlAmount.classList.add('disabled');
            // const tds = document.querySelectorAll('input');
            // tds.forEach((td) => {
            //     td.style.setProperty('--input_outline', '#00ff00');
            // });

            // let selector = 'span[redLabel="required_star' + i + '"]';
            let selector = 'span[redLabel="required_star"]';
            let elements = document.querySelectorAll(selector);
            for (var j = 0; j < elements.length; j++) {
                elements[j].style.display = 'table-cell';
            }

            // document.querySelector('span[redLabel="required_star' + i + '"]').style.display='none';
        }
    }
}


$('#request_form').on('keyup keypress', function (e) {
    let keyCode = e.keyCode || e.which;
    if (keyCode === 13) {
        let scrollPosition = window.scrollY;
        formValidation(scrollPosition);
        e.preventDefault();
        return false;
    }
});


// Trigger addNewItemField() when 'ADD NEW ITEM' button is clicked
document.getElementById("new_item_btn").addEventListener("click", function (event) {
    event.preventDefault();
    addNewItemField();

    // Scroll to bottom of the page to show the newly added item field
    window.scrollTo({top: document.body.scrollHeight, behavior: 'smooth'})
});


// Trigger submitItemRequest() when 'SUBMIT' button is clicked
document.getElementById("submitBtn_requestItem").addEventListener("click", function (event) {
    event.preventDefault()

    Swal.fire({
        title: "Confirm Submission",
        html: "Please double-check your request. <br> Are you sure you want to submit?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Continue",
        cancelButtonText: "Cancel",
        allowOutsideClick: false,
        didClose: () => window.scrollTo(0, 0)
    }).then((result) => {
        if (result.isConfirmed) {
            // User confirmed, proceed with submission
            formValidation(0);
            // scrollToTop();

        }
    });

//     TODO : Include function to check and display if there are empty fields that are marked as required

    // return false;
});


function scrollToTop() {
    if ('scrollBehavior' in document.documentElement.style) {
        window.scrollTo({top: 0, behavior: 'smooth'});
    } else {
        // Fallback for older browsers that don't support smooth scrolling
        window.scrollTo(0, 0);
    }
}


function formValidation(y) {
    let employeeDetailsValidity = null;

    const empName = document.getElementById("emp_name");
    const empDesignation = document.getElementById("emp_designation");
    const empId = document.getElementById("emp_id");
    const empDivision = document.getElementById("division");

    if (empId.validity.valueMissing || empName.validity.valueMissing || empDesignation.validity.valueMissing || empDivision.validity.valueMissing) {
        employeeDetailsValidity = false;
    } else {
        employeeDetailsValidity = true;
    }

    if (employeeDetailsValidity) {
        // alert("test")
        submitItemRequest();
    } else {
        Swal.fire({
            didOpen: () => window.scrollTo(0, y),
            title: "Empty Employee Details",
            text: "The employee details fields have not been filled. Please fill them and try submitting again",
            icon: "error",
            didClose: () => window.scrollTo(0, y)
        });
        return employeeDetailsValidity;
    }
}


let input = 4;  //global variable to use as base for incrementing IDs of input fields
function addNewItemField() {
    if (input <= 25) {
        document.getElementById("add_new_item")
            .insertAdjacentHTML("beforebegin",
                "<div class=\"item_field withFrame\">\n" +
                "                <span class=\"item_label\">Item " + input + " </span>\n" +
                "                <table class=\"item_field_table\">\n" +
                "                    <tbody>\n" +
                "                    <tr>\n" +
                "                        <td colspan=\"3\" class=\"item_desc\">\n" +
                "                            <input class=\"item_name\" id=\"item_name_" + input + "\" name=\"item_name\" placeholder=\"Item name/description\" type=\"text\" required>\n" +
                "                            <span style=\"font-size: 0.75em\">Required</span><span class=\"required_star\"> * </span>\n" +
                "                        </td>\n" +
                "                    <tr>\n" +
                "                        <td class=\"avl amt\">\n" +
                "                            <input class=\"available amount\" id=\"avl_amt_" + input + "\" name=\"avl_amt\" placeholder=\"Currently available amount\" type=\"text\" required>\n" +
                "                            <span style=\"font-size: 0.75em\">Required</span><span class=\"required_star\"> * </span>\n" +
                "                        </td>\n" +
                "                        <td class=\"req amt\">\n" +
                "                            <input class=\"required amount\" id=\"req_amt_" + input + "\" name=\"avail\" placeholder=\"Required amount\" type=\"text\" required>\n" +
                "                            <span style=\"font-size: 0.75em\">Required</span><span class=\"required_star\"> * </span>\n" +
                "                        </td>\n" +
                "                    </tr>\n" +
                "                    </tbody>\n" +
                "\n" +
                "                </table>\n" +
                "            </div>");
        input += 1;

    } else {
        // alert("Only maximum of 25 item can be requested.")
        Swal.fire({
            title: "Maximum item count reached",
            text: "You can request only 25 different items at a time.",
            icon: "error",
        });
    }
}


function submitItemRequest() {
    // Initialize an array to store the data for each item
    let itemData = [];

    const empName = document.getElementById("emp_name").value;
    const empDesignation = document.getElementById("emp_designation").value;
    const empId = document.getElementById("emp_id").value;
    const empDivision = document.getElementById("division").value;
    let errorOccurred = false;

    // Create three sets of dummy data
    for (let i = 1; i <= 25; i++) {
        const nameField = document.getElementById("item_name_" + i);
        const currentAmountField = document.getElementById("avl_amt_" + i);
        const requiredAmountField = document.getElementById("req_amt_" + i);

        if (nameField && currentAmountField && requiredAmountField) {
            if (nameField.value !== '' && currentAmountField.value !== '' && requiredAmountField.value !== '') {
                const item = {
                    item_desc: nameField.value,
                    current_amount: currentAmountField.value,
                    required_amount: requiredAmountField.value
                };

                itemData.push(item);
            } else {
                errorOccurred = true; // Set the error flag
                break; // Exit the loop
                //     Swal.fire({
                //         title: "No data input",
                //         text: "You haven't input any data",
                //         icon: "question",
                //         showCancelButton: false,
                //         confirmButtonText: "OK",
                //     }).then((result) => {
                //         if (result.isConfirmed) {
                //             // User confirmed, proceed with submission
                //             submitItemRequest();
                //         }
                //     });
            }
        }
    }
    $.ajax({
        type: "POST",
        url: "process_item_request_submit.php",
        data: {
            emp_name: empName,
            emp_designation: empDesignation,
            emp_id: empId,
            emp_division: empDivision,
            // request_month: requestMonth,
            // no_of_employees: noOfEmployees,
            itemData: itemData
        },
        success: function (response) {
            if (response === "success") {
                // Display a success message with SweetAlert2
                Swal.fire({
                    title: "Success",
                    text: "Your request has been submitted successfully.",
                    icon: "success",
                });
            } else {
                // Display custom error messages based on the PHP response
                if (response === "error_prepare") {
                    Swal.fire({
                        title: "Error",
                        text: "An error occurred while preparing the statement. Please contact IT support for assistance.",
                        icon: "error",
                    });
                } else if (response === "error_data_insert") {
                    Swal.fire({
                        title: "Error",
                        text: "An error occurred while inserting data. Please double-check your input and try again.",
                        icon: "error",
                    });
                } else if (response === "error_invalid_data") {
                    Swal.fire({
                        title: "Error",
                        text: "You haven't filled any item details. You have to fill at least ONE item field.",
                        icon: "error",
                    });
                } else if (response === "error_employee_insert") {
                    Swal.fire({
                        title: "Error",
                        text: "Employee data insertion failed",
                        icon: "error",
                    });
                } else if (response === "error_employee_prepare") {
                    Swal.fire({
                        title: "Error",
                        text: "Error occurred preparing employee statement. Please contact IT support for assistance.",
                        icon: "error",
                    });
                } else if (response === "error_employee_details_blank") {
                    Swal.fire({
                        title: "Empty Employee Details",
                        text: "The employee details fields have not been filled. Please fill them and try submitting again",
                        icon: "error",
                    });
                } else {
                    // Handle any other error situations
                    Swal.fire({
                        title: "Error",
                        text: "An unknown error occurred. Please contact IT support for assistance.",
                        icon: "error",
                    });
                }
            }
        },
        error: function () {
            // Display a generic error message with SweetAlert2
            Swal.fire({
                title: "Error",
                text: "An error occurred while processing your request. Please contact IT support for assistance.",
                icon: "error",
            });
        }
    });

    // Access and display the values for each item in the itemData array
    itemData.forEach((item, index) => {
        console.log(`Item ${index + 1}:`);
        console.log(`Name: ${item.emp_name}`);
        console.log(`Name: ${item.item_desc}`);
        console.log(`Amount: ${item.current_amount}`);
        console.log(`Quantity: ${item.required_amount}`);
        console.log("--------");
    });


}



