<div>

    @if (session('status') === 'password-updated')

        <div class="profile-status">

            <i class="fa-solid fa-circle-check me-2"></i>

            Password berhasil diperbarui.

        </div>

    @endif


    <form method="post"
          action="{{ route('password.update') }}">

        @csrf

        @method('put')


        {{-- CURRENT PASSWORD --}}

        <div class="mb-4">

            <label for="current_password">

                Password Saat Ini

            </label>

            <input
                id="current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                placeholder="Masukkan password saat ini">

            @if ($errors->updatePassword->get('current_password'))

                <div class="text-danger small mt-2">

                    {{ $errors->updatePassword->first('current_password') }}

                </div>

            @endif

        </div>


        {{-- NEW PASSWORD --}}

        <div class="mb-4">

            <label for="password">

                Password Baru

            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                placeholder="Masukkan password baru">

            @if ($errors->updatePassword->get('password'))

                <div class="text-danger small mt-2">

                    {{ $errors->updatePassword->first('password') }}

                </div>

            @endif

        </div>


        {{-- CONFIRM PASSWORD --}}

        <div class="mb-4">

            <label for="password_confirmation">

                Konfirmasi Password Baru

            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                placeholder="Ulangi password baru">

            @if ($errors->updatePassword->get('password_confirmation'))

                <div class="text-danger small mt-2">

                    {{ $errors->updatePassword->first('password_confirmation') }}

                </div>

            @endif

        </div>


        <div class="d-flex justify-content-end">

            <button
                type="submit"
                class="btn btn-warning text-white px-4">

                <i class="fa-solid fa-key me-2"></i>

                Perbarui Password

            </button>

        </div>

    </form>

</div>