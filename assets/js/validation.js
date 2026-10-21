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