<div class="hidden" id="whmcs-module__connected" style="padding-bottom:5px;">
    <div id="whmcs-module__client-info">

    </div>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="whmcs-module__actions" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            {{__('Actions')}}
            <span class="caret"></span>
        </button>
        <ul class="dropdown-menu" aria-labelledby="whmcs-module__actions">
            @if (auth()->check() && auth()->user()->isAdmin())
            <li><a href="#" id="whmcs-module__login-as-client">{{__('Login as client')}}</a></li>
            @endif
            <li><a href="#" id="whmcs-module__navigate-to-backend">{{__('Go to the backend')}}</a></li>
            <li role="separator" class="divider"></li>
            <li><a href="#" id="whmcs-module__disconnect">{{__('Disconnect')}}</a></li>
        </ul>
    </div>
</div>
