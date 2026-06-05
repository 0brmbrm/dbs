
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

$(function (){
    var tdate = $('#tdate');
    tdate.attr('placeholder', '  /  /  ');
    tdate.flatpickr({
      monthSelectorType: 'static',
      dateFormat: 'm/d/Y',
      static: true
    });


    $("#btn-new").click(function(){
        Swal.fire({
          title: 'Do you want to create new transaction?',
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
                $("#modal-new").modal("show");
            }
        });
    });

    $('#modal-new').on('shown.bs.modal', function () {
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

    $("#btn-save").click(function () {
        let requiredFields = [
            { id: "#patientid", label: "Patient Info" },            
            { id: "#reqtype", label: "Request Type" },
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

        var transid = $('#transid').val();

        Swal.fire({
          title:  'Save new laboratory transaction?',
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
            saveRecord();
          }
        });
    });

    function saveRecord() {
        let tstatus = $("#tstatus").val();
        let tdate = $("#tdate").val();

        if (tdate !== "") {
            let parts = tdate.split("/");
            tdate = parts[2] + "-" + parts[0] + "-" + parts[1];
        }

        let ttime = $("#ttime").val();
        let reqtype = $("#reqtype").val();
        let refphys = $("#refphys").val();
        let remarks = $("#remarks").val();
        let transid = $('#transid').val();
        let patientid = $('#patientid').val();
        let encodedby = $("#encodedby").val();

        let data = new FormData();
        data.append("tstatus", tstatus);
        data.append("tdate", tdate);
        data.append("ttime", ttime);
        data.append("reqtype", reqtype);
        data.append("refphys", refphys);
        data.append("remarks", remarks);
        data.append("transid", transid);
        data.append("patientid", patientid);
        data.append("encodedby", encodedby);

        $.ajax({
            url: "ajax/transaction_save.ajax.php",
            method: "POST",
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (answer) {
                let transactionid = answer;
                if (transactionid != 'error') {
                    Swal.fire({
                        title: 'Transaction successfully saved!',
                        icon: 'success',
                        confirmButtonText: 'Got it',
                        customClass: {
                            confirmButton: 'btn btn-success waves-effect waves-light'
                        },
                        buttonsStyling: false
                    }).then(function (result) {
                        if (result.value) {
                            window.location = 'diagnostic';
                        }
                    });
                }
            },
            error: function () {
                Swal.fire({
                    title: 'Error saving transaction!',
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



    $('.patientListTable tbody').on('dblclick', 'tr', function () {
        var data = sl.row(this).data();
        var patientid = data[0];
        $('#modal-new').modal('hide');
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
                $("#patientid").val(answer["patientid"]);
                $("#firstname").val(answer["firstname"]);
                $("#lastname").val(answer["lastname"]);
                $("#mi").val(answer["mi"]);
            }
        });

        $("#tstatus").prop("disabled", false);
        $("#tdate").prop("disabled", false);
        $("#reqtype").prop("disabled", false);
        $("#refphys").prop("disabled", false);
        $("#remarks").prop("disabled", false);




    });


});