    if (!$.fn.DataTable.isDataTable('.patientListTable')) {
        var sl = $('.patientListTable').DataTable({
            deferRender: true,
            processing: true,
            autoWidth: true,
            scrollY: 360,
            pageLength: 25,
            lengthMenu: [[25, 50], [25, 50]],
            dom: '<"datatable-header"> <"datatable-scroll"t><"datatable-footer"<"footer-left"f><"footer-right"p>>',
            language: {
                loadingRecords: 'Please wait - loading...',
                processing: '<i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>',
                search: '<span>Filter:</span> _INPUT_',
                searchPlaceholder: 'Type to filter...',
                lengthMenu: '<span>Show:</span> _MENU_',
                paginate: { 
                    'first': 'First', 
                    'last': 'Last', 
                    'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 
                    'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' 
                }
            }
        });
    }

$(function () {
    var birthdate = $('#birthdate');
    birthdate.attr('placeholder', '  /  /  ');
    birthdate.flatpickr({
      monthSelectorType: 'static',
      dateFormat: 'm/d/Y',
      static: true
    });

    newPatient();

    $("#btn-new").click(function(){
        Swal.fire({
          title: 'Enlist new patient?',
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
                window.location = 'patientregistry';
            }
        });
    });

    $("#btn-save").click(function () {
        let requiredFields = [
            { id: "#firstname", label: "First Name" },
            { id: "#lastname", label: "Last Name" },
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
                title: 'Required Fields Missing',
                icon: 'warning',
                html: '<div style="text-align:left;margin-left:20px;">' +
                      '<p>The following fields are required:</p>' +
                      '<ul>' +
                      emptyFields.map(f => `<li>${f}</li>`).join('') +
                      '</ul></div>',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
            return;
        }

        var patientid = $('#patientid').val(); 
        var isEdit = patientid && patientid !== "";

        Swal.fire({
          title: isEdit ? 'Edit Existing Patient?' : 'Save new patient?',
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
            savePatient();
          }
        });
    });

    function newPatient() {
        $('#firstname').val('');
        $('#lastname').val('');
        $('#extension').val('');
        $('#mi').val('');
        $('#birthdate').val('');
        $('#gender').val('').trigger('change');
        $('#nationality').val('').trigger('change');
        $('#email').val('');
        $('#patientid').val('');
        $('#mobile').val('');
        $('#alternate').val('');
        $('#address').val('');
        $('#encodedby').val('');

        $("#firstname").focus();
    }

    function savePatient() {
        let trans_type = $("#trans_type").val();
        let encodedby = $("#encodedby").val();
        let firstname = $("#firstname").val();
        let lastname = $("#lastname").val();
        let mi = $("#mi").val();
        let extension = $("#extension").val();
        let birthdate = $("#birthdate").val();

        if (birthdate !== "") {
            let parts = birthdate.split("/");
            birthdate = parts[2] + "-" + parts[0] + "-" + parts[1];
        }
        let gender = $("#gender").val();
        let nationality = $("#nationality").val();
        let email = $("#email").val();
        let patientid = $("#patientid").val();
        let mobile = $("#mobile").val();
        let alternate = $("#alternate").val();
        let address = $("#address").val();

        let patientregistry = new FormData();
        patientregistry.append('trans_type', trans_type);
        patientregistry.append('encodedby', encodedby);
        patientregistry.append('firstname', firstname);
        patientregistry.append('lastname', lastname);
        patientregistry.append('mi', mi);
        patientregistry.append('extension', extension);
        patientregistry.append('birthdate', birthdate);
        patientregistry.append('gender', gender);
        patientregistry.append('nationality', nationality);
        patientregistry.append('email', email);
        patientregistry.append('mobile', mobile);
        patientregistry.append('alternate', alternate);
        patientregistry.append('address', address);
        patientregistry.append('patientid', patientid);

        $.ajax({
            url:"ajax/patient_save_record.ajax.php",
            method: "POST",
            data: patientregistry,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "text",
            success:function(answer){
                let patientid = answer
                if (patientid != 'error' && patientid != 'existing'){
                  Swal.fire({
                      title: 'Patient details successfully saved!',
                      icon: 'success',
                      confirmButtonText: 'Got it',
                      customClass: {
                        confirmButton: 'btn btn-success waves-effect waves-light'
                      },
                      buttonsStyling: false
                  }).then(function (result) {
                      if (result.value) {
                          window.location = 'patientregistry';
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

    $('#modal-search-patient').on('shown.bs.modal', function () {
        $.ajax({
            url: "ajax/patient_list.ajax.php",
            method: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (answer) {
                $('.patientListTable').DataTable().clear();
                for (var i = 0; i < answer.length; i++) {
                    let si = answer[i];
                    let patientid = si.patientid;
                    let lastname = si.lastname;
                    let firstname = si.firstname;
                    let mi = si.mi;
                    let address = si.address;
                    sl.row.add([patientid, lastname, firstname, mi, address]);
                }
                sl.draw();
            }   
        });
    });

    $('.patientListTable tbody').on('dblclick', 'tr', function () {
        var data = sl.row(this).data();
        var patientid = data[0];
        $('#modal-search-patient').modal('hide');
        $("#trans_type").val("Update");

        var data = new FormData();
        data.append("patientid", patientid);
        $.ajax({
            url: "ajax/patient_search_record.ajax.php",
            method: "POST",
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (answer) {
                $("#firstname").val(answer["firstname"]);
                $("#lastname").val(answer["lastname"]);
                $("#mi").val(answer["mi"]);
                $("#extension").val(answer["extension"]);

                var dob = answer["birthdate"];
                if (dob) {
                    var parts = dob.split("-");
                    var formattedDate = parts[1] + "/" + parts[2] + "/" + parts[0];
                    $("#birthdate").val(formattedDate);
                }

                $("#gender").val(answer["gender"]).trigger('change');
                $("#nationality").val(answer["nationality"]).trigger('change');
                $("#patientid").val(answer["patientid"]);
                $("#email").val(answer["email"]);
                $("#mobile").val(answer["mobile"]);
                $("#alternate").val(answer["alternate"]);
                $("#address").val(answer["address"]);
                $("#encodedby").val(answer["encodedby"]);
            }
        });
    });
          

});