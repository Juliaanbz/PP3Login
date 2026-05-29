<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#EDEDEC] leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#0a0a0a] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-[#161615] shadow-[inset_0px_0px_0px_1px_#975BB3] rounded-lg text-[#EDEDEC]">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-[#161615] shadow-[inset_0px_0px_0px_1px_#975BB3] rounded-lg text-[#EDEDEC]">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-[#161615] shadow-[inset_0px_0px_0px_1px_#975BB3] rounded-lg text-[#EDEDEC]">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

