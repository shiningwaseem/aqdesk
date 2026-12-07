@php
    $editing = isset($event);
@endphp


{{-- =========================================================
     TITLE + TYPE
========================================================= --}}

<div class="row">

    <div class="col-lg-8 mb-3">

        <label for="title"
               class="form-label">

            <i class="bi bi-card-heading me-1"
               aria-hidden="true"></i>

            Title

        </label>


        <input type="text"
               class="form-control
                      @error('title') is-invalid @enderror"
               id="title"
               name="title"
               maxlength="255"
               value="{{ old(
                   'title',
                   $editing ? $event->title : ''
               ) }}"
               required>


        @error('title')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    <div class="col-lg-4 mb-3">

        <label for="type"
               class="form-label">

            <i class="bi bi-tag me-1"
               aria-hidden="true"></i>

            Type

        </label>


        <select name="type"
                id="type"
                class="form-select
                       @error('type') is-invalid @enderror"
                required>

            <option value="">
                Select Type
            </option>


            <option value="event"
                @selected(
                    old(
                        'type',
                        $editing ? $event->type : ''
                    ) === 'event'
                )>

                Event

            </option>


            <option value="webinar"
                @selected(
                    old(
                        'type',
                        $editing ? $event->type : ''
                    ) === 'webinar'
                )>

                Webinar

            </option>

        </select>


        @error('type')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>

</div>


{{-- =========================================================
     DESCRIPTION
========================================================= --}}

<div class="mb-3">

    <label for="description"
           class="form-label">

        <i class="bi bi-card-text me-1"
           aria-hidden="true"></i>

        Description

    </label>


    <textarea name="description"
              id="description"
              class="form-control
                     @error('description') is-invalid @enderror"
              rows="8"
              maxlength="10000"
              required>{{ old(
                  'description',
                  $editing ? $event->description : ''
              ) }}</textarea>


    @error('description')

        <div class="aq-form-error">

            <i class="bi bi-exclamation-circle me-1"
               aria-hidden="true"></i>

            {{ $message }}

        </div>

    @enderror

</div>


{{-- =========================================================
     LOCATION + WEBINAR URL
========================================================= --}}

<div class="row">

    <div class="col-lg-6 mb-3">

        <label for="location"
               class="form-label">

            <i class="bi bi-geo-alt me-1"
               aria-hidden="true"></i>

            Physical Location

        </label>


        <input type="text"
               name="location"
               id="location"
               class="form-control
                      @error('location') is-invalid @enderror"
               maxlength="255"
               value="{{ old(
                   'location',
                   $editing ? $event->location : ''
               ) }}"
               placeholder="e.g. University Auditorium">


        @error('location')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text">

            <i class="bi bi-info-circle me-1"
               aria-hidden="true"></i>

            Required for physical events.

        </div>

    </div>


    <div class="col-lg-6 mb-3">

        <label for="meeting_url"
               class="form-label">

            <i class="bi bi-camera-video me-1"
               aria-hidden="true"></i>

            Webinar Meeting URL

        </label>


        <input type="url"
               name="meeting_url"
               id="meeting_url"
               class="form-control
                      @error('meeting_url') is-invalid @enderror"
               maxlength="2048"
               value="{{ old(
                   'meeting_url',
                   $editing
                       ? $event->meeting_url
                       : ''
               ) }}"
               placeholder="https://...">


        @error('meeting_url')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text">

            <i class="bi bi-info-circle me-1"
               aria-hidden="true"></i>

            Required for webinars.

        </div>

    </div>

</div>


{{-- =========================================================
     START + END
========================================================= --}}

<div class="row">

    <div class="col-md-6 mb-3">

        <label for="starts_at"
               class="form-label">

            <i class="bi bi-calendar-plus me-1"
               aria-hidden="true"></i>

            Starts At

        </label>


        <input type="datetime-local"
               name="starts_at"
               id="starts_at"
               class="form-control
                      @error('starts_at') is-invalid @enderror"
               value="{{ old(
                   'starts_at',
                   $editing && $event->starts_at
                       ? $event->starts_at->format(
                           'Y-m-d\TH:i'
                       )
                       : ''
               ) }}"
               required>


        @error('starts_at')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    <div class="col-md-6 mb-3">

        <label for="ends_at"
               class="form-label">

            <i class="bi bi-calendar-check me-1"
               aria-hidden="true"></i>

            Ends At

        </label>


        <input type="datetime-local"
               name="ends_at"
               id="ends_at"
               class="form-control
                      @error('ends_at') is-invalid @enderror"
               value="{{ old(
                   'ends_at',
                   $editing && $event->ends_at
                       ? $event->ends_at->format(
                           'Y-m-d\TH:i'
                       )
                       : ''
               ) }}">


        @error('ends_at')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text">

            <i class="bi bi-info-circle me-1"
               aria-hidden="true"></i>

            Optional, but must be after the
            start date/time.

        </div>

    </div>

</div>


{{-- =========================================================
     CAPACITY + STATUS
========================================================= --}}

<div class="row">

    <div class="col-md-6 mb-4">

        <label for="capacity"
               class="form-label">

            <i class="bi bi-people me-1"
               aria-hidden="true"></i>

            Capacity

        </label>


        <input type="number"
               name="capacity"
               id="capacity"
               class="form-control
                      @error('capacity') is-invalid @enderror"
               min="1"
               max="100000"
               value="{{ old(
                   'capacity',
                   $editing ? $event->capacity : ''
               ) }}"
               placeholder="Leave empty for unlimited">


        @error('capacity')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text">

            <i class="bi bi-infinity me-1"
               aria-hidden="true"></i>

            Leave empty for unlimited registrations.

        </div>

    </div>


    <div class="col-md-6 mb-4">

        <label for="status"
               class="form-label">

            <i class="bi bi-activity me-1"
               aria-hidden="true"></i>

            Status

        </label>


        <select name="status"
                id="status"
                class="form-select
                       @error('status') is-invalid @enderror"
                required>

            @foreach([
                'draft' => 'Draft',
                'published' => 'Published',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected(
                        old(
                            'status',
                            $editing
                                ? $event->status
                                : 'draft'
                        ) === $value
                    )>

                    {{ $label }}

                </option>

            @endforeach

        </select>


        @error('status')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>

</div>