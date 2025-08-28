<div class="mb-3">
    <label for="name" class="form-label">Nom</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        Mot de passe
        @if(isset($user)) <small class="text-muted">(laisser vide pour ne pas changer)</small> @endif
    </label>
    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">Confirmer mot de passe</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
</div>

<div class="mb-3">
    <label for="profil" class="form-label">Profil</label>
    <select name="profil" id="profil" class="form-control">
        <option value="">-- Sélectionnez un profil --</option>
        @foreach ($profils as $profil)
            <option value="{{ $profil }}" {{ (old('profil', $user->profil ?? '') == $profil) ? 'selected' : '' }}>
                {{ ucfirst($profil) }}
            </option>
        @endforeach
    </select>
    @error('profil')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>