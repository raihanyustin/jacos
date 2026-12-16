{{--
    Structured data (JSON-LD) untuk halaman artikel: Organization + BreadcrumbList + Article (+ FAQPage jika ada FAQ).
    Dipanggil di <head> halaman artikel: @include('partials.news-jsonld', ['news' => $news])
--}}
@php
    $__home      = url('/');
    $__orgId     = $__home . '#organization';
    $__pageUrl   = $news->page_url;
    $__published = $news->published_at ?? $news->created_at;
    $__modified  = $news->updated_at ?? $__published;
    $__plainBody = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) ($news->body ?? $news->content ?? '')))));

    $__org = [
        '@type'     => 'EducationalOrganization',
        '@id'       => $__orgId,
        'name'      => 'Jakarta Cosmopolite Islamic School',
        'alternateName' => 'JACOS',
        'url'       => $__home,
        'logo'      => ['@type' => 'ImageObject', 'url' => asset('Asset/LOGO-JACOS.png')],
        'email'     => 'admission@jacos.id',
        'telephone' => '+62-821-4000-0477',
        'address'   => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Jl. Swadaya Raya No.2, RT.8/RW.1',
            'addressLocality' => 'Duren Sawit, Jakarta Timur',
            'addressRegion'   => 'DKI Jakarta',
            'postalCode'      => '13440',
            'addressCountry'  => 'ID',
        ],
        // TODO: tambahkan 'sameAs' => [URL Instagram, YouTube, Google Business Profile, dst.]
    ];

    $__breadcrumb = [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $__home],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'News', 'item' => url('/news')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $news->title, 'item' => $__pageUrl],
        ],
    ];

    $__article = array_filter([
        '@type'            => 'Article',
        '@id'              => $__pageUrl . '#article',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $__pageUrl],
        'headline'         => \Illuminate\Support\Str::limit($news->title, 110, ''),
        'description'      => $news->seo_description,
        'image'            => [$news->image_url ?: asset('Asset/LOGO-JACOS.png')],
        'datePublished'    => optional($__published)->toIso8601String(),
        'dateModified'     => optional($__modified)->toIso8601String(),
        'author'           => ['@id' => $__orgId],
        'publisher'        => ['@id' => $__orgId],
        'articleSection'   => $news->category,
        'keywords'         => implode(', ', $news->keywords_list),
        'inLanguage'       => 'id',
        'wordCount'        => $__plainBody === '' ? null : count(preg_split('/\s+/u', $__plainBody)),
    ], fn ($v) => !is_null($v) && $v !== '' && $v !== []);

    $__graph = [$__org, $__breadcrumb, $__article];

    if (count($news->faqs_list) > 0) {
        $__graph[] = [
            '@type'      => 'FAQPage',
            '@id'        => $__pageUrl . '#faq',
            'mainEntity' => collect($news->faqs_list)->map(fn ($f) => [
                '@type' => 'Question',
                'name'  => trim(strip_tags($f['question'])),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($f['answer']))],
            ])->all(),
        ];
    }

    $__ld = ['@context' => 'https://schema.org', '@graph' => $__graph];
@endphp
    <script type="application/ld+json">{!! json_encode($__ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
