<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        Thông tin cá nhân
    </x-slot>

    <x-slot name="description">
        Cập nhật họ tên, email và địa chỉ nhận hàng mặc định.
    </x-slot>

    <x-slot name="form">
        <!-- Profile Photo -->
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6">
                <!-- Profile Photo File Input -->
                <input type="file" class="hidden"
                            wire:model="photo"
                            x-ref="photo"
                            x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <x-label for="photo" value="Ảnh đại diện" />

                <div class="mt-2 flex flex-wrap items-center gap-4">
                    <div x-show="! photoPreview">
                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-black/[0.08]">
                    </div>

                    <div x-show="photoPreview" style="display: none;">
                        <span class="block h-16 w-16 rounded-2xl bg-cover bg-no-repeat bg-center ring-1 ring-black/[0.08]"
                              x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()">
                            Chọn ảnh mới
                        </x-secondary-button>

                        @if ($this->user->profile_photo_path)
                            <x-secondary-button type="button" wire:click="deleteProfilePhoto">
                                Gỡ ảnh
                            </x-secondary-button>
                        @endif
                    </div>
                </div>

                <x-input-error for="photo" class="mt-2" />
            </div>
        @endif

        <!-- Name -->
        <div class="col-span-6 sm:col-span-3">
            <x-label for="name" value="Họ và tên" />
            <x-input id="name" type="text" class="block w-full" wire:model.defer="state.name" autocomplete="name" />
            <x-input-error for="name" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="col-span-6 sm:col-span-3">
            <x-label for="email" value="Email" />
            <x-input id="email" type="email" class="block w-full" wire:model.defer="state.email" autocomplete="username" />
            <x-input-error for="email" class="mt-2" />

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-zad-muted">
                    Email của bạn chưa được xác minh.

                    <button type="button" class="font-semibold text-zad-teal underline hover:text-zad-tealHover focus:outline-none" wire:click.prevent="sendEmailVerification">
                        Gửi lại email xác minh
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p class="mt-2 text-sm font-medium text-zad-teal">
                        Liên kết xác minh mới đã được gửi đến email của bạn.
                    </p>
                @endif
            @endif
        </div>

        <!-- Phone -->
        <div class="col-span-6 sm:col-span-3">
            <x-label for="phone" value="Số điện thoại" />
            <x-input id="phone" type="tel" class="block w-full" placeholder="09xx xxx xxx" wire:model.defer="state.phone" autocomplete="tel" />
            <x-input-error for="phone" class="mt-2" />
        </div>

        <!-- Address -->
        <div class="col-span-6 sm:col-span-3">
            <x-label for="address" value="Địa chỉ giao hàng" />
            <x-input id="address" type="text" class="block w-full" placeholder="Số nhà, đường, quận/huyện, tỉnh/thành" wire:model.defer="state.address" autocomplete="street-address" />
            <x-input-error for="address" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="text-sm font-medium text-zad-teal" on="saved">
            Đã lưu thay đổi.
        </x-action-message>

        <x-button wire:loading.attr="disabled" wire:target="photo">
            Lưu thông tin
        </x-button>
    </x-slot>
</x-form-section>
