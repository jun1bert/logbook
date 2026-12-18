
{{-- General information --}}

<section class="elab-card">

    <div class="mb-5">

        <h2 class="elab-section-title">
            General Information
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Basic information about the logging location.
        </p>

    </div>

    <div class="space-y-5">

        {{-- Location name --}}

        <div>

            <label
                for="name"
                class="elab-form-label"
            >
                Location Name
                <span class="text-red-500">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="elab-input"
                value="{{ old('name', $location->name) }}"
                placeholder="Enter the location name"
                maxlength="255"
                required
                autofocus
            >

            @error('name')

                <p class="elab-form-error">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Description --}}

        <div>

            <label
                for="description"
                class="elab-form-label"
            >
                Description
            </label>

            <textarea
                id="description"
                name="description"
                class="elab-input"
                rows="3"
                maxlength="255"
                placeholder="Optional description of this location"
            >{{ old('description', $location->description) }}</textarea>

            <p class="mt-1 text-xs text-slate-500">
                Maximum of 255 characters.
            </p>

            @error('description')

                <p class="elab-form-error">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Kiosk URL --}}

        <div>

            <label class="elab-form-label">
                Kiosk URL
            </label>

            @if ($location->exists)

                <input
                    type="text"
                    class="elab-input bg-slate-50"
                    value="{{ route('kiosk.index', $location->slug) }}"
                    aria-label="Existing kiosk URL"
                    readonly
                >

                <p class="mt-2 text-xs text-slate-500">
                    The kiosk URL remains unchanged when the location is renamed.
                </p>

            @else

                <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-3">

                    <p class="text-sm text-slate-500">
                        A unique kiosk URL will be generated automatically from the location name.
                    </p>

                </div>

            @endif

            @error('slug')

                <p class="elab-form-error">
                    {{ $message }}
                </p>

            @enderror

        </div>

    </div>

</section>


{{-- Service configuration --}}

<section class="elab-card">

    <div class="mb-5">

        <h2 class="elab-section-title">
            Available Services
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Select the services available at this location.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">

        {{-- Computer usage --}}

        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 hover:border-green-700">

            <input
                type="hidden"
                name="allow_computer_usage"
                value="0"
            >

            <input
                type="checkbox"
                name="allow_computer_usage"
                value="1"
                class="mt-1 h-4 w-4 rounded border-slate-300 text-green-800 focus:ring-green-700"

                @checked(
                    old(
                        'allow_computer_usage',
                        $location->allow_computer_usage
                    )
                )
            >

            <div class="min-w-0 flex-1">

                <div class="mb-2 flex items-center gap-2 text-green-800">

                    <x-elab.icon name="monitor" />

                    <span class="font-bold">
                        Computer Usage
                    </span>

                </div>

                <p class="text-xs leading-relaxed text-slate-500">
                    Allow students to record visits for computer laboratory usage.
                </p>

            </div>

        </label>


        {{-- UConnect assistance --}}

        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 hover:border-green-700">

            <input
                type="hidden"
                name="allow_uconnect"
                value="0"
            >

            <input
                type="checkbox"
                name="allow_uconnect"
                value="1"
                class="mt-1 h-4 w-4 rounded border-slate-300 text-green-800 focus:ring-green-700"

                @checked(
                    old(
                        'allow_uconnect',
                        $location->allow_uconnect
                    )
                )
            >

            <div class="min-w-0 flex-1">

                <div class="mb-2 flex items-center gap-2 text-green-800">

                    <x-elab.icon name="headset" />

                    <span class="font-bold">
                        UConnect Assistance
                    </span>

                </div>

                <p class="text-xs leading-relaxed text-slate-500">
                    Allow students to record visits for UConnect account assistance.
                </p>

            </div>

        </label>

    </div>

    @error('services')

        <p class="elab-form-error">
            {{ $message }}
        </p>

    @enderror

    @error('allow_computer_usage')

        <p class="elab-form-error">
            {{ $message }}
        </p>

    @enderror

    @error('allow_uconnect')

        <p class="elab-form-error">
            {{ $message }}
        </p>

    @enderror

</section>


{{-- Location status --}}

<section class="elab-card">

    <div class="mb-4">

        <h2 class="elab-section-title">
            Location Status
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Control whether this location is operational.
        </p>

    </div>

    <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4">

        <div>

            <p class="font-semibold text-slate-900">
                Active Location
            </p>

            <p class="mt-1 text-xs text-slate-500">
                Enable public kiosk access for this location.
            </p>

        </div>

        <input
            type="hidden"
            name="is_active"
            value="0"
        >

        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="h-5 w-5 rounded border-slate-300 text-green-800 focus:ring-green-700"
            @checked(old('is_active', $location->is_active))
        >

    </label>

    @error('is_active')

        <p class="elab-form-error">
            {{ $message }}
        </p>

    @enderror

</section>


{{-- Form actions --}}

<div class="flex flex-wrap items-center justify-end gap-2">

    <a
        href="{{ route('admin.locations.index') }}"
        class="elab-btn elab-btn-secondary"
    >
        Cancel
    </a>

    <button
        type="submit"
        class="elab-btn elab-btn-primary"
        :disabled="submitting"
    >

        <span x-show="!submitting">
            {{ $location->exists
                ? 'Save Changes'
                : 'Create Location' }}
        </span>

        <span x-show="submitting" x-cloak>
            Saving...
        </span>

    </button>

</div>
