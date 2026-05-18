
$(function(){

    $("#btn-val").click(function(){
        let requiredFields = [
            { id: "#currentusername", label: "Current Username" },
            { id: "#currentpassword", label: "Current Password" },
        ];

        let emptyFields = [];
            requiredFields.forEach(function (field) {
                let value = $(field.id).val();

                if (!value || value.trim() === '') {
                    emptyFields.push(field.label);
                }
            });

            if (emptyFields.length > 0) {
                Swal.fire({
                    title: 'Temporary user name and password must not be empty!',
                    icon: 'warning',
                    html: '<div style="text-align:left;margin-left:20px;">',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-warning'
                    },
                    buttonsStyling: false
                });
                return;
            }else{
                let data = new FormData();
                data.append("username", $("#currentusername").val());
                data.append("password", $("#currentpassword").val());
                
                $.ajax({
                    url: "ajax/userrights_search.ajax.php",
                    method: "POST",
                    data: data,
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (answer) {
                        if (answer["status"] == 'ok') {
                            $("#currentusername").prop("disabled", true);
                            $("#currentpassword").prop("disabled", true);
                            $("#btn-val").prop("disabled", true);

                            $("#newusername").prop("disabled", false);
                            $("#newpassword").prop("disabled", false);
                            $("#repassword").prop("disabled", false);
                            $("#btn-reset").prop("disabled", false);
                            
                        }else {
                            Swal.fire({
                                title: 'Invalid Credentials!',
                                icon: 'error',
                                html: '<div style="text-align:left;margin-left:20px;">' +
                                    '<p>The provided username or password is incorrect.</p>' +
                                    '</div>',
                                confirmButtonText: 'OK',
                                customClass: {
                                    confirmButton: 'btn btn-danger'
                                },
                                buttonsStyling: false
                            });
                        }
                    }
                });

                
            }

        
                
        
        
        
        
    });

    $("#btn-reset").click(function () {
        let requiredFields = [
            { id: "#newusername", label: "New Username" },
            { id: "#newpassword", label: "New Password" },
            { id: "#repassword", label: "Re-Enter New Password" },
        ];

        let emptyFields = [];
            requiredFields.forEach(function (field) {
                let value = $(field.id).val();

                if (!value || value.trim() === '') {
                    emptyFields.push(field.label);
                }
            });

        let newpassword = $("#newpassword").val();
        let repassword = $("#repassword").val();
        let empty = '<ul><li>Username and password must not be empty</li></ul>'
        let match = '<ul><li>Password entries do not match</li></ul>'

        
        if (emptyFields.length > 0 && newpassword != repassword) {
            html = empty + match
        }else if (emptyFields.length > 0){
            html = empty
        }else{
            html = match
        }
        

        // if (empyFields.length > 0 || newpassword != repassword) {
        //     html = '<ul><li>Username and password must not be empty</li></ul>' + '<ul><li>Password entries do not match</li></ul>'
        // } else if(newpassword != repassword){
        //     html =
        //     '<ul><li>Password entries do not match</li></ul>'
        // }else {
        //     html = '<ul><li>Username and password must not be empty</li></ul>'
        // }

            if (emptyFields.length > 0 || newpassword != repassword) {
                Swal.fire({
                    title: 'Please fix the following:',
                    icon: 'warning',
                    html: '<div style="text-align:left;margin-left:20px;">' +
                            html + '</div>',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-warning'
                    },
                    buttonsStyling: false
                });
                return;

            }else{
                Swal.fire({
                    title: 'Do you want to reset your login credentials?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    customClass: {
                        confirmButton: 'btn btn-primary',
                        cancelButton: 'btn btn-label-secondary'
                    },
                    buttonsStyling: false
                }).then(function (result) {
                    if (result.value) {
                        saveCredentials();
                    }
                });
            }
    });

    function saveCredentials(){
        
        let credentials = new FormData();
        credentials.append("empid", $("#encodedby").val());
        credentials.append("username", $("#newusername").val());
        credentials.append("password", $("#newpassword").val());

        $.ajax({
            url:"ajax/userrights_save.ajax.php",
            method: "POST",
            data: credentials,
            cache: false,
            contentType: false,
            processData: false,
            dataType:"text",
            success:function(answer){
                
                if (answer == 'ok'){
                  Swal.fire({
                      title: 'Your account successfully resetted!',
                      icon: 'success',
                      confirmButtonText: 'Got it',
                      customClass: {
                        confirmButton: 'btn btn-success waves-effect waves-light'
                      },
                      buttonsStyling: false
                  }).then(function (result) {
                      if (result.value) {
                          window.location = 'resetloginaccount';
                      }
                  });
                }
            },
            error: function () {
                Swal.fire({
                    title: 'Oops. Something went wrong!',
                    icon: 'error',
                    confirmButtonText: 'Got it',
                    customClass: {
                      confirmButton: 'btn btn-danger waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            }
        });
    }
        

});