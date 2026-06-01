<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Avatar') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your profile picture.') }}
        </p>
    </header>

    <div class="mt-6 flex items-center gap-6">
        <img
            src="{{ config('services.api.base_url') }}/api/user/{{ $user->id }}/avatar"
            alt="{{ $user->name }}"
            class="w-20 h-20 rounded-full object-cover border"
            onerror="this.src='https://www.gravatar.com/avatar/{{ md5(strtolower(trim($user->email))) }}?s=80&d=mp'"
        >

        <form method="post" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="flex items-center gap-4">
            @csrf

            <x-text-input
                id="avatar"
                name="avatar"
                type="file"
                accept="image/*"
                class="block w-full text-sm"
            />

            <x-primary-button>{{ __('Upload') }}</x-primary-button>

            @if (session('status') === 'avatar-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Updated.') }}</p>
            @endif
        </form>
    </div>
</section>
