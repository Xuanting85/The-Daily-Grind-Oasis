$(document).ready(function () {

    $("#loginForm").submit(function () {

        let errorMsg = "";
        let success = true;

        if (!validateEmail($("#email").val())) {
            errorMsg += "Invalid email\n";
            success = false;
        }

        if (!$("#password").val()) {
            errorMsg += "Password is required\n";
            success = false;
        }

        if (!success) {
            alert(errorMsg);
            return false
        }

        return true
    })

    function validateEmail(email) {
        let emailReg = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        return emailReg.test(email);
    }

})