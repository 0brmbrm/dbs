    if (!$.fn.DataTable.isDataTable('.labListTable')) {
        var sl = $('.labListTable').DataTable({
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
                search: '<span">Filter:</span> _INPUT_',
                searchPlaceholder: 'Type to filter...',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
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

$("#btn-print").click(function(){
   window.open("reports/print.php","_blank");
});

$(function(){
    
    newLabRecord();

    $("#btn-new").click(function(){
        Swal.fire({
          title: 'Enlist new laboratory assay?',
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
                window.location = 'laboratory';
            }
        });
    });

    $("#btn-save").click(function () {
        let requiredFields = [
            { id: "#abbr", label: "Abbreviation" },
            { id: "#description", label: "Description" },
            { id: "#category", label: "Category" },
            { id: "#atype", label: "Type" },
            { id: "#result", label: "Result" },
            { id: "#specimen", label: "Specimen" },
            { id: "#unit", label: "Unit" },
            { id: "#price", label: "Price" }
        ];

        let emptyFields = [];
        requiredFields.forEach(function (field) {
            let value = $(field.id).val();
            if (!value) {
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

        var code = $('#code').val(); 
        var isEdit = code && code !== "";

        Swal.fire({
          title:  isEdit ? 'Edit Existing Laboratory Assay?' : 'Save new laboratory assay?',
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

    function newLabRecord() {
        $('#abbr').val('');
        $('#description').val('');
        $('#category').val('');
        $('#atype').val('');
        $('#result').val('');
        $('#specimen').val('');
        $('#unit').val('');
        $('#price').val('');
        $('#remarks').val('');

        $('#abbr').focus();
    }

    function saveRecord() {
        let trans_type = $('#trans_type').val();
        let abbr = $('#abbr').val();
        let description = $('#description').val();
        let category = $('#category').val();
        let atype = $('#atype').val();
        let result = $('#result').val();
        let specimen = $('#specimen').val();
        let unit = $('#unit').val();
        let price = $('#price').val();
        let remarks = $('#remarks').val();

        let code = $('#code').val();

        let laboratory = new FormData();
        laboratory.append('trans_type', trans_type);
        laboratory.append('abbr', abbr);
        laboratory.append('description', description);
        laboratory.append('category', category);
        laboratory.append('atype', atype);
        laboratory.append('result', result);
        laboratory.append('specimen', specimen);
        laboratory.append('unit', unit);
        laboratory.append('price', price);
        laboratory.append('remarks', remarks);

        laboratory.append('code', code);

        $.ajax({
            url: "ajax/laboratory_save_record.ajax.php",
            type: "POST",
            data: laboratory,
            processData: false,
            contentType: false,
            dataType: "text",
            success: function (answer) {
                let code = answer
                if (code != 'error' && code != 'existing'){
                  Swal.fire({
                      title: 'Lab assay successfully saved!',
                      icon: 'success',
                      confirmButtonText: 'Got it',
                      customClass: {
                        confirmButton: 'btn btn-success waves-effect waves-light'
                      },
                      buttonsStyling: false
                  }).then(function (result) {
                      if (result.value) {
                          window.location = 'laboratory';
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


    $('#modal-search-laboratory').on('shown.bs.modal', function () {
        $.ajax({
            url: "ajax/laboratory_list.ajax.php",
            method: "POST",
            dataType: "json",
            success: function (answer) {
                $('.labListTable').DataTable().clear();
                for (var i = 0; i < answer.length; i++) {
                    let si = answer[i];
                    let code = si.code;
                    let description = si.description;
                    let category = si.category;
                    let specimen = si.specimen;
                    let price = si.price;
                    let act = '<div class="d-flex justify-content-center">' +
                                '<button class="btn btn-outline-primary btn-icon btn-sm rounded-circle d-flex align-items-center justify-content-center btn-view-desc" data-desc="' + description + '">' +
                                    '<i class="ti tabler-test-pipe"></i>' +
                                '</button>' +
                            '</div>';
                    sl.row.add([description, code, category, specimen, price, act]);
                }
                sl.draw();
            }   
        });

        $('#search_category').on('change', function() {
            var selectedCategory = $(this).val();
            sl.column (2).search(selectedCategory).draw();
            if (selectedCategory != "") {
                var gs = $(sl.table().container()).find("input[type='search']");
                gs.val("");
                sl.search("").draw();
            }
        });
    });

        
    
    $('.labListTable tbody').on('click', '.btn-view-desc', function (e) {
    
        e.stopPropagation(); 

        
        var description = $(this).data('desc');
        alert(description);
        
        
    });

    $('.labListTable tbody').on('dblclick', 'tr', function () {
        var rowData = sl.row(this).data();
        var code = rowData[1];

        $('#modal-search-laboratory').modal('hide');
        $("#trans_type").val("Update");
        $("#code").val(code);
        
        var formData = new FormData();
        formData.append('laboratoryid', code);
        
        $.ajax({
            url: "ajax/laboratory_search_record.ajax.php",
            method: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (answer) {
                $("#abbr").val(answer["abbr"]);
                $("#description").val(answer["description"]);
                $("#category").val(answer["category"]).trigger('change');
                $("#atype").val(answer["atype"]).trigger('change');
                $("#result").val(answer["result"]).trigger('change');;
                $("#specimen").val(answer["specimen"]).trigger('change');;
                $("#unit").val(answer["unit"]);
                $("#price").val(answer["price"]);
                $("#remarks").val(answer["remarks"]);
            }
        });

    });



});