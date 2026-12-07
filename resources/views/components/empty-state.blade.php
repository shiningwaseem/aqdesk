@props([
    'icon' => null,
    'iconClass' => 'bi-inbox',
    'title',
    'message',
    'actionText' => null,
    'actionUrl' => null,
    'actionIcon' => 'bi-arrow-right',
    'secondaryText' => null,
    'secondaryUrl' => null,
    'secondaryIcon' => 'bi-box-arrow-in-right',
])

<div {{ $attributes->merge(['class' => 'aq-empty-state']) }}>

    <div class="aq-empty-state-icon"
         aria-hidden="true">

        @if($iconClass)

            <i class="bi {{ $iconClass }}"></i>

        @elseif($icon)

            {{ $icon }}

        @else

            <i class="bi bi-inbox"></i>

        @endif

    </div>


    <h2 class="aq-empty-state-title">

        {{ $title }}

    </h2>


    <p class="aq-empty-state-message">

        {{ $message }}

    </p>


    @if($actionText && $actionUrl)

        <div class="aq-empty-state-actions">

            <a href="{{ $actionUrl }}"
               class="btn btn-aq-primary">

                @if($actionIcon)

                    <i class="bi {{ $actionIcon }} me-1"
                       aria-hidden="true"></i>

                @endif

                {{ $actionText }}

            </a>


            @if($secondaryText && $secondaryUrl)

                <a href="{{ $secondaryUrl }}"
                   class="btn btn-aq-outline">

                    @if($secondaryIcon)

                        <i class="bi {{ $secondaryIcon }} me-1"
                           aria-hidden="true"></i>

                    @endif

                    {{ $secondaryText }}

                </a>

            @endif

        </div>

    @endif

</div>