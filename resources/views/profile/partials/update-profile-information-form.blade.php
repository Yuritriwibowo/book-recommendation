<div>

    @if (session('status') === 'profile-updated')

        <div class="profile-status">

            <i class="fa-solid fa-circle-check me-2"></i>

            Informasi profil berhasil diperbarui.

        </div>

    @endif


    <form method="post"
          action="{{ route('profile.update') }}">

        @csrf

        @method('patch')


        {{-- NAME --}}

        <div class="mb-4">

            <label for="name">

                Nama

            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name">

            @if ($errors->get('name'))

                <div class="text-danger small mt-2">

                    {{ $errors->first('name') }}

                </div>

            @endif

        </div>


        {{-- EMAIL --}}

        <div class="mb-4">

            <label for="email">

                Email

            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username">

            @if ($errors->get('email'))

                <div class="text-danger small mt-2">

                    {{ $errors->first('email') }}

                </div>

            @endif

        </div>


        <div class="d-flex justify-content-end">

            <button
                type="submit"
                class="btn btn-primary px-4">

                <i class="fa-solid fa-floppy-disk me-2"></i>

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>