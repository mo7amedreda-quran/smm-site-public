 <div class="col-md-9">
<div class="settings-header__table">
    <span class="btn btn-default m-b" href="#" data-toggle="modal" data-target="#addPaymentMethodModal">Add method</span></div>
		<button type="button" class="btn btn-default m-b" data-toggle="modal" data-target="#modalDiv" data-action="add_manual">Add Manual</button>

    <table class="table">
        <thead>
            <tr>
                <th>
                    <span class="table__drag-header">Method</span>
                </th>
                <th>Visible Name</th>
                <th>Min Payment</th>
                <th>Max Payment</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody class="methods-sortable">
            <?php foreach($methodList as $method): $extra = json_decode($method["method_extras"],true); ?>
                <tr class="<?php if( $method["method_type"] == 1 ): echo "grey "; endif; ?>" data-toggle="<?php echo $method["id"]; ?>" data-id="<?php echo $method["id"]; ?>">
                    <td nowrap>
                        <div class="table__drag handle">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <title>Drag-Handle</title>
                                <path d="M7 2c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm6-8c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 2c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2z"></path>
                            </svg>
                        </div>
                        <?php echo $method["method_name"]; ?>&nbsp;&nbsp;<span class="badge" data-toggle="tooltip" data-placement="top" style="font-size: 10px;"><?php echo $extra['currency']; ?></span>
                    </td>
                    <td>
                        <?php echo $extra["name"]; ?>
                    </td>
                    <td>
                        <?php echo $extra["min"]; ?>
                    </td>
                    <td>
                        <?php echo $extra["max"]; ?>
                    </td>
                   
                    <td>
                        <input type="checkbox" class="tiny-toggle" data-tt-palette="purple" data-url="<?=site_url("admin/settings/payment-methods/type")?>" data-id="<?php echo $method["id"]; ?>" <?php if( $method["method_type"]==2 ): echo "checked"; endif; ?>> </td>
                    <td class="p-r">
                        <button type="button" class="btn btn-primary btn-xs pull-right edit-payment-method" data-toggle="modal" data-target="#modalDiv" data-action="edit_paymentmethodm" data-id="<?php echo $method["method_get"]; ?>">Edit</button>
                    </td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</div>


<div class="modal fade" id="addPaymentMethodModal" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add payment</h4>
            </div>
            <form id="addPaymentMethodForm" action="/admin/settings/payment-methods/add" method="post">
                <div class="modal-body">
                    <div id="addPaymentMethodError" class="error-summary alert alert-danger hidden"></div>
                    <div class="form-group field-addpaymentmethodform-method_id required">
                        <label class="control-label" for="addpaymentmethodform-method_id">Payment method</label>
                        <div class="selectpicker__w-100">
                            <select id="addpaymentmethodform-method_id" class="form-control selectpicker" name="id" data-live-search="true" data-size="5" aria-required="true">
                                <optgroup label="ALL METHODS">
                                    <?php foreach ($methodopt as $method): $extra = json_decode($method["method_extras"], true); ?>
                                        <option value="<?php echo $method["id"]; ?>"><?php echo $method["method_name"]; ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="addPaymentMethodBtn" class="btn btn-primary" name="save-button">Add method</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Include the Select2 library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<!-- Initialize the Select2 plugin -->
<script>
    $(document).ready(function() {
        $('#addpaymentmethodform-method_id').select2({
            placeholder: 'Select a payment method',
            templateResult: function(option) {
                if (option.text === undefined || option.text === '') {
                    return 'Undefined';
                }
                return option.text;
            }
        });
    });
</script>


<style>
	select{
	padding: 0 !important;
	}
</style>