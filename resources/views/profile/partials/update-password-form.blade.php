<div class="card mb-3">
    <div class="card-header bg-light">
        <i class="fas fa-key mr-1"></i> {{ __('Changer le mot de passe') }}
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')
            <div class="form-group">
                <label for="update_password_current_password">{{ __('Mot de passe actuel') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                @if($errors->updatePassword->get('current_password'))
                    <div class="text-danger small mt-2">{{ $errors->updatePassword->first('current_password') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="update_password_password">{{ __('Nouveau mot de passe') }}</label>
                <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
                @if($errors->updatePassword->get('password'))
                    <div class="text-danger small mt-2">{{ $errors->updatePassword->first('password') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="update_password_password_confirmation">{{ __('Confirmer le mot de passe') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                @if($errors->updatePassword->get('password_confirmation'))
                    <div class="text-danger small mt-2">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
            @if (session('status') === 'password-updated')
                <span class="text-success ml-3">{{ __('Mot de passe modifié !') }}</span>
            @endif
        </form>
    </div>
</div>
