@php
    $editing = isset($podcast);
@endphp


{{-- =========================================================
     TITLE
========================================================= --}}

<div class="mb-3">

    <label for="title"
           class="form-label">

        <i class="bi bi-card-heading me-1"
           aria-hidden="true"></i>

        Podcast Title

    </label>


    <input type="text"
           name="title"
           id="title"
           class="form-control
                  @error('title') is-invalid @enderror"
           maxlength="255"
           value="{{ old(
               'title',
               $editing
                   ? $podcast->title
                   : ''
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
                  $editing
                      ? $podcast->description
                      : ''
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
     AUDIO + EXTERNAL URL
========================================================= --}}

<div class="row">

    {{-- Uploaded Audio --}}
    <div class="col-lg-6 mb-3">

        <label for="audio"
               class="form-label">

            <i class="bi bi-cloud-arrow-up me-1"
               aria-hidden="true"></i>

            Upload Audio

        </label>


        <input type="file"
               name="audio"
               id="audio"
               class="form-control
                      @error('audio') is-invalid @enderror"
               accept=".mp3,.wav,.m4a,.aac,audio/mpeg,audio/wav,audio/x-m4a,audio/aac">


        @error('audio')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text
                    admin-podcast-helper">

            <i class="bi bi-info-circle"
               aria-hidden="true"></i>


            <span>

                MP3, WAV, M4A or AAC.
                Maximum 50 MB.

                @if(
                    $editing
                    &&
                    $podcast->audio_path
                )

                    <br>

                    <strong>
                        Current audio file is stored.
                    </strong>

                @endif

            </span>

        </div>

    </div>


    {{-- External URL --}}
    <div class="col-lg-6 mb-3">

        <label for="external_url"
               class="form-label">

            <i class="bi bi-link-45deg me-1"
               aria-hidden="true"></i>

            External Podcast URL

        </label>


        <input type="url"
               name="external_url"
               id="external_url"
               class="form-control
                      @error('external_url') is-invalid @enderror"
               maxlength="2048"
               value="{{ old(
                   'external_url',
                   $editing
                       ? $podcast->external_url
                       : ''
               ) }}"
               placeholder="https://...">


        @error('external_url')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror


        <div class="form-text
                    admin-podcast-helper">

            <i class="bi bi-info-circle"
               aria-hidden="true"></i>

            <span>

                Use this for an externally hosted
                podcast episode.

            </span>

        </div>

    </div>

</div>


{{-- =========================================================
     CONTENT SOURCE NOTICE
========================================================= --}}

<div class="admin-podcast-source-notice">

    <span class="admin-podcast-source-notice-icon"
          aria-hidden="true">

        <i class="bi bi-broadcast"></i>

    </span>


    <div>

        <strong>
            Podcast Content Source
        </strong>


        <p class="mb-0">

            Provide at least one content source:
            <strong>uploaded audio</strong>
            or
            <strong>external URL</strong>.

        </p>

    </div>

</div>


{{-- =========================================================
     DURATION + STATUS
========================================================= --}}

<div class="row mt-3">

    {{-- Duration --}}
    <div class="col-md-6 mb-4">

        <label for="duration_minutes"
               class="form-label">

            <i class="bi bi-clock me-1"
               aria-hidden="true"></i>

            Duration (Minutes)

        </label>


        <input type="number"
               name="duration_minutes"
               id="duration_minutes"
               class="form-control
                      @error('duration_minutes') is-invalid @enderror"
               min="1"
               max="10000"
               value="{{ old(
                   'duration_minutes',
                   $editing
                       ? $podcast->duration_minutes
                       : ''
               ) }}">


        @error('duration_minutes')

            <div class="aq-form-error">

                <i class="bi bi-exclamation-circle me-1"
                   aria-hidden="true"></i>

                {{ $message }}

            </div>

        @enderror

    </div>


    {{-- Status --}}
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

            <option value="draft"
                @selected(
                    old(
                        'status',
                        $editing
                            ? $podcast->status
                            : 'draft'
                    ) === 'draft'
                )>

                Draft

            </option>


            <option value="published"
                @selected(
                    old(
                        'status',
                        $editing
                            ? $podcast->status
                            : 'draft'
                    ) === 'published'
                )>

                Published

            </option>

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