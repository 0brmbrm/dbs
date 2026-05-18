<style>
    .labListTable,
    .labListTable th,
    .labListTable td {
        border: 1px solid #dee2e6 !important;
    }
    .labListTable.dataTable tbody tr td {
        padding: 20px 20px !important;
        line-height: 1 !important;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
            <div
                class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                <h5 class="card-title mb-sm-0 me-2">LABORATORY ASSAY</h5>
                <input type="hidden" name="encodedby" id="encodedby" value="<?php echo $_SESSION["empid"];?>">
                <input type="hidden" name="trans_type" id="trans_type" value="New">
            </div>
            <div class="card-body pt-12">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="row g-6">
                            <div class="col-md-2">
                                <label class="form-label" for="code">Code</label>
                                <input type="text" id="code" class="form-control" disabled />
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="abbr">Abbreviation</label>
                                <input type="text" id="abbr" class="form-control"/>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label" for="description">Description</label>
                                <input type="text" id="description" class="form-control"/>
                            </div>
                        </div>
                        <br>
                        <div class="row g-6">
                            <div class="col-md-5">
                                    <label for="category" class="form-label">Category</label>
                                    <select id="category" class="select2 form-select" data-allow-clear="true">
                                        <option></option>
                                        <option value="Clinical Chemistry">Clinical Chemistry</option>
                                        <option value="Endocrinology">Endocrinology</option>
                                        <option value="Hematology">Hematology</option>
                                        <option value="Microbiology">Microbiology</option>
                                        <option value="Microscopy">Microscopy</option>
                                        <option value="Serology">Serology</option>
                                    </select>
                            </div>
                            <div class="col-md-2">
                                    <label for="atype" class="form-label">Type</label>
                                    <select id="atype" class="select2 form-select" data-allow-clear="true">
                                        <option></option>
                                        <option value="Culture">Culture</option>
                                        <option value="Panel">Panel</option>
                                        <option value="Single">Single</option>
                                        <option value ="Staining">Staining</option>
                                    </select>
                            </div>
                            <div class="col-md-2">
                                    <label for="result" class="form-label">Result</label>
                                    <select id="result" class="select2 form-select" data-allow-clear="true">
                                        <option></option>
                                        <option value="Graded">Graded</option>
                                        <option value="Numeric">Numeric</option>
                                        <option value="Panel">Panel</option>
                                        <option value ="Text">Text</option>
                                    </select>
                            </div>
                            <div class="col-md-3">
                                    <label for="specimen" class="form-label">Specimen</label>
                                    <select id="specimen" class="select2 form-select" data-allow-clear="true">
                                        <option></option>
                                        <option value="Blood">Blood</option>
                                        <option value="Sputum">Sputum</option>
                                        <option value="Sputum/Wound">Sputum/Wound</option>
                                        <option value ="Stool">Stool</option>
                                        <option value ="Urine">Urine</option>
                                        <option value ="Various">Various</option>
                                    </select>
                            </div>
                        </div>
                        <br>
                        <div class="row g-6">
                            <div class="col-md-2">
                                <label class="form-label" for="unit">Unit</label>
                                <input type="text" id="unit" class="form-control"/>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="price">Price</label>
                                <input type="text" id="price" class="form-control"/>
                            </div>     
                            <div class="col-md-8">
                                <label class="form-label" for="remarks">Remarks</label>
                                <input type="text" id="remarks" class="form-control"/>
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

                        <div class="modal fade" id="modal-search-laboratory" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalCenterTitle">LABORATORY ASSAYS</h5>                                           
                                            
                                            <div class="d-flex align-items-right" style="margin-left: 440px;">
                                                <h6 style="margin-right: 10px; margin-top: 5px;">Category</h6>
                                                <div style="margin-right: 10px; width: 300px;">
                                                    <select id="search_category" class="select2 form-select" data-allow-clear="true">
                                                    <option></option>
                                                    <option value="Clinical Chemistry">Clinical Chemistry</option>
                                                    <option value="Endocrinology">Endocrinology</option>
                                                    <option value="Hematology">Hematology</option>
                                                    <option value="Microbiology">Microbiology</option>
                                                    <option value="Microscopy">Microscopy</option>
                                                    <option value="Serology">Serology</option>
                                                </select>
                                                </div>
                                                <button type="button" class="btn btn-outline-info" id="btn-print" style="align:right;">
                                                    <span class="icon-xs icon-base ti tabler-printer"></span>
                                                </button>
                                            </div>
                                            
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <table class="table table-sm table-bordered table-hover labListTable">
                                                <thead>
                                                    <tr>
                                                        <th>DESCRIPTION</th>
                                                        <th>CODE</th>
                                                        <th>CATEGORY</th>
                                                        <th>SPECIMEN</th>
                                                        <th>PRICE</th>
                                                        <th>ACT</th>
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