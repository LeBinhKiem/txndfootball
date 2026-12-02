const UserChangePassword = {
    init() {
        this.validate();
    },
    validate() {
        $(document).ready(function () {
            $("#form-change-password").validate({
                onfocusout: false,
                onkeyup: false,
                onclick: false,
                rules: {
                    "old_password": {
                        required: true,
                    },
                    "new_password": {
                        required: true,
                        minlength: 8,
                    },
                    "new_password_again": {
                        required: true,
                        equalTo: "#new_password",
                        minlength: 8,
                    }
                },
            });
        });
    },
};

$(function () {
    UserChangePassword.init()
})
