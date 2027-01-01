@extendsFirst(['capell::visitor-page', 'capell-extension-cookbook::layouts.plain'])

@section('visitor_title', __('capell-extension-cookbook::frontend.title'))

@push('styles')
    <style>
        .reference { box-sizing: border-box; margin-inline: auto; max-width: 46rem; padding: 3rem 1.25rem; }
        .reference h1 { font-size: clamp(1.75rem, 6vw, 2.5rem); line-height: 1.15; margin-block: 0.25rem 1rem; }
        .reference h2 { font-size: 1.125rem; margin-block: 2rem 0.5rem; }
        .reference p { margin-block: 0 1rem; }
        .reference ul { margin: 0; padding-inline-start: 1.25rem; }
    </style>
@endpush

@section('visitor_content')
    <div class="reference">
        <p>{{ __('capell-extension-cookbook::frontend.eyebrow') }}</p>
        <h1 id="reference-title">
            {{ __('capell-extension-cookbook::frontend.title') }}
        </h1>
        <p>{{ __('capell-extension-cookbook::frontend.description') }}</p>

        <h2>
            {{ __('capell-extension-cookbook::frontend.included_examples') }}
        </h2>
        @if ($examples === [])
            <p>{{ __('capell-extension-cookbook::frontend.no_examples') }}</p>
        @else
            <ul>
                @foreach ($examples as $example)
                    <li>{{ $example }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="reference">{!! $bodyEnd !!}</div>
@endsection
