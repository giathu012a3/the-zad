<x-action-section>
    <x-slot name="title">
        Xóa tài khoản
    </x-slot>

    <x-slot name="description">
        Xóa vĩnh viễn tài khoản và toàn bộ dữ liệu liên quan.
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl rounded-2xl border border-zad-accent/20 bg-zad-accentSoft/60 p-4 text-sm leading-relaxed text-zad-ink">
            Khi tài khoản bị xóa, thông tin cá nhân, lịch sử giỏ hàng và dữ liệu liên quan sẽ bị xóa vĩnh viễn và không thể khôi phục.
        </div>

        <div class="mt-5">
            <x-danger-button wire:click="confirmUserDeletion" wire:loading.attr="disabled">
                Xóa tài khoản
            </x-danger-button>
        </div>

        <!-- Delete User Confirmation Modal -->
        <x-dialog-modal wire:model="confirmingUserDeletion">
            <x-slot name="title">
                Xóa tài khoản
            </x-slot>

            <x-slot name="content">
                Bạn có chắc chắn muốn xóa tài khoản vĩnh viễn? Vui lòng nhập mật khẩu hiện tại để xác nhận thao tác này.

                <div class="mt-4" x-data="{}" x-on:confirming-delete-user.window="setTimeout(() => $refs.password.focus(), 250)">
                    <x-input type="password" class="mt-1 block w-full sm:w-3/4"
                                autocomplete="current-password"
                                placeholder="Mật khẩu hiện tại"
                                x-ref="password"
                                wire:model.defer="password"
                                wire:keydown.enter="deleteUser" />

                    <x-input-error for="password" class="mt-2" />
                </div>
            </x-slot>

            <x-slot name="footer">
                <x-secondary-button wire:click="$toggle('confirmingUserDeletion')" wire:loading.attr="disabled">
                    Hủy
                </x-secondary-button>

                <x-danger-button wire:click="deleteUser" wire:loading.attr="disabled">
                    Xóa vĩnh viễn
                </x-danger-button>
            </x-slot>
        </x-dialog-modal>
    </x-slot>
</x-action-section>
