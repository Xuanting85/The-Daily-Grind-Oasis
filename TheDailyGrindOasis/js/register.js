$(document).ready(function () {


    $("#password_cnfm").keyup(matchPwd);
    $("#password").keyup(matchPwd);

    $("#registerForm").submit(function () {

        let errorMsg = "";
        let success = true;

        // if(!$("lname").val()){
        //     errorMsg += "Last Name is required\n";
        //     success = false;
        // }

        if ($("#contact").val().length !== 8) {
            errorMsg += "Invalid contact number\n";
            success = false;
        }

        if (!matchPwd()) {
            errorMsg += "Passwords must match\n";
            success = false;
        }

        if (!validateEmail($("#email").val())) {
            errorMsg += "Invalid email\n";
            success = false;
        }

        if (!success) {
            alert(errorMsg);
            return false
        }

        return true
    })


    function matchPwd() {
        if ($("#password_cnfm").val() !== $("#password").val()) {
            $("#password_cnfm").next().css("display", "block");
            return false
        } else {
            $("#password_cnfm").next().css("display", "none");
            return true
        }
    }

    function validateEmail(email) {
        let emailReg = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
        return emailReg.test(email);
    }

})