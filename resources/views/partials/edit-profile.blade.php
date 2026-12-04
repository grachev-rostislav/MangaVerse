{{-- Окно редактирования профиля --}}
<div class="window-edit-profile {{ $errors->has('password') ? 'active' : '' }}" id="edit-profile-window">
    <p>Редактирование профиля</p>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="edit-avatar-div">
            <div class="edit-avatar-image">
                <img src="{{ auth()->user()->avatar
                        ? asset('storage/' . auth()->user()->avatar)
                        : asset('img/header/Avatar.svg') }}" alt="Аватар">
            </div>
            <div class="edit-avatar-actions">
                <label class="edit-avatar-label" for="edit-avatar-input">Выбрать фото</label>
                <input type="file" name="avatar" id="edit-avatar-input" accept="image/*" hidden>
            </div>
        </div>

        <input type="text" name="nickname" class="edit-nickname-input"
               value="{{ old('nickname', auth()->user()->nickname ?? 'Новый пользователь') }}"
               placeholder="Никнейм" maxlength="50">

        @error('nickname')
        <p class="form-error">{{ $message }}</p>
        @enderror

        <button type="submit">Сохранить</button>
    </form>

    <button type="button" class="delete-profile-btn" id="open-delete-profile">
        Удалить аккаунт
    </button>
</div>

{{-- Окно подтверждения удаления аккаунта --}}
<div class="window-delete-profile {{ $errors->has('password') ? 'active' : '' }}" id="delete-profile-window">
    <p>Удаление аккаунта</p>

    <p class="delete-profile-warning">
        Аккаунт будет удалён безвозвратно. Ваши каталоги исчезнут,
        а предложенные произведения и цитаты останутся.
    </p>

    <form action="{{ route('profile.destroy') }}" method="POST">
        @csrf
        @method('DELETE')

        <input type="password" name="password" class="delete-profile-password-input"
               placeholder="Введите ваш пароль" autocomplete="current-password">

        @error('password')
        <p class="form-error">{{ $message }}</p>
        @enderror

        <div class="delete-profile-actions">
            <button type="button" class="delete-profile-cancel" id="close-delete-profile">
                Отмена
            </button>
            <button type="submit" class="delete-profile-confirm">Удалить</button>
        </div>
    </form>
</div>
