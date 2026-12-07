@php
    $editing = isset($opportunity);
@endphp


{{-- =========================================================
     TITLE + TYPE
========================================================= --}}

<div class="row">

    <div class="col-md-8 mb-3">

        <label for="title"
               class="form-label">

            <i class="bi bi-card-heading me-1"
               aria-hidden="true"></i>

            Opportunity Title

        </label>


        <input type="text"
               class="form-control
                      @error('title') is-invalid @enderror"
               id="title"
               name="title"
               value="{{ old(
                   'title',
                   $editing ? $opportunity->title : ''
               ) }}"
               maxlength="255"
               required>


        @error('title')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    <div class="col-md-4 mb-3">

        <label for="type"
               class="form-label">

            <i class="bi bi-tag me-1"
               aria-hidden="true"></i>

            Type

        </label>


        <select class="form-select
                       @error('type') is-invalid @enderror"
                id="type"
                name="type"
                required>

            <option value="">
                Select Type
            </option>


            <option value="job"
                @selected(
                    old(
                        'type',
                        $editing ? $opportunity->type : ''
                    ) === 'job'
                )>

                Job

            </option>


            <option value="internship"
                @selected(
                    old(
                        'type',
                        $editing ? $opportunity->type : ''
                    ) === 'internship'
                )>

                Internship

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
     COMPANY + LOCATION
========================================================= --}}

<div class="row">

    <div class="col-md-6 mb-3">

        <label for="company_name"
               class="form-label">

            <i class="bi bi-building me-1"
               aria-hidden="true"></i>

            Company / Organization

        </label>


        <input type="text"
               class="form-control
                      @error('company_name') is-invalid @enderror"
               id="company_name"
               name="company_name"
               value="{{ old(
                   'company_name',
                   $editing ? $opportunity->company_name : ''
               ) }}"
               maxlength="255"
               required>


        @error('company_name')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    <div class="col-md-6 mb-3">

        <label for="location"
               class="form-label">

            <i class="bi bi-geo-alt me-1"
               aria-hidden="true"></i>

            Location

        </label>


        <input type="text"
               class="form-control
                      @error('location') is-invalid @enderror"
               id="location"
               name="location"
               value="{{ old(
                   'location',
                   $editing ? $opportunity->location : ''
               ) }}"
               placeholder="e.g. Lahore, Pakistan / Remote"
               maxlength="255">


        @error('location')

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


    <textarea class="form-control
                     @error('description') is-invalid @enderror"
              id="description"
              name="description"
              rows="8"
              required>{{ old(
                  'description',
                  $editing ? $opportunity->description : ''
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
     REQUIREMENTS
========================================================= --}}

<div class="mb-3">

    <label for="requirements"
           class="form-label">

        <i class="bi bi-list-check me-1"
           aria-hidden="true"></i>

        Requirements

    </label>


    <textarea class="form-control
                     @error('requirements') is-invalid @enderror"
              id="requirements"
              name="requirements"
              rows="6">{{ old(
                  'requirements',
                  $editing ? $opportunity->requirements : ''
              ) }}</textarea>


    @error('requirements')

        <div class="aq-form-error">

            <i class="bi bi-exclamation-circle me-1"
               aria-hidden="true"></i>

            {{ $message }}

        </div>

    @enderror

</div>


{{-- =========================================================
     DEADLINE + STATUS
========================================================= --}}

<div class="row">

    <div class="col-md-6 mb-4">

        <label for="deadline"
               class="form-label">

            <i class="bi bi-calendar-event me-1"
               aria-hidden="true"></i>

            Application Deadline

        </label>


        <input type="date"
               class="form-control
                      @error('deadline') is-invalid @enderror"
               id="deadline"
               name="deadline"
               value="{{ old(
                   'deadline',
                   $editing && $opportunity->deadline
                       ? $opportunity->deadline->format('Y-m-d')
                       : ''
               ) }}">


        @error('deadline')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    <div class="col-md-6 mb-4">

        <label for="status"
               class="form-label">

            <i class="bi bi-activity me-1"
               aria-hidden="true"></i>

            Status

        </label>


        <select class="form-select
                       @error('status') is-invalid @enderror"
                id="status"
                name="status"
                required>

            @foreach([
                'draft' => 'Draft',
                'published' => 'Published',
                'closed' => 'Closed'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected(
                        old(
                            'status',
                            $editing
                                ? $opportunity->status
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