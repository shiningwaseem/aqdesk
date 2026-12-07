@php
    $editing = isset($project);
@endphp


{{-- =====================================================
     PROJECT TITLE
====================================================== --}}

<div class="mb-4">

    <label for="title"
           class="form-label">

        <i class="bi bi-type-h1 me-1"
           aria-hidden="true"></i>

        Project Title

        <span class="aq-required">*</span>

    </label>


    <input type="text"
           class="form-control
                  @error('title') is-invalid @enderror"
           id="title"
           name="title"
           maxlength="255"
           value="{{ old(
               'title',
               $editing ? $project->title : ''
           ) }}"
           placeholder="Enter a clear project title"
           required>


    @error('title')

        <div class="aq-form-error">

            <i class="bi bi-exclamation-circle me-1"
               aria-hidden="true"></i>

            {{ $message }}

        </div>

    @enderror


    <div class="form-text">

        <i class="bi bi-info-circle me-1"
           aria-hidden="true"></i>

        Use a short, clear title that explains
        what the project is about.

    </div>

</div>


{{-- =====================================================
     PROJECT DESCRIPTION
====================================================== --}}

<div class="mb-4">

    <label for="description"
           class="form-label">

        <i class="bi bi-card-text me-1"
           aria-hidden="true"></i>

        Project Description

        <span class="aq-required">*</span>

    </label>


    <textarea class="form-control
                     @error('description') is-invalid @enderror"
              id="description"
              name="description"
              rows="10"
              maxlength="10000"
              placeholder="Describe the project goals, scope and collaboration requirements..."
              required>{{ old(
                  'description',
                  $editing ? $project->description : ''
              ) }}</textarea>


    @error('description')

        <div class="aq-form-error">

            <i class="bi bi-exclamation-circle me-1"
               aria-hidden="true"></i>

            {{ $message }}

        </div>

    @enderror


    <div class="form-text">

        <i class="bi bi-lightbulb me-1"
           aria-hidden="true"></i>

        Explain the project goals, expected outcome
        and any collaboration requirements.

    </div>

</div>