<x-form-section submit="updatePassword">
    <x-slot name="title">
        Đổi mật khẩu
    </x-slot>

    <x-slot name="description">
        Dùng mật khẩu mạnh từ 8 ký tự trở lên để giữ an toàn cho tài khoản.
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6">
            <x-label for="current_password" value="Mật khẩu hiện tại" />
            <x-input id="current_password" type="password" class="block w-full sm:max-w-md" wire:model.defer="state.current_password" autocomplete="current-password" />
            <x-input-error for="current_password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-3">
            <x-label for="password" value="Mật khẩu mới" />
            <x-input id="password" type="password" class="block w-full" wire:model.defer="state.password" autocomplete="new-password" />
            <x-input-error for="password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-3">
            <x-label for="password_confirmation" value="Nhập lại mật khẩu mới" />
            <x-input id="password_confirmation" type="password" class="block w-full" wire:model.defer="state.password_confirmation" autocomplete="new-password" />
            <x-input-error for="password_confirmation" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="text-sm font-medium text-zad-teal" on="saved">
            Đã đổi mật khẩu.
        </x-action-message>

        <x-button>
            Cập nhật mật khẩu
        </x-button>
    </x-slot>
</x-form-section>
