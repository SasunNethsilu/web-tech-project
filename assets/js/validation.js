function validateLogin() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if(email == '' || password == ''){
        alert("Email and Password are required!");
        return false;
    }

    return true;
}

function validateRegister(){
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirm_pass = document.getElementById("confirm_password").value;

    if (name == "" || email == "" || password == "" || confirm_pass == "") {
        alert("All fields must be filled!");
        return false;
    }

    if (password != confirm_pass) {
        alert("Passwords do not match!");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long!");
        return false;
    }

    return true;
}

function validateListing() {
    let title       = document.getElementById("title").value.trim();
    let categoryId  = document.getElementById("category_id").value;
    let condition   = document.getElementById("condition").value;
    let price       = parseFloat(document.getElementById("price").value);
    let description = document.getElementById("description").value.trim();
    let imageInput  = document.getElementById("image");

    if (title === "") {
        alert("Please enter a title for your listing.");
        document.getElementById("title").focus();
        return false;
    }

    if (categoryId === "") {
        alert("Please select a category.");
        document.getElementById("category_id").focus();
        return false;
    }

    if (condition === "") {
        alert("Please select the condition of the item.");
        document.getElementById("condition").focus();
        return false;
    }

    if (isNaN(price) || price <= 0) {
        alert("Please enter a valid price greater than zero.");
        document.getElementById("price").focus();
        return false;
    }

    if (description === "") {
        alert("Please enter a description.");
        document.getElementById("description").focus();
        return false;
    }

    if (imageInput.files.length > 0) {
        let file = imageInput.files[0];
        let maxSizeBytes = 2 * 1024 * 1024;

        if (file.size > maxSizeBytes) {
            alert("The selected photo exceeds the 2 MB limit.");
            return false;
        }
    }

    return true;
}