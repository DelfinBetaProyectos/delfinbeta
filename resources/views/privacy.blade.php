<x-layouts::site :title="__('privacy.meta_title')" :description="__('privacy.meta_description')">
    @php
        $linkClasses = 'font-medium text-deep underline underline-offset-2 hover:no-underline';
        $cookiePreferences = app(App\Services\CookieConsent::class)->isAnalyticsAvailable()
            ? '<button type="button" data-cookie-preferences class="'.$linkClasses.'">'.e(__('privacy.cookie_preferences')).'</button>'
            : e(__('privacy.cookie_preferences'));
        $placeholders = [
            ':email' => '<a href="mailto:'.e(config('site.email')).'" class="'.$linkClasses.'">'.e(config('site.email')).'</a>',
            ':araguaneycode_email' => '<a href="mailto:'.e(config('site.araguaneycode_email')).'" class="'.$linkClasses.'">'.e(config('site.araguaneycode_email')).'</a>',
            ':cookie_preferences' => $cookiePreferences,
        ];
        $fillIn = fn (string $text): string => strtr($text, $placeholders);
    @endphp

    <section class="mx-auto flex max-w-site flex-col gap-5 px-4 pt-16 pb-14 sm:px-6 md:pt-22">
        <p class="font-mono text-sm text-ice">{{ __('privacy.eyebrow') }}</p>
        <h1 class="font-display text-[clamp(2.5rem,5vw,4rem)] leading-[1.05] font-bold tracking-[-0.03em]">{{ __('privacy.title') }}</h1>
        <p class="max-w-3xl text-[19px] text-muted">{{ __('privacy.lead') }}</p>
        <p class="font-mono text-[13px] text-muted">{{ __('privacy.updated') }}</p>
    </section>

    <section class="bg-mist text-navy">
        <div class="mx-auto flex max-w-[48rem] flex-col gap-12 px-4 py-20 sm:px-6 [&_a]:text-deep">
            @foreach (__('privacy.sections') as $section)
                <article class="flex flex-col gap-4">
                    <h2 class="font-display text-2xl leading-tight font-bold">{{ $section['title'] }}</h2>

                    @foreach ($section['paragraphs'] ?? [] as $paragraph)
                        <p>{!! $fillIn($paragraph) !!}</p>
                    @endforeach

                    @if (! empty($section['items']))
                        <ul class="flex list-disc flex-col gap-2.5 pl-5 marker:text-sea [&_a]:font-medium [&_a]:underline [&_a]:underline-offset-2 [&_a:hover]:no-underline">
                            @foreach ($section['items'] as $item)
                                <li>{!! $fillIn($item) !!}</li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
</x-layouts::site>
