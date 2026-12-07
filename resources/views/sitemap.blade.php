{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    {{-- Static Public Pages --}}
    @foreach($staticUrls as $item)

        <url>
            <loc>{{ $item['url'] }}</loc>
            <changefreq>{{ $item['changefreq'] }}</changefreq>
            <priority>{{ $item['priority'] }}</priority>
        </url>

    @endforeach


    {{-- Published Questions --}}
    @foreach($questions as $question)

        <url>
            <loc>{{ route('questions.show', $question) }}</loc>
            <lastmod>{{ $question->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>

    @endforeach


    {{-- Published Events --}}
    @foreach($events as $event)

        <url>
            <loc>{{ route('events.show', $event) }}</loc>
            <lastmod>{{ $event->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.7</priority>
        </url>

    @endforeach


    {{-- Published Podcasts --}}
    @foreach($podcasts as $podcast)

        <url>
            <loc>{{ route('podcasts.show', $podcast) }}</loc>
            <lastmod>{{ $podcast->updated_at->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.7</priority>
        </url>

    @endforeach


    {{-- Published Opportunities --}}
    @foreach($opportunities as $opportunity)

        <url>
            <loc>{{ route('opportunities.show', $opportunity) }}</loc>
            <lastmod>{{ $opportunity->updated_at->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>

    @endforeach


    {{-- Published Announcements --}}
    @foreach($announcements as $announcement)

        <url>
            <loc>{{ route('announcements.show', $announcement) }}</loc>
            <lastmod>{{ $announcement->updated_at->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.6</priority>
        </url>

    @endforeach

</urlset>