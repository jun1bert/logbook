
<div class="space-y-4">

    {{-- General information --}}

    <section class="elab-card">

        <h3 class="elab-section-title">

            General Information

        </h3>

        <p class="mt-1 text-sm text-slate-500">

            Configure the category name and description.

        </p>

        <div class="mt-5 space-y-5">

            {{-- Category name --}}

            <div>

                <label for="name" class="elab-form-label">

                    Category Name
                    <span class="text-red-500">*</span>

                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $concern->name) }}"
                    placeholder="Enter the category name"
                    maxlength="150"
                    class="elab-input w-full"
                    required
                    autofocus
                >

                @error('name')

                    <p class="elab-form-error">

                        {{ $message }}

                    </p>

                @enderror

                @error('slug')

                    <p class="elab-form-error">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- Description --}}

            <div>

                <label for="description"
                       class="elab-form-label">

                    Description

                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="255"
                    placeholder="Briefly describe this concern category..."
                    class="elab-input w-full"
                >{{ old('description', $concern->description) }}</textarea>

                <p class="mt-1 text-xs text-slate-500">

                    Optional. Maximum of 255 characters.

                </p>

                @error('description')

                    <p class="elab-form-error">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- Stable identifier --}}

            @if ($concern->exists)

                <div>

                    <label for="slug"
                           class="elab-form-label">

                        Category Identifier

                    </label>

                    <input
                        type="text"
                        id="slug"
                        value="{{ $concern->slug }}"
                        class="elab-input w-full bg-slate-50"
                        readonly
                    >

                    <p class="mt-1 text-xs text-slate-500">

                        This identifier remains unchanged
                        when the category is renamed.

                    </p>

                </div>

            @endif

        </div>

    </section>


    {{-- Kiosk configuration --}}

    <section class="elab-card">

        <h3 class="elab-section-title">

            Kiosk Configuration

        </h3>

        <p class="mt-1 text-sm text-slate-500">

            Control how this concern appears on the student kiosk.

        </p>

        <div class="mt-5 space-y-5">

            {{-- Display order --}}

            <div>

                <label for="sort_order"
                       class="elab-form-label">

                    Display Order
                    <span class="text-red-500">*</span>

                </label>

                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="{{ old('sort_order', $concern->sort_order) }}"
                    min="0"
                    max="9999"
                    step="1"
                    class="elab-input w-full"
                    required
                >

                <p class="mt-1 text-xs text-slate-500">

                    Lower numbers appear first on the kiosk.

                </p>

                @error('sort_order')

                    <p class="elab-form-error">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            {{-- Require additional details --}}

            <div class="rounded-xl border border-slate-200 p-4">

                <label class="flex cursor-pointer items-start gap-3">

                    <input
                        type="hidden"
                        name="requires_details"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="requires_details"
                        value="1"
                        class="mt-1 rounded border-slate-300 text-green-800 focus:ring-green-700"
                        @checked(old('requires_details', $concern->requires_details))
                    >

                    <div>

                        <p class="text-sm font-semibold text-slate-800">

                            Require Additional Details

                        </p>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">

                            Students must provide a short description
                            before completing their UConnect logbook entry.

                        </p>

                    </div>

                </label>

                @error('requires_details')

                    <p class="elab-form-error">

                        {{ $message }}

                    </p>

                @enderror

            </div>

        </div>

    </section>


    {{-- Availability --}}

    <section class="elab-card">

        <h3 class="elab-section-title">

            Availability

        </h3>

        <p class="mt-1 text-sm text-slate-500">

            Manage whether students can select this concern.

        </p>

        <div class="mt-4 rounded-xl border border-slate-200 p-4">

            <label class="flex cursor-pointer items-start gap-3">

                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    class="mt-1 rounded border-slate-300 text-green-800 focus:ring-green-700"
                    @checked(old('is_active', $concern->is_active))
                >

                <div>

                    <p class="text-sm font-semibold text-slate-800">

                        Active Category

                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">

                        Active categories will be available on the
                        UConnect assistance selection screen.

                    </p>

                </div>

            </label>

            @error('is_active')

                <p class="elab-form-error">

                    {{ $message }}

                </p>

            @enderror

        </div>

    </section>


    {{-- Form actions --}}

    <div class="flex flex-wrap items-center justify-end gap-2">

        <a href="{{ route('admin.concerns.index') }}"
           class="elab-btn elab-btn-secondary">

            Cancel

        </a>

        <button
            type="submit"
            class="elab-btn elab-btn-primary"
            :disabled="submitting"
        >

            <span x-show="!submitting">

                {{ $submitLabel }}

            </span>

            <span x-show="submitting" x-cloak>

                Saving...

            </span>

        </button>

    </div>

</div>
