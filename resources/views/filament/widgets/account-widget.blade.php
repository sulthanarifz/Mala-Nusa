<x-filament-widgets::widget>
    <x-filament::section>

        <div class="account-widget-content">

            <div class="account-widget-user">

                @php
                    $names = collect(preg_split('/\s+/', trim(auth()->user()->name)))
                        ->filter()
                        ->values();

                    $initials = $names->count() === 1
                        ? mb_strtoupper(mb_substr($names->first(), 0, 1))
                        : mb_strtoupper(
                            mb_substr($names->first(), 0, 1) .
                            mb_substr($names->last(), 0, 1)
                        );
                @endphp

                <div class="account-widget-avatar">
                    {{ $initials }}
                </div>

                <div class="account-widget-info">
                    <p class="account-widget-title">
                        Welcome
                    </p>

                    <p class="account-widget-name">
                        {{ auth()->user()->name }}
                    </p>
                </div>

            </div>

            <div class="account-widget-actions">

                <x-filament::button
                    tag="a"
                    href="{{ filament()->getProfileUrl() }}"
                    color="gray"
                    icon="heroicon-o-user-circle"
                    size="sm"
                >
                    Profile
                </x-filament::button>

                <form
                    method="POST"
                    action="{{ filament()->getLogoutUrl() }}"
                >
                    @csrf

                    <x-filament::button
                        type="submit"
                        color="gray"
                        icon="heroicon-o-arrow-left-start-on-rectangle"
                        size="sm"
                    >
                        Sign out
                    </x-filament::button>
                </form>

            </div>

        </div>

    </x-filament::section>
</x-filament-widgets::widget>