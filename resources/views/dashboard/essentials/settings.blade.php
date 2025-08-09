 <div class="col-span-12">
                <div class="card">
                  <div class="card-header">
                    <h5>Vertical Validation Wizard</h5>
                    <p class="f-m-light mt-1">
                      Fill up your true details and next proceed.
                    </p>
                  </div>
                  <div class="card-body">
                    <div class="vertical-main-wizard">
                      <div class="grid grid-cols-12 gap-3 tabs">
                        <div class="col-span-3 xxl:col-span-4 xl:col-span-12">
                          <div
                            class="tab-links nav flex-col header-vertical-wizard"
                          >
                            <a class="tab-link active" data-tabfilter="1">
                              <div class="vertical-wizard">
                                <div class="stroke-icon-wizard">
                                  <i class="fa-solid fa-user"></i>
                                </div>
                                <div class="vertical-wizard-content">
                                  <h6>Leave</h6>
                                  
                                </div>
                              </div></a
                            ><a class="tab-link" data-tabfilter="2">
                              <div class="vertical-wizard">
                                <div class="stroke-icon-wizard">
                                  <i class="fa-solid fa-link"></i>
                                </div>
                                <div class="vertical-wizard-content">
                                  <h6>Payroll</h6>
                                  
                                </div>
                              </div></a
                            ><a class="tab-link" data-tabfilter="3">
                              <div class="vertical-wizard">
                                <div class="stroke-icon-wizard">
                                  <i class="fa-solid fa-user-group"></i>
                                </div>
                                <div class="vertical-wizard-content">
                                  <h6>Attendence</h6>
                                
                                </div>
                              </div></a
                            ><a class="tab-link" data-tabfilter="4">
                              <div class="vertical-wizard">
                                <div class="stroke-icon-wizard">
                                  <i class="fa-solid fa-user-group"></i>
                                </div>
                                <div class="vertical-wizard-content">
                                  <h6>Sales Targets</h6>
                                
                                </div>
                              </div></a
                            ><a class="tab-link" data-tabfilter="5">
                              <div class="vertical-wizard">
                                <div class="stroke-icon-wizard">
                                  <i class="fa-solid fa-user-group"></i>
                                </div>
                                <div class="vertical-wizard-content">
                                  <h6>Essentials</h6>
                                
                                </div>
                              </div></a
                            >
                            
                          </div>
                        </div>
                        <div class="col-span-9 xxl:col-span-8 xl:col-span-12">
                          <div class="tab-content">
                            <div  class="tab-pan fade show active" data-tabcontent="1" >
                              <form
                                class="grid grid-cols-12 gap-3 needs-validation custom-input"
                                novalidate=""
                              >
                               
                                <div
                                  class="col-span-4 xxl:col-span-6 sm:col-span-12"
                                >
                                  <label
                                    class="form-label"
                                    for="validationCustom0-a"
                                    >Leave Reference No. prefix:<span class="txt-danger"
                                      >*</span
                                    ></label
                                  >
                                 
                                  <input
                                    class="form-control"
                                    id="validationCustom0-a"
                                    type="text"
                                    placeholder="Leave Reference No. prefix"
                                    required=""
                                  />
                                  <div class="valid-feedback">Looks good!</div>
                                </div>
                                <div
                                  class="col-span-4 xxl:col-span-6 sm:col-span-12"
                                >
                                  <label
                                    class="form-label"
                                    for="validationCustom-b"
                                    >Leave Instructions:<span class="txt-danger"
                                      >*</span
                                    ></label
                                  ><div class="w-full max-w-3xl mx-auto mt-4">
                                          <label for="editor" class="block text-sm font-medium text-gray-700 mb-2">محتوى المقال</label>
                                          <textarea id="editor" name="content" class="hidden"></textarea>
                                   </div>


                                  <div class="valid-feedback">Looks good!</div>
                                </div>
                              </form>
                            </div>
                              <div  class="tab-pan fade" data-tabcontent="2" >
                              <form
                                class="grid grid-cols-12 gap-3 needs-validation custom-input"
                                novalidate=""
                              >
                               
                                <div
                                  class="col-span-4 xxl:col-span-6 sm:col-span-12"
                                >
                                  <label
                                    class="form-label"
                                    for="validationCustom0-a"
                                    >Payroll Reference No. prefix:<span class="txt-danger"
                                      >*</span
                                    ></label
                                  >
                                 
                                  <input
                                    class="form-control"
                                    id="validationCustom0-a"
                                    type="text"
                                    placeholder="Payroll Reference No. prefix"
                                    required=""
                                  />
                               
                                </div>
                                
                              </form>
                            </div>
                            
                            <div  class="tab-pan fade custom-input" data-tabcontent="3" >
                              <div class="row" style="margin-left: 10px;">
                                <div class="col-xs-6">
                                    <div class="checkbox">
                                        <label class="">
                                            <div class="icheckbox_square-blue" style="position: relative;"><input class="input-icheck" name="is_location_required" type="checkbox" value="1" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> Is location required?                </label>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-xs-12">
                                    <strong>Grace Time:</strong>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label for="grace_before_checkin">Grace before checkin:</label>
                                        <input class="form-control" placeholder="Grace before checkin" step="1" name="grace_before_checkin" type="number" id="grace_before_checkin">
                                        <p class="help-block">(in minute) this time will not counted as overtime</p>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label for="grace_after_checkin">Grace after checkin:</label>
                                        <input class="form-control" placeholder="Grace after checkin" step="1" name="grace_after_checkin" type="number" id="grace_after_checkin">
                                        <p class="help-block">(in minute) this time will not counted as late</p>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label for="grace_before_checkout">Grace before checkout:</label>
                                        <input class="form-control" placeholder="Grace before checkout" step="1" name="grace_before_checkout" type="number" id="grace_before_checkout">
                                        <p class="help-block">(in minute) this time will not counted as early left</p>
                                    </div>
                                </div>
                                <div class="col-xs-6">
                                    <div class="form-group">
                                        <label for="grace_after_checkout">Grace after checkout:</label>
                                        <input class="form-control" placeholder="Grace after checkout" step="1" name="grace_after_checkout" type="number" id="grace_after_checkout">
                                        <p class="help-block">(in minute) this time will not counted as overtime</p>
                                    </div>
                                </div>
                            </div>
                            </div>
                             <div  class="tab-pan fade" data-tabcontent="4" >
                                  <div class="row" style="margin-left: 10px;">
                                    <div class="col-xs-6">
                                        <div class="checkbox">
                                            <label class="">
                                                <div class="icheckbox_square-blue" style="position: relative;"><input class="input-icheck" name="is_location_required" type="checkbox" value="1" style="position: absolute; opacity: 0;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> Calculate Sales Target Commission without Tax                </label>
                                        </div>
                                    </div>
                               
                                </div> 
                            </div>
                            <div  class="tab-pan fade" data-tabcontent="4" >
                              <form
                                class="grid grid-cols-12 gap-3 needs-validation custom-input"
                                novalidate=""
                              >
                               
                                <div
                                  class="col-span-4 xxl:col-span-6 sm:col-span-12"
                                >
                                  <label
                                    class="form-label"
                                    for="validationCustom0-a"
                                    >Todos ID Prefix:<span class="txt-danger"
                                      >*</span
                                    ></label
                                  >
                                 
                                  <input
                                    class="form-control"
                                    id="validationCustom0-a"
                                    type="text"
                                    placeholder="Todos ID Prefix:"
                                    required=""
                                  />
                               
                                </div>
                                
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#editor',
    height: 300,
    menubar: false,
    plugins: 'lists link image table code',
    toolbar: 'undo redo | formatselect | bold italic underline | bullist numlist | link image | code',
    branding: false,
    directionality: 'rtl', // لو بتحب تكتبه عربي من اليمين لليسار
  });
</script>

