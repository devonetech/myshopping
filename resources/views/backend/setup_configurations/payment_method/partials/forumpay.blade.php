<form class="form-horizontal" action="{{ route('payment_method.update') }}" method="POST">
    @csrf
    <input type="hidden" name="payment_method" value="forumpay">

    <!-- Active Toggle -->
    <div class="form-group row">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('Activate ForumPay') }}</label>
        </div>
        <div class="col-md-8">
            <label class="aiz-switch aiz-switch-success mb-0">
                <input type="checkbox" name="FORUMPAY_ACTIVE" value="1" @if (get_setting('FORUMPAY_ACTIVE') == 1) checked @endif>
                <span class="slider round"></span>
            </label>
        </div>
    </div>

    <!-- Sandbox Toggle -->
    <div class="form-group row">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('Enable Sandbox') }}</label>
        </div>
        <div class="col-md-8">
            <label class="aiz-switch aiz-switch-success mb-0">
                <input type="checkbox" name="FORUMPAY_SANDBOX" value="1" @if (get_setting('FORUMPAY_SANDBOX') == 1) checked @endif>
                <span class="slider round"></span>
            </label>
        </div>
    </div>

    <!-- API Key -->
    <div class="form-group row">
        <input type="hidden" name="types[]" value="FORUMPAY_API_KEY">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('ForumPay API Key') }}</label>
        </div>
        <div class="col-md-8">
            <input type="text" class="form-control" name="FORUMPAY_API_KEY"
                   value="{{ env('FORUMPAY_API_KEY') }}"
                   placeholder="{{ translate('Enter ForumPay API Key') }}" required>
        </div>
    </div>

    <!-- Secret Key -->
    <div class="form-group row">
        <input type="hidden" name="types[]" value="FORUMPAY_SECRET_KEY">
        <div class="col-md-4">
            <label class="col-from-label">{{ translate('ForumPay Secret Key') }}</label>
        </div>
        <div class="col-md-8">
            <input type="text" class="form-control" name="FORUMPAY_SECRET_KEY"
                   value="{{ env('FORUMPAY_SECRET_KEY') }}"
                   placeholder="{{ translate('Enter ForumPay Secret Key') }}" required>
        </div>
    </div>

    <div class="form-group mb-0 text-right">
        <button type="submit" class="btn btn-sm btn-primary">{{ translate('Save') }}</button>
    </div>
</form>
