// Adding Input Fields For Daily Tallies
let count = 0;
function addFields() {
    var container = document.getElementById("container");

    var row = document.createElement("div");
    row.className = "d-flex flex-row";
    row.id = "row_" + count;

    var input2 = document.createElement("input");
    input2.type = "date";
    input2.name = "input2_" + count;
    input2.className = "form-control w-25 mt-2 me-2";
    input2.required = true;
    row.appendChild(input2);

    var input = document.createElement("select");
    input.name = "input_" + count;
    input.className = "form-control me-2 mt-2 w-25";
    ["HIV", "HBsAg", "Syphilis"].forEach(option => {
        var typeOption = document.createElement("option");
        typeOption.value = option;
        typeOption.text = option;
        input.appendChild(typeOption);
    });
    row.appendChild(input);

    var input3 = document.createElement("select");
    input3.name = "input3_" + count;
    input3.className = "form-control mt-2 me-2 w-25 text-uppercase";
    input3.required = true;
    ["MSM", "MSW", "M", "F", "FSW", "PREG"].forEach(category => {
        var option = document.createElement("option");
        option.value = category;
        option.text = category;
        input3.appendChild(option);
    });
    row.appendChild(input3);

    var input4 = document.createElement("input");
    input4.type = "number";
    input4.name = "input4_" + count;
    input4.className = "form-control w-25 mt-2 me-2";
    input4.required = true;
    row.appendChild(input4);

    container.appendChild(row);
    
    document.getElementById("count").value = count + 1;
    count++;
}

document.getElementById('removeInputBtn').addEventListener('click', function() {
    if (count > 0) {
        count--;
        var rowToRemove = document.getElementById("row_" + count);
        if (rowToRemove) {
            rowToRemove.remove();
        }
        document.getElementById("count").value = count;
    }
});

// Adding Dynamic input for Reactive
let count2 = 0;
function addReactive() {
    var container = document.getElementById("reactiveContainer");

    var row = document.createElement("div");
    row.className = "d-flex flex-row";
    row.id = "row_" + count2;

    var reactiveDate = document.createElement("input");
    reactiveDate.type = "date";
    reactiveDate.name = "reactiveDate_" + count2;
    reactiveDate.className = "form-control mt-2 me-2";
    reactiveDate.required = true;
    row.appendChild(reactiveDate);

    var reactiveType = document.createElement("select");
    reactiveType.name = "reactiveType_" + count2;
    reactiveType.className = "form-control mt-2 me-2";
    reactiveType.required = true;
    ["HIV", "HBsAg", "Syphilis"].forEach(category => {
        var option = document.createElement("option");
        option.value = category;
        option.text = category;
        reactiveType.appendChild(option);
    });
    row.appendChild(reactiveType);

    var reactiveAge = document.createElement("input");
    reactiveAge.type = "number";
    reactiveAge.name = "reactiveAge_" + count2;
    reactiveAge.className = "form-control mt-2 me-2";
    reactiveAge.required = true;
    row.appendChild(reactiveAge);

    var reactive = document.createElement("input");
    reactive.type = "number";
    reactive.name = "reactive_" + count2;
    reactive.className = "form-control mt-2 me-2";
    reactive.required = true;
    row.appendChild(reactive);


    var reactiveGender = document.createElement("select");
    reactiveGender.name = "reactiveGender_" + count2;
    reactiveGender.className = "form-control mt-2 me-2";
    reactiveGender.required = true;
    ["MALE", "FEMALE"].forEach(category => {
        var option = document.createElement("option");
        option.value = category;
        option.text = category;
        reactiveGender.appendChild(option);
    });
    row.appendChild(reactiveGender);

    var reactiveAddress = document.createElement("select");
    reactiveAddress.name = "reactiveAddress_" + count2;
    reactiveAddress.className = "form-control mt-2 me-2";
    reactiveAddress.required = true;
    ["CDO", "NON CDO"].forEach(category => {
        var option = document.createElement("option");
        option.value = category;
        option.text = category;
        reactiveAddress.appendChild(option);
    });
    row.appendChild(reactiveAddress);

    var reactiveRemarks = document.createElement("input");
    reactiveRemarks.type = "text";
    reactiveRemarks.name = "reactiveRemarks_" + count2;
    reactiveRemarks.className = "form-control mt-2 me-2";
    row.appendChild(reactiveRemarks);

    container.appendChild(row);

    count2++;
    document.getElementById("count2").value = count2;
}

document.getElementById('removeInputBtn2').addEventListener('click', function() {
    if (count2 > 0) {
        count2--;
        var rowToRemove = document.getElementById("row_" + count2);
        if (rowToRemove) {
            rowToRemove.remove();
        }
        document.getElementById("count2").value = count2;
    }
});