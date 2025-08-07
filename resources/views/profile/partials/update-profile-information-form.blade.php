<div class="card mb-3">
    <div class="card-header bg-light">
        <i class="fas fa-user mr-1"></i> {{ __('Informations du profil') }}
    </div>
    <div class="card-body">
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>
        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')
            <div class="form-group">
                <label for="name">{{ __('Nom') }}</label>
                <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @if($errors->get('name'))
                    <div class="text-danger small mt-2">{{ $errors->first('name') }}</div>
                @endif
            </div>
            <div class="form-group">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
                @if($errors->get('email'))
                    <div class="text-danger small mt-2">{{ $errors->first('email') }}</div>
                @endif
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="alert alert-warning mt-2 p-2">
                        <span>{{ __('Votre adresse email n\'est pas vérifiée.') }}</span>
                        <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">{{ __('Renvoyer l\'email de vérification') }}</button>
                        @if (session('status') === 'verification-link-sent')
                            <span class="text-success ml-2">{{ __('Un nouveau lien de vérification a été envoyé.') }}</span>
                        @endif
                    </div>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Enregistrer') }}</button>
            @if (session('status') === 'profile-updated')
                <span class="text-success ml-3">{{ __('Profil mis à jour !') }}</span>
            @endif
        </form>
    </div>
</div>
