<div>

    <div class="delete-warning">

        <i class="fa-solid fa-triangle-exclamation"></i>

        <div>

            <strong>
                PERINGATAN!
            </strong>

            <span>
                Tindakan ini tidak dapat dibatalkan.
                Semua data yang berkaitan dengan akun Anda
                akan dihapus secara permanen.
            </span>

        </div>

    </div>


    <form method="post"
          action="{{ route('profile.destroy') }}">

        @csrf

        @method('delete')


        <div class="mb-4">

            <label for="delete_password">

                Password Saat Ini

            </label>

            <input
                id="delete_password"
                name="password"
                type="password"
                placeholder="Masukkan password untuk konfirmasi"
                required>

            @if ($errors->userDeletion->get('password'))

                <div class="text-danger small mt-2">

                    {{ $errors->userDeletion->first('password') }}

                </div>

            @endif

        </div>


        <button
            type="submit"
            class="btn btn-danger px-4"
            onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen?')">

            <i class="fa-solid fa-trash me-2"></i>

            Hapus Akun Saya

        </button>

    </form>

</div>