<section class="mb-5">
    <div class="card shadow-sm border-danger">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">{{ __('Delete Account') }}</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">
                {{ __('Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda simpan.') }}
            </p>

            <!-- Tombol Delete -->
            <button type="button" class="btn btn-danger mt-3"
                x-data
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                <i class="bi bi-trash"></i> {{ __('Delete Account') }}
            </button>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">{{ __('Confirm Account Deletion') }}</h5>
                        <button type="button" class="btn-close" x-on:click="$dispatch('close')"></button>
                    </div>

                    <div class="modal-body">
                        <p>
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>

                        <!-- Input Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="{{ __('Password') }}" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-body">
                        <button type="button" class="btn btn-secondary"
                            x-on:click="$dispatch('close')">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> {{ __('Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </x-modal>
</section>
