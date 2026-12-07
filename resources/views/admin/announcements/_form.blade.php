@php
    $editing = isset($announcement);
@endphp


{{-- =========================================================
     TITLE
========================================================= --}}

<div class="mb-4">

    <label for="title"
           class="form-label">

        <i class="bi bi-card-heading me-1"
           aria-hidden="true"></i>

        Announcement Title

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
                   ? $announcement->title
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
     CONTENT
========================================================= --}}

<div class="mb-4">

    <label for="body"
           class="form-label">

        <i class="bi bi-card-text me-1"
           aria-hidden="true"></i>

        Announcement Content

    </label>


    <textarea name="body"
              id="body"
              class="form-control
                     @error('body') is-invalid @enderror"
              rows="10"
              maxlength="20000"
              placeholder="Write the announcement or community update..."
              required>{{ old(
                  'body',
                  $editing
                      ? $announcement->body
                      : ''
              ) }}</textarea>


    @error('body')

        <div class="aq-form-error">

            <i class="bi bi-exclamation-circle me-1"
               aria-hidden="true"></i>

            {{ $message }}

        </div>

    @enderror

</div>


{{-- =========================================================
     STATUS
========================================================= --}}

<div class="mb-4">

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
                        ? $announcement->status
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
                        ? $announcement->status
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


    <div class="admin-announcement-status-note mt-2">

        <span class="admin-announcement-status-note-icon"
              aria-hidden="true">

            <i class="bi bi-info-circle"></i>

        </span>


        <span>

            Draft announcements will not be
            visible to normal users.

        </span>

    </div>

</div>