@extends('tenant.layouts.auth')

@section('content')
<form class="form-material" id="loginform" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name" class="col-form-label text-md-right">{{ __('Name') }}</label>

            <div class="">
                <input id="name" type="text" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" required autofocus>

                @if ($errors->has('name'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('name') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

            <div class="">
                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>

                @if ($errors->has('email'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="col-form-label text-md-right">{{ __('Password') }}</label>

            <div class="">
                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                @if ($errors->has('password'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label for="password-confirm" class="col-form-label text-md-right">{{ __('Confirm Password') }}</label>

            <div class="">
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
            </div>
        </div>

        <div class="form-group">
            <label for="website_url" class="col-form-label text-md-right">Página Web</label>

            <div class="">
                <input id="website_url" type="url" class="form-control{{ $errors->has('website_url') ? ' is-invalid' : '' }}" name="website_url" value="{{ old('website_url') }}" placeholder="https://ejemplo.com">

                @if ($errors->has('website_url'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('website_url') }}</strong>
                    </span>
                @endif
            </div>
        </div>

        <div class="form-group">
            <label class="col-form-label text-md-right">Redes Sociales</label>
            
            <div class="social-links-container">
                <div class="social-link-item mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">🌐</span>
                        </div>
                        <input type="url" class="form-control" name="social_links[]" value="{{ old('social_links.0') }}" placeholder="https://facebook.com/tu-perfil">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-success btn-add-social" onclick="addSocialLink()">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <small class="form-text text-muted">Puedes agregar múltiples enlaces de redes sociales</small>
        </div>

        <div class="form-group mb-0">
            <div class=" offset-md-4">
                <button type="submit" class="btn btn-primary">
                    {{ __('Register') }}
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
function addSocialLink() {
    const container = document.querySelector('.social-links-container');
    const newItem = document.createElement('div');
    newItem.className = 'social-link-item mb-2';
    newItem.innerHTML = `
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">🌐</span>
            </div>
            <input type="url" class="form-control" name="social_links[]" placeholder="https://twitter.com/tu-perfil">
            <div class="input-group-append">
                <button type="button" class="btn btn-danger btn-remove-social" onclick="removeSocialLink(this)">-</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
}

function removeSocialLink(button) {
    button.closest('.social-link-item').remove();
}

// Restaurar valores anteriores en caso de errores de validación
document.addEventListener('DOMContentLoaded', function() {
    @if(old('social_links'))
        const container = document.querySelector('.social-links-container');
        const oldLinks = @json(old('social_links'));
        
        // Remover el campo inicial si hay valores anteriores
        if(oldLinks.length > 0) {
            container.innerHTML = '';
        }
        
        oldLinks.forEach(function(link, index) {
            if(link) {
                const newItem = document.createElement('div');
                newItem.className = 'social-link-item mb-2';
                newItem.innerHTML = `
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">🌐</span>
                        </div>
                        <input type="url" class="form-control" name="social_links[]" value="${link}">
                        <div class="input-group-append">
                            ${index === 0 ? 
                                '<button type="button" class="btn btn-success btn-add-social" onclick="addSocialLink()">+</button>' :
                                '<button type="button" class="btn btn-danger btn-remove-social" onclick="removeSocialLink(this)">-</button>'
                            }
                        </div>
                    </div>
                `;
                container.appendChild(newItem);
            }
        });
    @endif
});
</script>
@endpush
