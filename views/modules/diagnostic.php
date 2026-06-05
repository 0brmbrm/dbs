<style>
    .patientListTable,
    .patientListTable th,
    .patientListTable td {
        border: 1px solid #dee2e6 !important;
    }
    .patientListTable.dataTable tbody tr td {
        padding: 20px 20px !important;
        line-height: 1 !important;
    }
</style>


<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
        <div class="col-10">
            <div class="card">
            <div
                class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                <h5 class="card-title mb-sm-0 me-2">LABORATORY TRANSACTION</h5>
                <input type="hidden" name="encodedby" id="encodedby" value="<?php echo $_SESSION["empid"];?>">
                <input type="hidden" name="patientid" id="patientid" value="" readonly>
            </div>
            <div class="card-body pt-50">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="row g-6">
                            <div class="col-md-3">
                                <label class="form-label" for="firstname">First Name</label>
                                <input type="text" id="firstname" class="form-control" readonly />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="lastname">Last Name</label>
                                <input type="text" id="lastname" class="form-control" readonly />
                            </div>
                            <div class="col-md-1">
                                <label class="form-label" for="mi">MI</label>
                                <input type="text" id="mi" class="form-control" readonly />
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="transid">Transaction ID</label>
                                <input type="text" id="transid" class="form-control"readonly />
                            </div>        
                            <div class="col-md-3">
                                <label class="form-label" for="tstatus">Status</label>
                                <select id="tstatus" class="select2 form-select" data-allow-clear="true" disabled>
                                        
                                        <option value="Registered">Registered</option>
                                        <option value="Paid">Paid</option>
                                        <option value="Collected">Collected</option>
                                        <option value="Processing">Processing</option>
                                        <option value="Released">Released</option>
                                        <option value="Cancel">Cancel</option>
                                    </select>
                            </div>
                            
                        </div>
                        <br>
                        <div class="row g-6">
                            <div class="col-md-2">
                                    <label for="tdate" class="form-label">Date</label>
                                    <input type="text" id="tdate" class="form-control" value="<?php echo date("m/d/Y")?>" disabled/>
                            </div>
                            <div class="col-md-2">
                                    <label for="ttime" class="form-label">Time</label>
                                    <input type="text" id="ttime" class="form-control" value="<?php date_default_timezone_set("Asia/Manila"); echo date("H:i:a"); ?>" readonly/>
                            </div>
                            <div class="col-md-3">
                                    <label for="reqtype" class="form-label">Request Type</label>
                                    <select id="reqtype" class="select2 form-select" data-allow-clear="true" disabled>
                                        <option></option>
                                        <option value="Walk-in">Walk-in</option>
                                        <option value="PPhysician Request">Physician Request</option>
                                        <option value="company">company</option>
                                        <option value ="HMO">HMO</option>
                                    </select>
                            </div>
                            <div class="col-md-5">
                                    <label for="refphys" class="form-label">Requesting Physician</label>       
                                    <input type="text" id="refphys" class="form-control" disabled/>         
                            </div>
                        </div>
                        <br>

                        <div class="row g-6">                            
                            <div class="col-md-12">
                                <label class="form-label" for="remarks">Remarks</label>
                                <textarea
                                name="remarks"
                                class="form-control"
                                id="remarks"
                                rows="3"
                                disabled></textarea>
                            </div>
                        </div>

                        
                        
                        

                        <div class="demo-inline-spacing">
                                <button type="button" class="btn btn-outline-primary" id="btn-new">
                                    <span class="icon-xs icon-base ti tabler-file me-2"></span>New
                                </button>
                                <button type="button" class="btn btn-outline-success" id="btn-save">
                                    <span class="icon-xs icon-base ti tabler-star me-2"></span>Save
                                </button>
                                <button type="button" class="btn btn-outline-info" id="btn-search" data-bs-toggle="modal" data-bs-target="#modal-search-laboratory">
                                    <span class="icon-xs icon-base ti tabler-search me-2"></span>Search
                                </button>
                        </div>
                        

                        <div class="modal fade" id="modal-new" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalCenterTitle">PATIENT LIST</h5>                                           
                                                                                        
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <table class="table table-sm table-bordered table-hover patientListTable">
                                                <thead>
                                                    <tr>
                                                        <th>PATIENT ID</th>
                                                        <th>LAST NAME</th>
                                                        <th>FIRST NAME</th>
                                                        <th>MI</th>
                                                        <th>ADDRESS</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table-border-bottom-0">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>