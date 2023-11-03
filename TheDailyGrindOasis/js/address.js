$(document).ready(function(){
    
    /*updatePic = document.getElementById("update_pic");
    profilePic = document.getElementById("profile_pic");
    updatePic.addEventListener("change", function(event){
        profilePic.src = URL.createObjectURL(event.target.files[0]);
    });
    
    $("#removePicBtn").click(function(){
        profilePic.src = 'images/blank_profile.png';
        $("#isRemove").val("True");
    });*/
    
    $("#confirmAddressBtn").click(function(){
        var address = "";
        $(".addressInput").each(function(){
            $("#" + $(this).attr("name")).val($(this).val());
            address += $(this).val() + ", ";
        });
        address = address.substring(0, address.length-2).toUpperCase();
        $("#editAddressModal").modal("toggle");
        $("#address").val(address);
    });
    
    var profile_arr = [];

    $("#editBtn").click(enableEdit);
    $("#cancelBtn").click(enableEdit);

    function save_currval(){
        profile_arr = [$("#username").val(), $("#fname").val(), $("#lname").val(), $("#email").val(), $("#contact").val(), $("#address").val()];
    }

    function enableEdit(){
        if($("#changeBtnDiv").css("opacity") === "0"){
            $("#deleteUserBtn").css("opacity", "0");
            $("#deleteUserBtn").css("pointer-events", "none");
            save_currval();
            $("#changeBtnDiv").css("opacity", "1");
            $("#cancelBtn").css("pointer-events", "all");

            $(".editableInput").each(function(){
                $(this).removeClass("form-control-plaintext");
                $(this).addClass("form-control");
                $(this).removeAttr("readonly");
            });

            $("#firstNameInputDiv").removeClass("hiddenInput");
            $("#lastNameInputDiv").removeClass("hiddenInput");
            $("#usernameInputDiv").addClass("hiddenInput");
            
            $("#editAddressBtn").css("display", "block");

        } else {
            $("#deleteUserBtn").css("opacity", "1");
            $("#deleteUserBtn").css("pointer-events", "all");

            $("#changeBtnDiv").css("opacity", "0");
            $("#cancelBtn").css("pointer-events", "none");

            $(".editableInput").each(function(){
                $(this).removeClass("form-control");
                $(this).addClass("form-control-plaintext");
                $(this).attr("readonly", true);
            })
            
            $("#firstNameInputDiv").addClass("hiddenInput");
            $("#lastNameInputDiv").addClass("hiddenInput");
            $("#usernameInputDiv").removeClass("hiddenInput");

            $("#username").val(profile_arr[0]);
            $("#fname").val(profile_arr[1]);
            $("#lname").val(profile_arr[2]);
            $("#email").val(profile_arr[3]);
            $("#contact").val(profile_arr[4]);
            $("#address").val(profile_arr[5]);
            $("#profile_pic").attr("src", profile_arr[6]);

            $("#editAddressBtn").css("display", "none");
        }
    }

});
