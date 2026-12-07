@if(!empty($items))

    <nav class="aq-breadcrumbs"
         aria-label="Breadcrumb">

        <ol class="aq-breadcrumb-list">

            @foreach($items as $item)

                <li class="aq-breadcrumb-item">

                    @if(
                        !empty($item['url'])
                        && !$loop->last
                    )

                        <a href="{{ $item['url'] }}">
                            {{ $item['label'] }}
                        </a>

                    @else

                        <span @if($loop->last)
                                  aria-current="page"
                              @endif>

                            {{ $item['label'] }}

                        </span>

                    @endif


                    @if(!$loop->last)

                        <span class="aq-breadcrumb-separator">
                            /
                        </span>

                    @endif

                </li>

            @endforeach

        </ol>

    </nav>

@endif