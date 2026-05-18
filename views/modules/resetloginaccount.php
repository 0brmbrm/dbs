<div class="container-xxl flex-grow-1 container-p-y">
    <form class="staff-form" method="POST" autocomplete="nope">
        <div class="row justify-content-center">
            <div class="col-4">
                <div class="card">
                <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                    <h5 class="card-title mb-sm-0 me-2">RESET ACCOUNT</h5>
                    <input type="hidden" name="encodedby" id="encodedby" value="<?php echo $_SESSION["empid"];?>">
                    <input type="hidden" name="trans_type" id="trans_type" value="New">
                </div>

                    <div class="card-body pt-5">
                        <div class="row">
                            <div class="col-lg-12 mx-auto" id="validateform">
                                <div class="row g-6">
                                    <div class="col-md-12">
                                        <label class="form-label" for="currentusername">Username</label>
                                        <input type="text" id="currentusername" class="form-control" placeholder="Enter Current Username" required/>
                                    </div>       
                                    <div class="col-md-12 form-password-toggle form-control-validation">
                                        <label class="form-label" for="currentpassword">Password</label>
                                        <div class="input-group input-group-merge">
                                        <input type="password" id="currentpassword" class="form-control" placeholder="Enter Current Password" required/>
                                        <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                                        </div>
                                    </div>                                
                                </div>
                                <br>
                                <div class="demo-inline-spacing">
                                        <button type="button" class="btn btn-outline-info" id="btn-val" style="width: 100%; margin-top: 10px;">
                                            <span class="icon-xs icon-base ti tabler-device-floppy me-2"></span>Validate
                                        </button> 
                                </div>
                            </div>
                            

                            <div class="col-lg-12 mx-auto" id="resetform" >
                                <br>   
                                <div class="row g-6">
                                    <div class="col-md-12">
                                        <label class="form-label" for="newusername">Username</label>
                                        <input type="text" id="newusername" class="form-control" placeholder="Enter New Username" required disabled/>
                                    </div>        
                                    <div class="col-md-12 form-password-toggle form-control-validation">
                                        <label class="form-label" for="newpassword">Password</label>
                                        <div class="input-group input-group-merge">
                                        <input type="password" id="newpassword" class="form-control" placeholder="Enter New Password" required disabled/>
                                        <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                                        </div>
                                    </div>                          
                                    <div class="col-md-12 form-password-toggle form-control-validation">
                                        <label class="form-label" for="newpassword">Re-enter Password</label>
                                        <div class="input-group input-group-merge">
                                        <input type="password" id="repassword" class="form-control" placeholder="Enter New Password" required disabled/>
                                        <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="demo-inline-spacing">
                                        <button type="button" class="btn btn-outline-success" id="btn-reset" style="width: 100%; margin-top: 10px;" disabled>
                                            <span class="icon-xs icon-base ti tabler-device-floppy me-2" ></span>Reset Account
                                        </button>                                
                                </div>
                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    </form>
</div>

                            