
@extends('layouts.kiosk')

@section('content')
    <section
        class="kiosk-screen"
        aria-labelledby="check-in-title"
        x-data="studentCheckIn"
        x-effect="$dispatch('visit-step', { step })"
        data-lookup-url="{{ route('kiosk.student.lookup') }}"
        data-visit-url="{{ route('kiosk.visits.store', $location->slug) }}"
        data-location-slug="{{ $location->slug }}"
        data-csrf="{{ csrf_token() }}"
    >
        <div class="kiosk-scanner" aria-hidden="true" x-show="step === 1">
            <x-elab.icon name="monitor" :size="56" />
            <div class="kiosk-scan-line"></div>
        </div>

        <div class="kiosk-success-icon" x-show="successMessage" x-cloak aria-hidden="true">
            <x-elab.icon name="check-circle" :size="56" />
        </div>

        <h1 id="check-in-title" class="kiosk-title" tabindex="-1" x-ref="checkInTitle" x-text="successMessage || (step === 1 ? 'Welcome, Student!' : (step === 3 ? 'Confirm your visit' : (purpose === 'uconnect' ? 'Select your concern' : 'Select your purpose')))">
            Welcome, Student!
        </h1>

        <p class="kiosk-description" x-show="step === 1">
            Enter your Student ID to begin your visit.
        </p>

        <div class="kiosk-divider" x-show="step === 1">
            Student Identification
        </div>

        <form
            @submit.prevent="checkStudentId()"
            x-show="!verified && !successMessage"
        >
            <label for="student-id" class="kiosk-label">
                Student ID Number
            </label>

            <div class="kiosk-input-group">
                <div class="kiosk-input-icon" aria-hidden="true">
                    <x-elab.icon name="profile" :size="20" />
                </div>

                <input
                    type="text"
                    id="student-id"
                    x-ref="studentIdInput"
                    class="kiosk-input"
                    x-model="studentId"
                    @input="message = ''; successMessage = ''"
                    :disabled="loading"
                    placeholder="Enter your Student ID"
                    autocomplete="off"
                    autocapitalize="off"
                    spellcheck="false"
                    maxlength="50"
                    required
                    autofocus
                >
            </div>

            <p
                class="kiosk-error"
                x-show="message"
                x-text="message"
                role="status"
                x-cloak
            ></p>

            <button
                type="submit"
                class="kiosk-btn kiosk-btn-primary kiosk-button-spacing"
                disabled
                :disabled="!studentId.trim() || loading"
            >
                <span x-show="!loading">
                    Continue
                </span>

                <span x-show="loading" x-cloak>
                    Verifying Student ID...
                </span>

                <x-elab.icon name="arrow-right" :size="19" />
            </button>
        </form>

        <button
            type="button"
            class="kiosk-btn kiosk-btn-primary kiosk-button-spacing"
            x-show="successMessage"
            @click="startNextVisit()"
            x-cloak
        >
            Start another visit
        </button>

        <template x-if="verified && student">
            <div class="student-verification">

                @if ($location->allow_computer_usage || $concerns->isNotEmpty())
                    <form @submit.prevent="confirmVisit()" class="kiosk-button-spacing">
                        <fieldset :disabled="loading">
                            <legend class="sr-only">Visit purpose</legend>
                            <div class="kiosk-purpose-grid" x-show="!purpose" @change="selectPurpose($event.target.value)">
                                @if ($location->allow_computer_usage)
                                    <label class="kiosk-purpose-card">
                                        <x-elab.icon name="monitor" :size="24" aria-hidden="true" />
                                        <span>Computer use</span>
                                        <input type="radio" name="purpose" value="computer" :checked="purpose === 'computer'" :disabled="reviewing" required>
                                    </label>
                                @endif
                                @if ($concerns->isNotEmpty())
                                    <label class="kiosk-purpose-card">
                                        <x-elab.icon name="headset" :size="24" aria-hidden="true" />
                                        <span>UConnect assistance</span>
                                        <input type="radio" name="purpose" value="uconnect" :checked="purpose === 'uconnect'" :disabled="reviewing" required>
                                    </label>
                                @endif
                            </div>

                            <div class="kiosk-visit-summary" x-show="purpose">
                                <span class="kiosk-visit-summary-icon" aria-hidden="true">
                                    <span x-show="purpose === 'computer'"><x-elab.icon name="monitor" :size="24" /></span>
                                    <span x-show="purpose === 'uconnect'"><x-elab.icon name="headset" :size="24" /></span>
                                </span>
                                <dl class="kiosk-visit-summary-text">
                                    <dt class="kiosk-label">Selected purpose</dt>
                                    <dd x-text="purpose === 'computer' ? 'Computer use' : 'UConnect assistance'"></dd>
                                    <dt class="sr-only" x-show="concernName">Concern</dt>
                                    <dd class="kiosk-visit-concern" x-show="concernName" x-text="concernName"></dd>
                                </dl>
                                <button type="button" class="kiosk-text-action" @click="selectPurpose('')">Edit purpose</button>
                            </div>

                            @if ($concerns->isNotEmpty())
                                <div x-show="purpose === 'uconnect' && !reviewing" class="kiosk-purpose-grid" role="group" aria-label="UConnect concerns">
                                    @foreach ($concerns as $concern)
                                        <button
                                            type="button"
                                            class="kiosk-btn kiosk-btn-secondary"
                                            data-concern-id="{{ $concern->id }}"
                                            data-concern-name="{{ $concern->name }}"
                                            data-requires-details="{{ (int) $concern->requires_details }}"
                                            @click="selectConcern($el.dataset)"
                                        >{{ $concern->name }}</button>
                                    @endforeach
                                </div>
                                <div x-show="reviewing && requiresDetails" class="kiosk-button-spacing">
                                    <label for="visit-details" class="kiosk-label">Describe your concern</label>
                                    <textarea id="visit-details" class="kiosk-input" x-ref="visitDetails" x-model="details" rows="3" maxlength="1000" :required="reviewing && requiresDetails"></textarea>
                                </div>
                            @endif
                        </fieldset>
                        <p class="kiosk-error" x-show="message" x-text="message" role="status"></p>
                        <button type="submit" class="kiosk-btn kiosk-btn-primary kiosk-button-spacing" x-ref="confirmVisit" x-show="reviewing" :disabled="loading || !reviewing">
                            <x-elab.icon name="check-circle" :size="20" aria-hidden="true" />
                            <span x-text="loading ? 'Recording visit…' : 'Confirm visit'">Confirm visit</span>
                        </button>
                    </form>
                @else
                    <p class="kiosk-error">No visit purposes are available at this kiosk.</p>
                @endif

                <details class="kiosk-verified-details">
                    <summary>Verified student details</summary>
                    <dl class="student-info-card">
                        <dt class="kiosk-label">Student ID</dt>
                        <dd x-text="student.code"></dd>

                        <dt class="kiosk-label">Full Name</dt>
                        <dd x-text="student.name"></dd>

                        <dt class="kiosk-label">College</dt>
                        <dd x-text="student.college"></dd>

                        <dt class="kiosk-label">Course</dt>
                        <dd x-text="student.course"></dd>
                    </dl>
                </details>

                <button
                    type="button"
                    class="kiosk-text-action kiosk-reset-student"
                    @click="resetStudent()"
                    :disabled="loading"
                >
                    Use Another Student ID
                </button>

            </div>
        </template>

        <p class="kiosk-help">
            <a href="{{ route('home') }}">
                Back to kiosk selection
            </a>
        </p>
    </section>
@endsection
