@props([
    'kicker' => null,
    'title',
    'description' => null,
    'actionText' => null,
    'actionUrl' => null,
    'secondaryText' => null,
    'secondaryUrl' => null,
])

<div {{ $attributes->merge(['class' => 'aq-page-header']) }}>

    <div class="aq-page-header-content">

        <div class="aq-page-header-copy">

            @if($kicker)

                <span class="section-kicker">
                    {{ $kicker }}
                </span>

            @endif

            <h1 class="aq-page-title">
                {{ $title }}
            </h1>

            @if($description)

                <p class="aq-page-description">
                    {{ $description }}
                </p>

            @endif

        </div>

        @if(
            ($actionText && $actionUrl)
            ||
            ($secondaryText && $secondaryUrl)
        )

            <div class="aq-page-header-actions">

                @if($actionText && $actionUrl)

                    <a href="{{ $actionUrl }}"
                       class="btn btn-aq-primary">
                        {{ $actionText }}
                    </a>

                @endif

                @if($secondaryText && $secondaryUrl)

                    <a href="{{ $secondaryUrl }}"
                       class="btn btn-aq-outline">
                        {{ $secondaryText }}
                    </a>

                @endif

            </div>

        @endif

    </div>

</div>