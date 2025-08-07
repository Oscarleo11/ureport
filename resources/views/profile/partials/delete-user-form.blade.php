<div class="card border-danger mb-3">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-user-times mr-1"></i> {{ __('Suppression du compte') }}
    </div>
    <div class="card-body">
        <p class="card-text">
            {{ __('Une fois votre compte supprimé, toutes ses données seront définitivement perdues. Avant de continuer, veuillez sauvegarder ce que vous souhaitez conserver.') }}
        </p>
        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirmDeleteModal">
            <i class="fas fa-trash-alt mr-1"></i> {{ __('Supprimer le compte') }}
        </button>
    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="post" action="{{ route('profile.destroy') }}">
        @csrf
        @method('delete')
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="confirmDeleteModalLabel">{{ __('Confirmer la suppression') }}</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>{{ __('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.') }}</p>
          <div class="form-group">
            <label for="password">{{ __('Mot de passe') }}</label>
            <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Mot de passe') }}">
            @if($errors->userDeletion->get('password'))
                <div class="text-danger small mt-2">{{ $errors->userDeletion->first('password') }}</div>
            @endif
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Annuler') }}</button>
          <button type="submit" class="btn btn-danger">{{ __('Supprimer le compte') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
