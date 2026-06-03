<x-layouts.app>
    <x-slot name="header">
        <x-h2>{{ __('Email Lists') }}</x-h2>
    </x-slot>

    <x-card>
        @forelse ($emailLists as $lList)
            <!-- Fazer lista das listas -->
        @empty
            <div class="flex justify-center items-center">
                <x-link-button href="{{ route('email-lists.create') }}">
                    {{ __('Create your first email list ') }}
                </x-link-button>
            </div>
        @endforelse

    </x-card>
</x-layouts.app>
